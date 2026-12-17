<?php

namespace App\Http\Controllers;

use App\Helpers\LogistikStatus;
use App\Models\Lokasi;
use App\Models\ModemDetail;
use App\Models\ODC;
use App\Models\ODP;
use App\Models\Perangkat;
use App\Models\TiketInfrastruktur;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TiketInfrastrukturController extends Controller
{
    public function create(string $type, int $id)
    {
        abort_unless(in_array($type, TiketInfrastruktur::TARGET_TYPES, true), 404);

        $target = TiketInfrastruktur::resolveTarget($type, $id);

        $hasActiveTicket = TiketInfrastruktur::where('target_type', $type)
            ->where('target_id', $id)
            ->whereIn('status', ['open', 'in_progress'])
            ->exists();

        if ($hasActiveTicket) {
            return redirect('/tiket-open?tab=' . $type)
                ->with('error', 'Perangkat ini masih memiliki tiket open yang sedang ditangani.');
        }

        $affectedCustomers = TiketInfrastruktur::countAffectedCustomers($type, $id);
        $defaultPrioritas = match ($type) {
            'olt' => 'critical',
            'odc' => 'high',
            default => 'normal',
        };

        return view('Helpdesk.tiket.open-tiket-infra', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'type' => $type,
            'target' => $target,
            'affectedCustomers' => $affectedCustomers,
            'defaultPrioritas' => $defaultPrioritas,
            'kategoriList' => TiketInfrastruktur::KATEGORI_LIST,
            'prioritasList' => TiketInfrastruktur::PRIORITAS_LIST,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'target_type' => 'required|in:odp,odc,olt',
            'target_id' => 'required|integer|min:1',
            'kategori_gangguan' => 'required|string|max:120',
            'prioritas' => 'required|in:normal,high,critical',
            'keterangan' => 'required|string|max:2000',
            'redaman_awal' => 'nullable|string|max:30',
            'foto_awal' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
        ]);

        $type = $validated['target_type'];
        $targetId = (int) $validated['target_id'];

        TiketInfrastruktur::resolveTarget($type, $targetId);

        $hasActiveTicket = TiketInfrastruktur::where('target_type', $type)
            ->where('target_id', $targetId)
            ->whereIn('status', ['open', 'in_progress'])
            ->exists();

        if ($hasActiveTicket) {
            return redirect('/tiket-open?tab=' . $type)
                ->with('error', 'Tiket untuk perangkat ini sudah ada yang masih aktif.');
        }

        $fotoAwal = null;
        if ($request->hasFile('foto_awal')) {
            $fotoAwal = $this->uploadPhoto($request->file('foto_awal'), 'awal');
        }

        $affectedCount = TiketInfrastruktur::countAffectedCustomers($type, $targetId);

        $tiket = TiketInfrastruktur::create([
            'kode_tiket' => TiketInfrastruktur::generateKodeTiket($type),
            'target_type' => $type,
            'target_id' => $targetId,
            'kategori_gangguan' => $validated['kategori_gangguan'],
            'prioritas' => $validated['prioritas'],
            'keterangan' => $validated['keterangan'],
            'redaman_awal' => $validated['redaman_awal'] ?? null,
            'foto_awal' => $fotoAwal,
            'affected_customers_count' => $affectedCount,
            'status' => 'open',
            'opened_by' => auth()->id(),
            'teknisi_id' => null,
            'opened_at' => now(),
        ]);

        activity('tiket_infrastruktur')
            ->performedOn($tiket)
            ->causedBy(auth()->user())
            ->log(auth()->user()->name . " membuka tiket infrastruktur {$tiket->kode_tiket} ({$tiket->target_name})");

        return redirect('/tiket-open?tab=' . $type)
            ->with('success', "Tiket Infrastruktur {$tiket->kode_tiket} berhasil dibuka.");
    }

    public function showCloseForm(int $id)
    {
        $tiket = TiketInfrastruktur::with([
            'openedBy',
            'teknisi',
            'oltTarget.server',
            'odcTarget.olt.server',
            'odpTarget.odc.olt.server',
        ])->findOrFail($id);

        if (in_array($tiket->status, ['closed', 'cancelled'], true)) {
            return redirect('/tiket-closed?tab=infrastruktur')
                ->with('error', 'Tiket infrastruktur ini sudah ditutup atau dibatalkan.');
        }

        $teknisiList = User::whereIn('roles_id', [4, 5])->orderBy('name')->get(['id', 'name']);

        $targetModel = $tiket->target_model;
        $installedDevices = ModemDetail::with('perangkat.kategori')
            ->where('status_id', LogistikStatus::TERPAKAI)
            ->where(function ($q) use ($tiket, $targetModel) {
                if ($tiket->target_type === 'odp') {
                    $q->where('odp_id', $tiket->target_id);
                } elseif ($tiket->target_type === 'odc') {
                    $q->where('odc_id', $tiket->target_id);
                } else {
                    $q->where('lokasi_id', $tiket->target_id);
                }
                if ($targetModel && $targetModel->modem_detail_id) {
                    $q->orWhere('id', $targetModel->modem_detail_id);
                }
            })
            ->get();

        $availableDevices = ModemDetail::with('perangkat.kategori')
            ->tersedia()
            ->whereHas('perangkat.kategori', function ($q) {
                $q->whereIn(DB::raw('LOWER(nama_logistik)'), ['olt', 'odc', 'odp', 'splitter', 'sfp', 'htb']);
            })
            ->orderByDesc('id')
            ->get();

        $consumableMaterials = Perangkat::with('kategori')
            ->where('jumlah_stok', '>', 0)
            ->orderBy('nama_perangkat')
            ->get()
            ->filter(fn ($item) => !LogistikStatus::isSerialized($item->kategori->nama_logistik ?? ''))
            ->values();

        return view('Helpdesk.tiket.confirm-closed-tiket-infra', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'tiket' => $tiket,
            'teknisiList' => $teknisiList,
            'installedDevices' => $installedDevices,
            'availableDevices' => $availableDevices,
            'consumableMaterials' => $consumableMaterials,
        ]);
    }

    public function close(Request $request, int $id)
    {
        $tiket = TiketInfrastruktur::findOrFail($id);

        if (in_array($tiket->status, ['closed', 'cancelled'], true)) {
            return redirect('/tiket-closed?tab=infrastruktur')
                ->with('error', 'Tiket infrastruktur ini sudah ditutup atau dibatalkan.');
        }

        $validated = $request->validate([
            'root_cause' => 'required|string|max:2000',
            'tindakan_perbaikan' => 'required|string|max:2000',
            'redaman_akhir' => 'nullable|string|max:30',
            'update_redaman_topologi' => 'nullable|boolean',
            'teknisi_id' => 'nullable|integer|exists:users,id',
            'foto_selesai' => 'required|image|mimes:jpeg,png,jpg,webp|max:5120',
            'old_modem_detail_id' => 'nullable|integer|exists:ModemDetail,id',
            'old_modem_status' => 'nullable|in:4,14,15',
            'new_modem_detail_id' => 'nullable|integer|exists:ModemDetail,id',
            'materials' => 'nullable|array',
            'materials.*.perangkat_id' => 'nullable|integer|exists:perangkat,id',
            'materials.*.qty' => 'nullable|integer|min:1',
        ], [
            'foto_selesai.required' => 'Foto bukti selesai wajib diunggah.',
        ]);

        $fotoSelesai = $this->uploadPhoto($request->file('foto_selesai'), 'selesai');

        try {
            DB::transaction(function () use ($request, $validated, $tiket, $fotoSelesai) {
                $oldModemId = $validated['old_modem_detail_id'] ?? null;
                $oldModemStatus = $oldModemId ? (int) ($validated['old_modem_status'] ?? LogistikStatus::RUSAK) : null;
                $newModemId = $validated['new_modem_detail_id'] ?? null;

                if ($oldModemId) {
                    $oldModem = ModemDetail::lockForUpdate()->findOrFail($oldModemId);
                    $oldModem->update([
                        'status_id' => $oldModemStatus,
                        'lokasi_id' => null,
                        'odc_id' => null,
                        'odp_id' => null,
                        'customer_id' => null,
                    ]);
                }

                if ($newModemId) {
                    $newModem = ModemDetail::lockForUpdate()->findOrFail($newModemId);
                    if ((int) $newModem->status_id !== LogistikStatus::TERSEIDA) {
                        throw new \RuntimeException('Perangkat pengganti tidak lagi tersedia di stok logistik.');
                    }

                    $locationPayload = [
                        'status_id' => LogistikStatus::TERPAKAI,
                        'tanggal_terpakai' => now(),
                    ];
                    if ($tiket->target_type === 'olt') {
                        $locationPayload['lokasi_id'] = $tiket->target_id;
                    } elseif ($tiket->target_type === 'odc') {
                        $locationPayload['odc_id'] = $tiket->target_id;
                    } elseif ($tiket->target_type === 'odp') {
                        $locationPayload['odp_id'] = $tiket->target_id;
                    }
                    $newModem->update($locationPayload);

                    $targetModel = TiketInfrastruktur::resolveTarget($tiket->target_type, $tiket->target_id);
                    if (!$targetModel->modem_detail_id || (int) $targetModel->modem_detail_id === (int) $oldModemId) {
                        $targetModel->update(['modem_detail_id' => $newModem->id]);
                    }
                }

                $usedMaterials = [];
                foreach ($request->input('materials', []) as $row) {
                    $perangkatId = (int) ($row['perangkat_id'] ?? 0);
                    $qty = (int) ($row['qty'] ?? 0);
                    if ($perangkatId <= 0 || $qty <= 0) {
                        continue;
                    }

                    $perangkat = Perangkat::with('kategori')->lockForUpdate()->findOrFail($perangkatId);
                    if (LogistikStatus::isSerialized($perangkat->kategori->nama_logistik ?? '')) {
                        continue;
                    }
                    if ($perangkat->jumlah_stok < $qty) {
                        throw new \RuntimeException("Stok {$perangkat->nama_perangkat} tidak mencukupi (tersedia: {$perangkat->jumlah_stok}).");
                    }

                    $perangkat->decrement('jumlah_stok', $qty);
                    $usedMaterials[] = [
                        'perangkat_id' => $perangkat->id,
                        'nama_perangkat' => $perangkat->nama_perangkat,
                        'qty' => $qty,
                    ];
                }

                $tiket->update([
                    'status' => 'closed',
                    'root_cause' => $validated['root_cause'],
                    'tindakan_perbaikan' => $validated['tindakan_perbaikan'],
                    'redaman_akhir' => $validated['redaman_akhir'] ?? null,
                    'foto_selesai' => $fotoSelesai,
                    'teknisi_id' => $validated['teknisi_id'] ?? $tiket->teknisi_id ?? auth()->id(),
                    'closed_by' => auth()->id(),
                    'closed_at' => now(),
                    'old_modem_detail_id' => $oldModemId,
                    'old_modem_status' => $oldModemStatus,
                    'new_modem_detail_id' => $newModemId,
                    'material_digunakan' => !empty($usedMaterials) ? $usedMaterials : null,
                ]);

                if ($request->boolean('update_redaman_topologi') && filled($validated['redaman_akhir'] ?? null)) {
                    if ($tiket->target_type === 'odp') {
                        ODP::where('id', $tiket->target_id)->update(['redaman' => $validated['redaman_akhir']]);
                    } elseif ($tiket->target_type === 'odc') {
                        ODC::where('id', $tiket->target_id)->update(['redaman' => $validated['redaman_akhir']]);
                    }
                }
            });
        } catch (\RuntimeException $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        activity('tiket_infrastruktur')
            ->performedOn($tiket)
            ->causedBy(auth()->user())
            ->log(auth()->user()->name . " menutup tiket infrastruktur {$tiket->kode_tiket}");

        return redirect('/tiket-closed?tab=infrastruktur')
            ->with('success', "Tiket Infrastruktur {$tiket->kode_tiket} berhasil ditutup.");
    }

    public function cancel(Request $request, int $id)
    {
        $validated = $request->validate([
            'alasan_batal' => 'required|string|max:1000',
        ]);

        $tiket = TiketInfrastruktur::findOrFail($id);

        if (in_array($tiket->status, ['closed', 'cancelled'], true)) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Tiket sudah ditutup atau dibatalkan.'], 422);
            }

            return redirect('/tiket-closed?tab=infrastruktur')
                ->with('error', 'Tiket sudah ditutup atau dibatalkan.');
        }

        $tiket->update([
            'status' => 'cancelled',
            'alasan_batal' => $validated['alasan_batal'],
            'cancelled_by' => auth()->id(),
            'cancelled_at' => now(),
        ]);

        activity('tiket_infrastruktur')
            ->performedOn($tiket)
            ->causedBy(auth()->user())
            ->log(auth()->user()->name . " membatalkan tiket infrastruktur {$tiket->kode_tiket}. Alasan: {$validated['alasan_batal']}");

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json(['success' => true, 'message' => 'Tiket infrastruktur berhasil dibatalkan.']);
        }

        return redirect('/tiket-closed?tab=infrastruktur')
            ->with('success', "Tiket Infrastruktur {$tiket->kode_tiket} berhasil dibatalkan.");
    }

    public function history(string $type, int $id)
    {
        abort_unless(in_array($type, TiketInfrastruktur::TARGET_TYPES, true), 404);

        $target = TiketInfrastruktur::resolveTarget($type, $id);
        $tickets = TiketInfrastruktur::with(['openedBy', 'teknisi', 'closedBy', 'cancelledBy'])
            ->where('target_type', $type)
            ->where('target_id', $id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('Helpdesk.tiket.history-tiket-infra', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'type' => $type,
            'target' => $target,
            'tickets' => $tickets,
        ]);
    }

    private function uploadPhoto($file, string $prefix): string
    {
        $directory = public_path('uploads/tiket-infra');
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }

        $extension = $file->getClientOriginalExtension() ?: 'jpg';
        $fileName = $prefix . '_' . time() . '_' . Str::random(6) . '.' . $extension;
        $file->move($directory, $fileName);

        return 'uploads/tiket-infra/' . $fileName;
    }
}
