<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perangkat;
use App\Models\KategoriLogistik;
use App\Helpers\LogistikStatus;
use App\Models\ModemDetail;
use Illuminate\Support\Facades\Log;
use App\Models\Customer;
use App\Models\TiketOpen;
use App\Models\ODC;
use App\Models\ODP;
use Illuminate\Support\Facades\DB;

class Logistik extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $perangkat = Perangkat::with('kategori')
            ->withCount([
                'modem as stok_terpakai' => fn($q) => $q->where('status_id', LogistikStatus::TERPAKAI),
                'modem as stok_maintenance' => fn($q) => $q->where('status_id', LogistikStatus::MAINTENANCE),
                'modem as stok_rusak' => fn($q) => $q->where('status_id', LogistikStatus::RUSAK),
                'customer as customer_count',
            ])
            ->get()
            ->each(function ($item) {
                if (LogistikStatus::isSerialized($item->kategori->nama_logistik ?? '')) {
                    $item->stok_tersedia = max(0, $item->jumlah_stok - $item->stok_terpakai - $item->stok_maintenance - $item->stok_rusak);
                } else {
                    $item->stok_maintenance = 0;
                    $item->stok_rusak = $item->jumlah_rusak ?? 0;
                    $item->stok_terpakai = $item->customer_count ?? 0;
                    $item->stok_tersedia = max(0, $item->jumlah_stok - $item->stok_terpakai - $item->stok_rusak);
                }
            });
        $terpakai = Customer::with('perangkat')->count();
        $tersedia = Perangkat::sum('jumlah_stok');
        
        // Enhanced statistics for Super Admin dashboard
        $damagedDevices = ModemDetail::with('perangkat.kategori')
            ->where('status_id', 15)
            ->count();
        
        $maintenanceDevices = ModemDetail::with('perangkat.kategori')
            ->where('status_id', 4)
            ->count();

        $dismantleItems = \App\Models\Dismantle::with(['teknisi', 'modemDetail'])
            ->orderByDesc('tanggal_dismantle')
            ->get();
        $dismantleCount = $dismantleItems->count();

        $availableForRepair = ModemDetail::with('perangkat.kategori')
            ->where('status_id', 4)
            ->whereNull('customer_id')
            ->count();
        
        // Calculate damaged rate
        $damagedRate = ($damagedDevices > 0) ? floor(($damagedDevices / max($perangkat->count(), 1)) * 100) : 0;
        
        // Inventory value calculation
        $totalInventoryValue = $perangkat->sum(function ($item) {
            return $item->harga * $item->jumlah_stok;
        });
        
        // Stock turnover rate
        $stockTurnoverRate = ($tersedia > 0) ? floor((($damagedDevices + $maintenanceDevices) / $tersedia) * 100) : 0;
        
        // Category distribution (total barang per kategori)
        $categoryDistribution = KategoriLogistik::withSum('logistik', 'jumlah_stok')
            ->get()
            ->map(function ($kategori) {
                return [
                    'kategori' => $kategori->nama_logistik,
                    'count' => (int) ($kategori->logistik_sum_jumlah_stok ?? 0)
                ];
            });
        
        // Data untuk form modal pengadaan (RAB)
        $rab = \App\Models\Rab::all();
        
        return view('dashboard.dashboard-logistik-enhanced', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'perangkat' => $perangkat,
            'terpakai' => $terpakai,
            'tersedia' => $tersedia,
            'damagedDevices' => $damagedDevices,
            'maintenanceDevices' => $maintenanceDevices,
            'dismantleItems' => $dismantleItems,
            'dismantleCount' => $dismantleCount,
            'availableForRepair' => $availableForRepair,
            'damagedRate' => $damagedRate,
            'totalInventoryValue' => $totalInventoryValue,
            'stockTurnoverRate' => $stockTurnoverRate,
            'damagedByCategory' => $categoryDistribution,
            'rab' => $rab
        ]);
    }

    public function statusView(Request $request, $status)
    {
        $config = [
            'tersedia' => [
                'view' => 'logistik.logistik-tersedia',
                'title' => 'Logistik Tersedia',
                'label' => 'Tersedia',
                'field' => 'stok_tersedia',
                'icon' => 'bx-check-circle',
                'accentText' => 'text-green-600',
                'accentBadge' => 'bg-green-100 text-green-700',
            ],
            'terpakai' => [
                'view' => 'logistik.logistik-terpakai',
                'title' => 'Logistik Terpakai',
                'label' => 'Terpakai',
                'field' => 'stok_terpakai',
                'icon' => 'bx-task',
                'accentText' => 'text-orange-600',
                'accentBadge' => 'bg-orange-100 text-orange-700',
            ],
            'barang-rusak' => [
                'view' => 'logistik.logistik-barang-rusak',
                'title' => 'Logistik Barang Rusak',
                'label' => 'Rusak',
                'field' => 'stok_rusak',
                'icon' => 'bx-error-circle',
                'accentText' => 'text-red-600',
                'accentBadge' => 'bg-red-100 text-red-700',
            ],
            'maintenance' => [
                'view' => 'logistik.logistik-maintenance',
                'title' => 'Logistik Dalam Perbaikan',
                'label' => 'Maintenance',
                'field' => 'stok_maintenance',
                'icon' => 'bx-wrench',
                'accentText' => 'text-yellow-600',
                'accentBadge' => 'bg-yellow-100 text-yellow-700',
            ],
        ];

        if (!isset($config[$status])) {
            abort(404);
        }

        $cfg = $config[$status];

        $selectedBulan = $request->input('bulan');
        if ($selectedBulan && !preg_match('/^\d{4}-\d{2}$/', $selectedBulan)) {
            $selectedBulan = null;
        }
        $filterBulan = ($status === 'terpakai') ? $selectedBulan : null;

        if ($status === 'terpakai') {
            $query = ModemDetail::with(['perangkat.kategori', 'customer.teknisi'])
                ->where('status_id', LogistikStatus::TERPAKAI);
            if ($filterBulan) {
                [$year, $month] = explode('-', $filterBulan);
                $query->whereYear('tanggal_terpakai', $year)->whereMonth('tanggal_terpakai', $month);
            }
            $filtered = $query->orderByDesc('tanggal_terpakai')->get();
        } else {
            $perangkatQuery = Perangkat::with('kategori')
                ->withCount([
                    'modem as stok_terpakai' => fn($q) => $q->where('status_id', LogistikStatus::TERPAKAI),
                    'modem as stok_maintenance' => fn($q) => $q->where('status_id', LogistikStatus::MAINTENANCE),
                    'modem as stok_rusak' => fn($q) => $q->where('status_id', LogistikStatus::RUSAK),
                    'customer as customer_count',
                ]);

            if ($filterBulan) {
                [$year, $month] = explode('-', $filterBulan);
                $perangkatQuery->withCount([
                    'modem as stok_terpakai_modem' => fn($q) => $q
                        ->where('status_id', LogistikStatus::TERPAKAI)
                        ->whereYear('tanggal_terpakai', $year)
                        ->whereMonth('tanggal_terpakai', $month),
                    'customer as stok_terpakai_customer' => fn($q) => $q
                        ->whereYear('created_at', $year)
                        ->whereMonth('created_at', $month),
                ]);
            }

            $perangkat = $perangkatQuery->get()
                ->each(function ($item) use ($filterBulan) {
                    if (LogistikStatus::isSerialized($item->kategori->nama_logistik ?? '')) {
                        if ($filterBulan) {
                            $item->stok_terpakai = $item->stok_terpakai_modem ?? 0;
                        }
                        $item->stok_tersedia = max(0, $item->jumlah_stok - $item->stok_terpakai - $item->stok_maintenance - $item->stok_rusak);
                    } else {
                        $item->stok_maintenance = 0;
                        $item->stok_rusak = $item->jumlah_rusak ?? 0;
                        if ($filterBulan) {
                            $item->stok_terpakai = $item->stok_terpakai_customer ?? 0;
                        } else {
                            $item->stok_terpakai = $item->customer_count ?? 0;
                        }
                        $item->stok_tersedia = max(0, $item->jumlah_stok - $item->stok_terpakai - $item->stok_rusak);
                    }
                });

            $filtered = $perangkat->filter(fn($item) => ($item->{$cfg['field']} ?? 0) > 0)->values();
        }

        // Khusus barang rusak: tampilkan per tiket tertutup (status 3)
        // agar kolom Customer, Teknisi, Tanggal Closing & Keterangan tersedia.
        $infraRusakTickets = collect();
        if ($status === 'barang-rusak') {
            $query = TiketOpen::with([
                    'customer' => fn($q) => $q->withTrashed()->with('teknisi'),
                    'kategori',
                ])
                ->where('status_id', 3);
            if ($selectedBulan) {
                [$year, $month] = explode('-', $selectedBulan);
                $query->whereYear('tanggal_selesai', $year)
                      ->whereMonth('tanggal_selesai', $month);
            }
            $filtered = $query->orderByDesc('tanggal_selesai')->paginate(10)->withQueryString();

            if (\Illuminate\Support\Facades\Schema::hasTable('tiket_infrastruktur')) {
                $infraQuery = \App\Models\TiketInfrastruktur::with([
                    'oldModemDetail.perangkat',
                    'newModemDetail.perangkat',
                    'teknisi',
                    'closedBy',
                    'oltTarget',
                    'odcTarget',
                    'odpTarget',
                ])
                    ->where('status', 'closed')
                    ->where('old_modem_status', LogistikStatus::RUSAK);

                if ($selectedBulan) {
                    [$year, $month] = explode('-', $selectedBulan);
                    $infraQuery->whereYear('closed_at', $year)
                        ->whereMonth('closed_at', $month);
                }
                $infraRusakTickets = $infraQuery->orderByDesc('closed_at')->get();
            }
        }

        $bulanOptions = [];
        $now = now();
        for ($i = 11; $i >= 0; $i--) {
            $d = $now->copy()->subMonths($i);
            $bulanOptions[] = [
                'value' => $d->format('Y-m'),
                'label' => $d->translatedFormat('F Y'),
            ];
        }

        return view($cfg['view'], [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'perangkat' => $filtered,
            'title' => $cfg['title'],
            'label' => $cfg['label'],
            'field' => $cfg['field'],
            'icon' => $cfg['icon'],
            'accentText' => $cfg['accentText'],
            'accentBadge' => $cfg['accentBadge'],
            'selectedBulan' => $selectedBulan,
            'bulanOptions' => $bulanOptions,
            'infraRusakTickets' => $infraRusakTickets,
        ]);
    }

    public function dismantleView(Request $request)
    {
        $selectedBulan = $request->input('bulan');
        if ($selectedBulan && !preg_match('/^\d{4}-\d{2}$/', $selectedBulan)) {
            $selectedBulan = null;
        }

        $query = \App\Models\Dismantle::with(['teknisi', 'modemDetail'])
            ->orderByDesc('tanggal_dismantle');

        if ($selectedBulan) {
            [$year, $month] = explode('-', $selectedBulan);
            $query->whereYear('tanggal_dismantle', $year)
                  ->whereMonth('tanggal_dismantle', $month);
        }

        $dismantles = $query->get();

        $bulanOptions = [];
        $now = now();
        for ($i = 11; $i >= 0; $i--) {
            $d = $now->copy()->subMonths($i);
            $bulanOptions[] = [
                'value' => $d->format('Y-m'),
                'label' => $d->translatedFormat('F Y'),
            ];
        }

        return view('logistik.logistik-dismantle', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'dismantles' => $dismantles,
            'title' => 'Logistik Barang Dismantle',
            'label' => 'Dismantle',
            'icon' => 'bx-package',
            'accentText' => 'text-purple-600',
            'selectedBulan' => $selectedBulan,
            'bulanOptions' => $bulanOptions,
            'infraRusakTickets' => $infraRusakTickets,
        ]);
    }

    public function dismantleDelete($id)
    {
        $dismantle = \App\Models\Dismantle::findOrFail($id);
        $dismantle->delete();

        return redirect('/logistik/dismantle')
            ->with('toast_success', 'Data dismantle berhasil dihapus');
    }

    public function dismantleBulkDelete(Request $request)
    {
        $ids = $request->input('ids', []);
        if (empty($ids)) {
            return redirect('/logistik/dismantle')
                ->with('toast_error', 'Tidak ada data yang dipilih');
        }

        \App\Models\Dismantle::whereIn('id', $ids)->delete();

        return redirect('/logistik/dismantle')
            ->with('toast_success', count($ids) . ' data dismantle berhasil dihapus');
    }

    public function tambahKategori(Request $request)
    {
        $kategori = new KategoriLogistik();
        $kategori->nama_logistik = $request->nama_logistik;
        $kategori->save();
        return redirect('/data/logistik')->with('toast_success','Berhasil Menambah Kategori Untuk Logistik');
    }

    public function editLogistik($id)
    {
        $log = Perangkat::with('kategori')->findOrFail($id);
        $data = KategoriLogistik::all();
        $modemDetails = ModemDetail::with('customer')->where('logistik_id', $id)->get();
        return view('/data/edit-logistik',[
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'log' => $log,
            'data' => $data,
            'modemDetails' => $modemDetails,
        ]);
    }
    /**
     * Show the form for creating a new resource.
     */

    public function TiketBarang()
    {
        $kategori = KategoriLogistik::whereNotIn('nama_logistik', ['Modem', 'Tenda', 'HTB', 'Kabel'])->get();
        $perangkat = Perangkat::with('kategori')
            ->whereHas('kategori', function ($q) {
                $q->whereNotIn('nama_logistik', ['Tenda', 'Modem', 'Kabel', 'HTB']);
            })->get();
        return view('logistik.tiket-barang-keluar', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'kategori' => $kategori,
            'perangkat' => $perangkat
        ]);
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nama_perangkat = $request->input('nama_perangkat');
        $jumlah = (int)$request->input('jumlah_stok');
        $harga = (int) str_replace(['Rp', '.', ' '], '', $request->input('harga'));

        $data = [
            'nama_perangkat' => $nama_perangkat,
            'jumlah_stok' => $jumlah,
            'harga' => $harga,
            'kategori_id' => $request->input('kategori_id')
        ];

        $jumlahRusak = (int) $request->input('jumlah_rusak', 0);
        if ($jumlahRusak < 0) {
            $jumlahRusak = 0;
        }

        $perangkat = Perangkat::create($data);

        $kategoriNama = strtolower($perangkat->kategori->nama_logistik ?? '');

        // Splitter: input rasio + SN per unit, buat 1 ModemDetail per unit
        if ($kategoriNama === 'splitter') {
            $rasio = $request->input('rasio');
            $serials = $request->input('serial_number', []);
            $isRusakArr = $request->input('is_rusak', []);
            $hasPerUnitRusak = is_array($isRusakArr) && count($isRusakArr) > 0;
            $terpakai = max(0, $jumlah - $jumlahRusak);
            for ($i = 0; $i < $jumlah; $i++) {
                $sn = trim($serials[$i] ?? '');
                $rusakPerUnit = $hasPerUnitRusak ? !empty($isRusakArr[$i] ?? null) : ($i >= $terpakai);
                ModemDetail::create([
                    'logistik_id'   => $perangkat->id,
                    'serial_number' => $sn ?: null,
                    'mac_address'   => null,
                    'rasio'         => $rasio,
                    'status_id'     => $rusakPerUnit ? LogistikStatus::RUSAK : LogistikStatus::TERSEIDA,
                ]);
            }
        }
        // Jika ada input SN/MAC, buat ModemDetail untuk setiap unit
        elseif ($request->has('serial_number') && is_array($request->serial_number)) {
            $serials = $request->serial_number;
            $macs = $request->mac_address ?? [];
            $isRusakArr = $request->input('is_rusak', []);

            $units = [];
            foreach ($serials as $i => $sn) {
                $sn = trim($sn);
                $mac = trim($macs[$i] ?? '');
                if (empty($sn)) continue;
                $units[] = [
                    'sn'    => $sn,
                    'mac'   => $mac,
                    'rusak' => !empty($isRusakArr[$i] ?? null),
                ];
            }

            foreach ($units as $unit) {
                ModemDetail::create([
                    'logistik_id' => $perangkat->id,
                    'serial_number' => $unit['sn'],
                    'mac_address' => $unit['mac'],
                    'status_id' => $unit['rusak'] ? LogistikStatus::RUSAK : LogistikStatus::TERSEIDA,
                ]);
            }
        } else {
            // Kategori non-serial (kabel/dropcore, dsb): simpan jumlah rusak di kolom perangkat
            $perangkat->jumlah_rusak = min($jumlahRusak, $jumlah);
            $perangkat->save();
        }

        return redirect('/data/logistik')->with('toast_success', 'Perangkat Berhasil ditambahkan');
    }

    public function updateLogistik(Request $request, $id)
    {
        $perangkat = Perangkat::findOrFail($id);

        $harga = (int) str_replace(['Rp', '.', ' '], '', (string) $request->input('harga'));

        DB::beginTransaction();

        try {
            $perangkat->update([
                'nama_perangkat' => $request->nama_perangkat,
                'harga' => $harga,
                'kategori_id' => $request->filled('kategori') ? $request->kategori : $perangkat->kategori_id,
            ]);

            $kategoriNama = strtolower($perangkat->kategori->nama_logistik ?? '');

            if (LogistikStatus::isSerialized($kategoriNama)) {
                $this->syncSerializedUnits($request, $perangkat, $kategoriNama);
            } else {
                $stok = max(0, (int) $request->input('stok', 0));
                $perangkat->update([
                    'jumlah_stok' => $stok,
                    'jumlah_rusak' => min(max(0, (int) $request->input('jumlah_rusak', 0)), $stok),
                ]);
            }

            DB::commit();
        } catch (\InvalidArgumentException $e) {
            DB::rollBack();

            return redirect('/edit-logistik/'.$id)->with('toast_error', $e->getMessage());
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Gagal update logistik: '.$e->getMessage(), ['perangkat_id' => $id]);

            return redirect('/edit-logistik/'.$id)
                ->with('toast_error', 'Gagal memperbarui logistik. Silakan coba lagi.');
        }

        return redirect('/data/logistik')->with('toast_success', 'Data Berhasil diperbarui');
    }

    /**
     * Sinkronkan unit serial (modem/tenda/olt/odp/odc/htb/splitter) dengan data yang dikirim form.
     *
     * Catatan penting:
     * - Unit yang TIDAK ada di form tidak pernah dihapus. Unit bisa saja baru ditambahkan
     *   oleh proses lain (penerimaan pengadaan, instalasi teknisi) saat form masih terbuka.
     * - Status Terpakai & Maintenance dipertahankan kecuali user menandainya rusak.
     * - Jumlah stok hanya berubah saat ada unit benar-benar ditambah/dihapus;
     *   menandai rusak tidak menambah total stok.
     */
    private function syncSerializedUnits(Request $request, Perangkat $perangkat, string $kategoriNama): void
    {
        $initialUnitCount = ModemDetail::where('logistik_id', $perangkat->id)->count();

        $isSplitter = $kategoriNama === 'splitter';
        $rasio = $request->input('rasio');

        if ($isSplitter && $rasio !== null) {
            ModemDetail::where('logistik_id', $perangkat->id)->update(['rasio' => $rasio]);
        }

        $serials = $request->input('edit_serial_number', []);
        $macs = $request->input('edit_mac_address', []);
        $isRusakArr = $request->input('edit_is_rusak', []);
        $detailIds = $request->input('edit_detail_id', []);

        $serials = is_array($serials) ? array_values($serials) : [];
        $macs = is_array($macs) ? array_values($macs) : [];
        $isRusakArr = is_array($isRusakArr) ? array_values($isRusakArr) : [];
        $detailIds = is_array($detailIds) ? array_values($detailIds) : [];

        $submittedRows = [];
        foreach ($serials as $rowIndex => $rowSn) {
            $submittedRows[] = [
                'sn' => trim((string) $rowSn),
                'detail_id' => $detailIds[$rowIndex] ?? null,
            ];
        }

        // Kalau form mengirim ID unit, baris tanpa ID berarti unit BARU dan harus dibuat.
        // Fallback pencocokan SN hanya dipakai untuk form lama yang sama sekali tanpa ID.
        $hasSubmittedDetailIds = false;
        foreach ($detailIds as $submittedId) {
            if (!empty($submittedId)) {
                $hasSubmittedDetailIds = true;
                break;
            }
        }

        foreach ($serials as $i => $serial) {
            $sn = trim((string) $serial);
            $mac = trim((string) ($macs[$i] ?? ''));
            $detailId = $detailIds[$i] ?? null;
            $markRusak = !empty($isRusakArr[$i]);

            $detail = null;

            if (!empty($detailId)) {
                // Scope ke perangkat ini supaya ID nyasar tidak mengubah perangkat lain.
                $detail = ModemDetail::where('logistik_id', $perangkat->id)->find($detailId);
            }

            // Fallback khusus form lama tanpa edit_detail_id: cocokkan lewat SN
            // supaya tidak membuat duplikat / menambah stok.
            if (!$detail && $sn !== '' && !$hasSubmittedDetailIds) {
                $detail = ModemDetail::where('logistik_id', $perangkat->id)
                    ->where('serial_number', $sn)
                    ->first();
            }

            // Baris lama tanpa SN (mis. unit splitter) dibiarkan apa adanya.
            if (!$detail && $sn === '') {
                continue;
            }

            if ($detail) {
                // Jangan menimpa SN lama dengan kosong.
                if ($sn === '') {
                    continue;
                }

                $statusId = (int) $detail->status_id;

                if ($markRusak) {
                    $statusId = LogistikStatus::RUSAK;
                } elseif ($statusId !== LogistikStatus::TERPAKAI && $statusId !== LogistikStatus::MAINTENANCE) {
                    $statusId = LogistikStatus::TERSEIDA;
                }

                $detail->update([
                    'serial_number' => $sn,
                    'mac_address' => $mac !== '' ? $mac : null,
                    'status_id' => $statusId,
                ]);

                continue;
            }

            // Unit baru: hormati flag rusak dari form.
            if ($hasSubmittedDetailIds) {
                // Bandingkan persis (case-sensitive, abaikan spasi di ujung).
                // Kolasi MySQL utf8mb4_unicode_ci bersifat case-insensitive, sehingga
                // "ABC123" dan "abc123" sebelumnya dianggap SN yang sama.
                $existingUnit = ModemDetail::where('logistik_id', $perangkat->id)
                    ->whereRaw('BINARY TRIM(serial_number) = ?', [$sn])
                    ->first();

                if ($existingUnit) {
                    $statusLabel = [
                        LogistikStatus::TERPAKAI => 'Terpakai',
                        LogistikStatus::TERSEIDA => 'Tersedia',
                        LogistikStatus::RUSAK => 'Rusak',
                        LogistikStatus::MAINTENANCE => 'Maintenance',
                    ][(int) $existingUnit->status_id] ?? 'Status '.$existingUnit->status_id;

                    $customerName = null;
                    if ((int) $existingUnit->status_id === LogistikStatus::TERPAKAI && $existingUnit->customer_id) {
                        $customerName = optional(Customer::withTrashed()->find($existingUnit->customer_id))->nama_customer;
                    }

                    Log::warning('SN duplikat saat tambah unit logistik', [
                        'perangkat_id' => $perangkat->id,
                        'submitted_sn' => $sn,
                        'existing_id' => $existingUnit->id,
                        'existing_sn' => $existingUnit->serial_number,
                        'existing_status' => $existingUnit->status_id,
                        'existing_customer_id' => $existingUnit->customer_id,
                        'existing_customer' => $customerName,
                        'submitted_rows' => $submittedRows,
                    ]);

                    $storedSn = (string) $existingUnit->serial_number;
                    $snHint = $storedSn !== $sn ? ' SN tersimpan: "'.$storedSn.'".' : '';
                    $customerHint = $customerName ? ' Sedang terpakai oleh pelanggan: '.$customerName.'.' : '';

                    throw new \InvalidArgumentException(
                        'SN '.$sn.' sudah terdaftar di perangkat ini (unit #'.$existingUnit->id.', status '.$statusLabel.').'.$snHint.$customerHint
                    );
                }
            }

            ModemDetail::create([
                'logistik_id' => $perangkat->id,
                'serial_number' => $sn,
                'mac_address' => $mac !== '' ? $mac : null,
                'rasio' => $isSplitter ? $rasio : null,
                'status_id' => $markRusak ? LogistikStatus::RUSAK : LogistikStatus::TERSEIDA,
            ]);
        }

        // Total stok hanya berubah kalau ada unit yang benar-benar ditambah/dihapus.
        // Menandai rusak TIDAK boleh menambah total stok.
        $currentUnitCount = ModemDetail::where('logistik_id', $perangkat->id)->count();
        $delta = $currentUnitCount - $initialUnitCount;

        if ($delta > 0) {
            $perangkat->increment('jumlah_stok', $delta);
        } elseif ($delta < 0) {
            $perangkat->decrement('jumlah_stok', min(abs($delta), (int) $perangkat->jumlah_stok));
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function deleteLogistik($id)
    {
        try {
            $logistik = Perangkat::findOrFail($id); // pakai findOrFail biar langsung throw error kalau tidak ada
            $logistik->delete();

            return redirect('/data/logistik')->with('toast_success', 'Berhasil hapus perangkat');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect('/data/logistik')->with('toast_error', 'Perangkat tidak ditemukan');
        } catch (\Exception $e) {
            // log error untuk debugging
            Log::error('Gagal hapus perangkat: '.$e->getMessage());

            return redirect('/data/logistik')->with('toast_error', 'Terjadi kesalahan saat menghapus perangkat');
        }
    }

    public function tracking(Request $request)
    {
        $search = $request->input('search');

        $data = ModemDetail::with('perangkat.kategori', 'status', 'customer')
            ->whereHas('perangkat.kategori', function ($q) {
                $q->whereIn(DB::raw('LOWER(nama_logistik)'), ['modem', 'tenda', 'sfp', 'olt', 'odp', 'odc', 'htb']);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('customer', function ($qc) use ($search) {
                        $qc->where('nama_customer', 'like', "%{$search}%");
                    })
                        ->orWhereHas('perangkat', function ($qp) use ($search) {
                            $qp->where('nama_perangkat', 'like', "%{$search}%");
                        })
                        ->orWhere('mac_address', 'like', "%{$search}%")
                        ->orWhere('serial_number', 'like', "%{$search}%");
                });
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        return view('logistik.tracking-tools', [
            'users' => auth()->user(),
            'roles' => auth()->user()->roles,
            'data' => $data
        ]);
    }

    public function perbaikiBarang($id)
    {
        try {
            $device = ModemDetail::findOrFail($id);
            $device->update([
                'status_id' => 14, // Tersedia
                'customer_id' => null
            ]);
            return redirect()->back()->with('toast_success', 'Barang berhasil diperbaiki dan dikembalikan ke stok Tersedia.');
        } catch (\Exception $e) {
            Log::error('Gagal memperbaiki barang: ' . $e->getMessage());
            return redirect()->back()->with('toast_error', 'Gagal memperbaiki barang: ' . $e->getMessage());
        }
    }

    public function setMaintenanceBarang($id)
    {
        try {
            $device = ModemDetail::findOrFail($id);
            $device->update([
                'status_id' => 4, // Maintenance
                'customer_id' => null
            ]);
            return redirect()->back()->with('toast_success', 'Barang berhasil dipindahkan ke status Maintenance.');
        } catch (\Exception $e) {
            Log::error('Gagal memindahkan ke maintenance: ' . $e->getMessage());
            return redirect()->back()->with('toast_error', 'Gagal memindahkan ke maintenance: ' . $e->getMessage());
        }
    }

    public function afkirBarang($id)
    {
        try {
            $device = ModemDetail::findOrFail($id);
            $device->update([
                'status_id' => 15, // Rusak
                'customer_id' => null
            ]);
            return redirect()->back()->with('toast_success', 'Barang berhasil di-afkir ke status Rusak.');
        } catch (\Exception $e) {
            Log::error('Gagal meng-afkir barang: ' . $e->getMessage());
            return redirect()->back()->with('toast_error', 'Gagal meng-afkir barang: ' . $e->getMessage());
        }
    }

    public function buangBarang($id)
    {
        try {
            $device = ModemDetail::findOrFail($id);
            
            DB::beginTransaction();
            
            $perangkat = Perangkat::find($device->logistik_id);
            if ($perangkat && $perangkat->jumlah_stok > 0) {
                $perangkat->decrement('jumlah_stok');
            }
            
            $device->delete();
            
            DB::commit();
            return redirect()->back()->with('toast_success', 'Barang rusak berhasil dihapus permanen dari sistem.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal menghapus barang rusak: ' . $e->getMessage());
            return redirect()->back()->with('toast_error', 'Gagal menghapus barang rusak: ' . $e->getMessage());
        }
    }

    public function sync()
    {
        $perangkat = Perangkat::with('kategori')->get();

        DB::beginTransaction();

        try {
            $updated = 0;
            foreach ($perangkat as $item) {
                if (!LogistikStatus::isSerialized($item->kategori->nama_logistik ?? '')) {
                    continue;
                }

                $fisik = ModemDetail::where('logistik_id', $item->id)->count();
                if ((int) $item->jumlah_stok !== (int) $fisik) {
                    $item->jumlah_stok = $fisik;
                    $item->save();
                    $updated++;
                }
            }

            DB::commit();

            return redirect()->back()->with('toast_success', "Sinkronisasi stok selesai. {$updated} perangkat diperbarui.");
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Gagal sinkronisasi stok: ' . $e->getMessage());
            return redirect()->back()->with('toast_error', 'Gagal sinkronisasi stok: ' . $e->getMessage());
        }
    }


}
