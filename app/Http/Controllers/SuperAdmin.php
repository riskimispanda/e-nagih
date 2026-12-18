<?php

namespace App\Http\Controllers;

use App\Imports\UpgradeCustomer;
use Illuminate\Http\Request;
use App\Models\Pembayaran;
use App\Models\Invoice;
use App\Models\Status;
use Carbon\Carbon;
use Spatie\Activitylog\Models\Activity;
use App\Models\Paket;
use App\Models\Kas;
use App\Models\Customer;
use App\Models\KategoriTiket;
use App\Services\ChatServices;
use App\Services\MikrotikServices;
use App\Models\User;
use App\Models\Roles;
use App\Models\BeritaAcara;
use App\Models\FailedBlockLog;
use App\Models\Router;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;
use App\Services\QontakServices;


class SuperAdmin extends Controller
{
  public function index(Request $request)
  {
    $search = mb_substr(trim((string) $request->query('search', '')), 0, 100);
    $koneksi = in_array((string) $request->query('koneksi', ''), ['3', '9'], true) ? (string) $request->query('koneksi') : '';
    $tagihan = in_array((string) $request->query('tagihan', ''), ['7', '8'], true) ? (string) $request->query('tagihan') : '';
    $statusBa = in_array((string) $request->query('status_ba', ''), ['aktif', 'expired'], true) ? (string) $request->query('status_ba') : '';
    $tanggalDari = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $request->query('tanggal_dari', '')) ? (string) $request->query('tanggal_dari') : '';
    $tanggalSampai = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $request->query('tanggal_sampai', '')) ? (string) $request->query('tanggal_sampai') : '';
    $perPageInput = (int) $request->query('per_page', 15);
    $perPage = in_array($perPageInput, [15, 25, 50, 100], true) ? $perPageInput : 15;

    $query = BeritaAcara::query()
      ->select([
        'BeritaAcara.id',
        'BeritaAcara.customer_id',
        'BeritaAcara.invoice_id',
        'BeritaAcara.tanggal_ba',
        'BeritaAcara.tanggal_selesai_ba',
        'BeritaAcara.created_at',
        'BeritaAcara.updated_at',
      ])
      ->with([
        'invoice:id,status_id',
        'customer' => fn ($q) => $q->withTrashed()
          ->select(['id', 'nama_customer', 'alamat', 'paket_id', 'status_id', 'deleted_at'])
          ->with('paket:id,nama_paket'),
      ]);

    if ($search !== '' || $koneksi !== '') {
      $query->leftJoin('customer', 'customer.id', '=', 'BeritaAcara.customer_id');
    }

    if ($search !== '') {
      $query->leftJoin('paket', 'paket.id', '=', 'customer.paket_id');
      $like = '%' . addcslashes($search, '%_\\') . '%';
      $query->where(function ($q) use ($like) {
        $q->where('customer.nama_customer', 'like', $like)
          ->orWhere('customer.alamat', 'like', $like)
          ->orWhere('paket.nama_paket', 'like', $like);
      });
    }

    if ($koneksi !== '') {
      $query->where('customer.status_id', (int) $koneksi);
    }

    if ($tagihan !== '') {
      $query->leftJoin('invoice', 'invoice.id', '=', 'BeritaAcara.invoice_id')
        ->where('invoice.status_id', (int) $tagihan);
    }

    if ($statusBa === 'aktif') {
      $today = now()->toDateString();
      $query->where('BeritaAcara.tanggal_selesai_ba', '>=', $today);
    } elseif ($statusBa === 'expired') {
      $today = now()->toDateString();
      $query->where(function ($q) use ($today) {
        $q->whereNull('BeritaAcara.tanggal_selesai_ba')
          ->orWhere('BeritaAcara.tanggal_selesai_ba', '')
          ->orWhere('BeritaAcara.tanggal_selesai_ba', '<', $today);
      });
    }

    if ($tanggalDari !== '') {
      $query->where('BeritaAcara.tanggal_ba', '>=', $tanggalDari . ' 00:00:00');
    }

    if ($tanggalSampai !== '') {
      $query->where('BeritaAcara.tanggal_ba', '<=', $tanggalSampai . ' 23:59:59');
    }

    $query->orderByDesc('BeritaAcara.created_at')->orderByDesc('BeritaAcara.id');

    $data = $query->paginate($perPage)->withQueryString();

    $hasActiveFilters = $search !== '' || $koneksi !== '' || $tagihan !== '' || $statusBa !== '' || $tanggalDari !== '' || $tanggalSampai !== '';
    $countCustomer = Customer::whereIn('status_id', [3, 9])->count();
    $countBeritaAcara = $hasActiveFilters ? BeritaAcara::count() : $data->total();

    return view('SuperAdmin.payment.berita-acara', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $data,
      'countCustomer' => $countCustomer,
      'countBerita' => $countBeritaAcara,
      'filters' => compact('search', 'koneksi', 'tagihan', 'statusBa', 'tanggalDari', 'tanggalSampai', 'perPage'),
      'hasActiveFilters' => $hasActiveFilters,
    ]);
  }

  public function approvalPembayaran(Request $request)
  {
    // Get filter parameters
    $search = $request->get('search');
    $status = $request->get('status');
    $metode = $request->get('metode');
    $startDate = $request->get('start_date');
    $endDate = $request->get('end_date');

    // Build query for payment confirmation requests
    // Get payments that need confirmation (not yet approved/paid)
    $query = Pembayaran::with(['invoice.customer', 'invoice.paket', 'status', 'user'])
      ->whereHas('status', function ($q) {
        // Exclude already confirmed payments (status_id 8 = Sudah Bayar)
        $q->where('id', '!=', 8);
      })
      ->orderBy('created_at', 'desc');

    // Apply search filter
    if ($search) {
      $query->whereHas('invoice.customer', function ($q) use ($search) {
        $q->where('nama_customer', 'like', '%' . $search . '%');
      })->orWhereHas('invoice.paket', function ($q) use ($search) {
        $q->where('nama_paket', 'like', '%' . $search . '%');
      })->orWhere('metode_bayar', 'like', '%' . $search . '%');
    }

    // Apply status filter
    if ($status) {
      $query->where('status_id', $status);
    }

    // Apply payment method filter
    if ($metode) {
      $query->where('metode_bayar', $metode);
    }

    // Apply date range filter
    if ($startDate) {
      $query->whereDate('tanggal_bayar', '>=', $startDate);
    }
    if ($endDate) {
      $query->whereDate('tanggal_bayar', '<=', $endDate);
    }

    $paymentRequests = $query->paginate(15);

    // Get statistics
    $totalRequests = Pembayaran::whereHas('status', function ($q) {
      $q->where('id', '!=', 8);
    })->count();

    $todayRequests = Pembayaran::whereHas('status', function ($q) {
      $q->where('id', '!=', 8);
    })->whereDate('created_at', Carbon::today())->count();

    $pendingAmount = Pembayaran::whereHas('status', function ($q) {
      $q->where('id', '!=', 8);
    })->sum('jumlah_bayar');

    // Get available payment methods for filter
    $paymentMethods = Pembayaran::distinct()->pluck('metode_bayar')->filter()->values();

    // Get available statuses for filter
    $statuses = Status::whereIn('id', [1, 2, 7, 8, 10])->get(); // Common payment statuses

    return view('/SuperAdmin/payment/approve-pembayaran', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'paymentRequests' => $paymentRequests,
      'totalRequests' => $totalRequests,
      'todayRequests' => $todayRequests,
      'pendingAmount' => $pendingAmount,
      'paymentMethods' => $paymentMethods,
      'statuses' => $statuses,
      'search' => $search,
      'status' => $status,
      'metode' => $metode,
      'startDate' => $startDate,
      'endDate' => $endDate,
    ]);
  }

  public function acc($id)
  {
    $pembayaran = Pembayaran::find($id);
    $pembayaran->status_id = 8;
    $pembayaran->save();

    $invoice = Invoice::find($pembayaran->invoice_id);

    $tagihanTotal = $invoice->tagihan + $invoice->tambahan - $invoice->saldo;
    $tunggakan = max($tagihanTotal - $pembayaran->jumlah_bayar, 0);

    $invoice->status_id = 8;
    $invoice->save();

    $chat = new ChatServices();
    $chat->pembayaranBerhasil($invoice->customer->no_hp, $pembayaran);

    $customer = Customer::find($invoice->customer_id);
    $customer->status_id = 3;
    $customer->save();

    $mikrotik = new MikrotikServices();
    $client = MikrotikServices::connect($customer->router);
    $mikrotik->removeActiveConnections($client, $customer->usersecret); // Hapus koneksi aktif
    $mikrotik->unblokUser($client, $customer->usersecret, $customer->paket->paket_name); // Unblok user & kembalikan profil

    // Tanggal awal bulan depan
    $tanggalAwal = Carbon::parse($invoice->jatuh_tempo)->addMonthsNoOverflow()->startOfMonth(); // 1 bulan depan
    $tanggalJatuhTempo = $tanggalAwal->copy()->endOfMonth(); // Akhir bulan depan
    $tanggalBlokir = $invoice->tanggal_blokir; // Blokir H+3

    // Cek apakah sudah ada invoice untuk bulan berikutnya
    $sudahAda = Invoice::where('customer_id', $invoice->customer_id)
      ->whereMonth('jatuh_tempo', $tanggalJatuhTempo->month)
      ->whereYear('jatuh_tempo', $tanggalJatuhTempo->year)
      ->exists();

    // Buat Invoice Baru
    if (!$sudahAda) {
      Invoice::create([
        'customer_id' => $invoice->customer_id,
        'paket_id' => $customer->paket_id,
        'tagihan' => $customer->paket->harga,
        'tambahan' => 0,
        'saldo' => $pembayaran->saldo,
        'status_id' => 7, // Belum bayar
        'created_at' => $tanggalAwal,
        'updated_at' => $tanggalAwal,
        'jatuh_tempo' => $tanggalJatuhTempo,
        'tanggal_blokir' => $tanggalBlokir,
        'tunggakan' => $tunggakan,
      ]);
    }

    // Kas baru
    Kas::create([
      'debit' => $pembayaran->jumlah_bayar,
      'kas_id' => 1,
      'keterangan' => 'Pembayaran diterima dari ' . $pembayaran->invoice->customer->nama_customer,
      'tanggal_kas' => $pembayaran->tanggal_bayar,
      'user_id' => $pembayaran->user_id
    ]);

    return redirect()->back()->with('success', 'Pembayaran berhasil disetujui');
  }

  public function logAktivitas(Request $request)
  {
    $perPage = min((int) $request->get('per_page', 10), 500);
    $filterRole = $request->get('roles');
    $filterDate = $request->get('date');
    $search = $request->get('search');

    $logs = Activity::with('causer')
      ->when($filterRole, function ($query) use ($filterRole) {
        $query->whereHas('causer', function ($q) use ($filterRole) {
          $q->where('roles_id', $filterRole);
        });
      })
      ->when($filterDate, function ($query) use ($filterDate) {
        // ganti ke updated_at jika memang mau filter berdasarkan updated_at
        $query->whereDate('created_at', $filterDate);
      })
      ->when($search, function ($query) use ($search) {
        // Kelompokkan agar orWhere tidak “membatalkan” filter lain
        $query->where(function ($qq) use ($search) {
          $qq->where('description', 'like', "%{$search}%")
            ->orWhereHas('causer', function ($c) use ($search) {
              $c->where('name', 'like', "%{$search}%");
            });
        });
      })
      ->latest('created_at')
      ->paginate($perPage)
      ->appends($request->query()); // bawa semua query (?roles, ?date, ?search, ?per_page)

    $role = Roles::whereIn('id', [1, 2, 3, 4, 5, 6, 7])->get();

    // ---- Dashboard statistik ----
    $totalToday = Activity::whereDate('created_at', today())->count();

    // Aktivitas per hari (7 hari terakhir)
    $daily = Activity::where('created_at', '>=', now()->subDays(6)->startOfDay())
      ->selectRaw("DATE(created_at) as date, COUNT(*) as total")
      ->groupBy('date')
      ->orderBy('date')
      ->pluck('total', 'date');

    $chartLabels = collect(range(6, 0))->map(function ($i) {
      return now()->subDays($i)->format('d M');
    });
    $chartData = $chartLabels->map(function ($label, $i) use ($daily) {
      $date = now()->subDays(6 - $i)->toDateString();
      return $daily->get($date, 0);
    });

    // Breakdown per role — agregasi di DB agar tidak memuat seluruh tabel ke memori
    $activityTable = (new Activity)->getTable();
    $causerType = (new User)->getMorphClass();

    $perRole = DB::table($activityTable)
      ->join('users', function ($join) use ($causerType, $activityTable) {
        $join->on('users.id', '=', $activityTable . '.causer_id')
          ->where($activityTable . '.causer_type', '=', $causerType);
      })
      ->leftJoin('roles', 'roles.id', '=', 'users.roles_id')
      ->selectRaw("COALESCE(roles.name, 'Unknown') AS role_name, COUNT(*) AS total")
      ->groupBy(DB::raw("COALESCE(roles.name, 'Unknown')"))
      ->orderByDesc('total')
      ->pluck('total', 'role_name');

    // Top user paling aktif (7 hari terakhir) — agregasi di DB
    $topUsers = DB::table($activityTable)
      ->join('users', function ($join) use ($causerType, $activityTable) {
        $join->on('users.id', '=', $activityTable . '.causer_id')
          ->where($activityTable . '.causer_type', '=', $causerType);
      })
      ->where($activityTable . '.created_at', '>=', now()->subDays(7)->startOfDay())
      ->selectRaw('users.name, COUNT(*) AS total')
      ->groupBy('users.id', 'users.name')
      ->orderByDesc('total')
      ->limit(5)
      ->pluck('total', 'name');

    // Histori terakhir update (7 hari)
    $recentUpdate = Activity::latest('created_at')->first();

    return view('log.aktivitas', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'logs' => $logs,
      'role' => $role,
      'totalToday' => $totalToday,
      'chartLabels' => $chartLabels->values(),
      'chartData' => $chartData->values(),
      'perRole' => $perRole,
      'topUsers' => $topUsers,
      'recentUpdate' => $recentUpdate,
      'roleMax' => max((int) $perRole->max(), 1),
      'activityMax' => max((int) $chartData->max(), 1),
    ]);
  }

  public function logBlokirGagal(Request $request)
  {
    $perPage = min((int) $request->get('per_page', 10), 500);
    $filterErrorType = $request->get('error_type');
    $filterSource = $request->get('source');
    $filterDate = $request->get('date');
    $search = $request->get('search');

    $logs = FailedBlockLog::with('customer', 'invoice', 'router')
      ->when($filterErrorType, function ($query) use ($filterErrorType) {
        $query->where('error_type', $filterErrorType);
      })
      ->when($filterSource, function ($query) use ($filterSource) {
        $query->where('source', $filterSource);
      })
      ->when($filterDate, function ($query) use ($filterDate) {
        $query->whereDate('created_at', $filterDate);
      })
      ->when($search, function ($query) use ($search) {
        $query->where(function ($qq) use ($search) {
          $qq->where('error_message', 'like', "%{$search}%")
            ->orWhere('usersecret', 'like', "%{$search}%")
            ->orWhereHas('customer', function ($c) use ($search) {
              $c->where('nama_customer', 'like', "%{$search}%");
            });
        });
      })
      ->latest('created_at')
      ->paginate($perPage)
      ->appends($request->query());

    $errorTypes = FailedBlockLog::select('error_type')->distinct()->pluck('error_type');

    return view('log.blokir-gagal', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'logs' => $logs,
      'errorTypes' => $errorTypes,
    ]);
  }

  /**
   * Coba blokir ulang pelanggan langsung dari halaman log blokir gagal
   */
  public function retryBlokir($id)
  {
    $log = FailedBlockLog::with('customer', 'invoice', 'router')->findOrFail($id);
    $customer = $log->customer;

    if (!$customer) {
      return redirect()->back()->with('toast_error', 'Pelanggan tidak ditemukan.');
    }

    $router = $log->router ?? $customer->router;
    if (!$router) {
      return redirect()->back()->with('toast_error', "Gagal retry: Pelanggan {$customer->nama_customer} tidak memiliki router yang valid.");
    }

    try {
      $client = MikrotikServices::connect($router);

      $errorInfo = [];
      $profileResult = MikrotikServices::changeUserProfileSingle($client, $customer->usersecret, 'ISOLIREBILLING', $errorInfo);

      if ($profileResult === false) {
        $errorType = $errorInfo['type'] ?? 'unknown_error';
        $errorMsg = $errorInfo['message'] ?? 'Gagal mengubah profile di MikroTik';

        $log->update([
          'error_type' => $errorType,
          'error_message' => "Retry Gagal: " . $errorMsg,
          'source' => 'manual',
        ]);

        return redirect()->back()->with('toast_error', "Gagal memblokir: {$errorMsg}");
      }

      // Berhasil di Mikrotik, update status pelanggan di database
      $customer->status_id = 9;
      $customer->save();

      // Putus koneksi aktif pelanggan agar profile isolir langsung aktif
      MikrotikServices::removeActiveConnections($client, $customer->usersecret);

      // Catat log aktivitas
      activity('Blokir Retry')
        ->causedBy(auth()->user())
        ->log(auth()->user()->name . ' Berhasil melakukan retry blokir kepada pelanggan ' . $customer->nama_customer);

      return redirect()->back()->with('success', "Berhasil memblokir pelanggan {$customer->nama_customer}. Profile Mikrotik telah diubah ke ISOLIREBILLING.");
    } catch (\Exception $e) {
      $log->update([
        'error_type' => str_contains($e->getMessage(), 'konek') ? 'connection_failed' : 'api_exception',
        'error_message' => "Retry Exception: " . $e->getMessage(),
        'error_detail' => $e->getTraceAsString(),
        'source' => 'manual',
      ]);

      return redirect()->back()->with('toast_error', "Terjadi kesalahan saat retry: " . $e->getMessage());
    }
  }

  public function kirimUlang($id)
  {
    $pembayaran = Pembayaran::with('invoice.customer')->findOrFail($id);
    $chat = new QontakServices();
    $chat->konfirmasiPembayaran($pembayaran->invoice->customer->no_hp, $pembayaran);
    return redirect('/data/pembayaran')->with('success', 'Berhasil Kirim Notifikasi Pembayaran');
  }


  public function logDetail($id)
  {
    $log = Activity::find($id);
    $profil = $log->causer->profile;
    $prop = $log->properties;
    // dd($prop);
    $paket = Paket::find($prop['paket_id'] ?? null);
    $agen = User::find($prop['agen_id'] ?? null);
    // dd($paket);
    return view('/log/logs-detail', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'log' => $log,
      'profil' => $profil,
      'prop' => $prop,
      'paket' => $paket,
      'agen' => $agen
    ]);
  }

  /**
   * Filter whats_log global invoice dengan mendukung nama bulan locale aplikasi maupun Indonesia.
   */
  private function applyGlobalInvoiceLogFilter($query, array $pesanPrefixes, array $activeStatuses)
  {
    return $query->where('jenis_pesan', 'kirim_invoice')
      ->where(function ($q) use ($pesanPrefixes) {
        foreach ($pesanPrefixes as $prefix) {
          $q->orWhere('pesan', 'like', $prefix . '%');
        }
      })
      ->whereIn('status_pengiriman', $activeStatuses);
  }

  public function globalInvoice(Request $request, QontakServices $chat)
  {
    $bulan = (int) ($request->input('bulan') ?: now()->month);
    $tahun = (int) ($request->input('tahun') ?: now()->year);
    $mode = $request->input('mode', 'process'); // 'count' atau 'process'
    $offset = max((int) $request->input('offset', 0), 0);
    $afterIdParam = $request->input('after_id');
    $afterId = ($afterIdParam !== null && $afterIdParam !== '') ? max((int) $afterIdParam, 0) : null;
    $limit = min(max((int) $request->input('limit', 5), 1), 25);

    $activeStatuses = ['sent', 'pending', 'todo', 'delivered', 'read'];
    $namaBulan = Carbon::create()->month($bulan)->isoFormat('MMMM');
    $namaBulanId = Carbon::create()->month($bulan)->locale('id')->translatedFormat('F');
    $pesanPrefixes = array_values(array_unique([
      "Invoice Global ({$namaBulan} {$tahun})",
      "Invoice Global ({$namaBulanId} {$tahun})",
    ]));

    // Kriteria lama globalInvoice: customer tidak trashed dengan no_hp valid & invoice status belum bayar (7)
    $validCustomerQuery = Customer::query()
      ->whereNull('deleted_at')
      ->whereNotNull('no_hp')
      ->where('no_hp', '!=', '')
      ->whereHas('invoice', function ($q) use ($bulan, $tahun) {
        $q->where('status_id', 7)
          ->whereMonth('jatuh_tempo', $bulan)
          ->whereYear('jatuh_tempo', $tahun);
      });

    if ($mode === 'count') {
      $total = (clone $validCustomerQuery)->count();
      $alreadySent = 0;

      if ($total > 0) {
        $eligibleCustomerIdsSubquery = (clone $validCustomerQuery)->select('id');
        $alreadySent = $this->applyGlobalInvoiceLogFilter(
          DB::table('whats_log')->whereIn('customer_id', $eligibleCustomerIdsSubquery),
          $pesanPrefixes,
          $activeStatuses
        )
          ->distinct('customer_id')
          ->count('customer_id');
      }

      return response()->json([
        'status' => 'success',
        'total' => $total,
        'already_sent' => $alreadySent,
        'to_send' => max($total - $alreadySent, 0),
      ]);
    }

    try {
      $template = $chat->resolveTemplateByName('payment_invoice');
    } catch (\Throwable $e) {
      Log::error('Gagal mengambil template payment_invoice: ' . $e->getMessage());

      return response()->json([
        'status' => 'error',
        'message' => 'Gagal menghubungi Mekari Qontak: ' . $e->getMessage(),
      ], 500);
    }

    if (!$template || !is_array($template) || empty($template['id'])) {
      return response()->json([
        'status' => 'error',
        'message' => "Template 'payment_invoice' tidak ditemukan di Mekari Qontak.",
      ], 422);
    }

    $batchQuery = (clone $validCustomerQuery)->orderBy('id', 'asc');
    if ($afterId !== null) {
      $batchQuery->where('id', '>', $afterId);
    } else {
      $batchQuery->skip($offset);
    }

    $fetchedCustomers = $batchQuery->take($limit + 1)->get();
    $hasMore = $fetchedCustomers->count() > $limit;
    $customersBatch = $fetchedCustomers->take($limit);

    if ($customersBatch->isEmpty()) {
      return response()->json([
        'status' => 'success',
        'processed' => 0,
        'sent' => 0,
        'skipped' => 0,
        'failed' => 0,
        'offset_next' => $offset,
        'last_id' => $afterId,
        'has_more' => false,
      ]);
    }

    $batchCustomerIds = $customersBatch->pluck('id')->all();

    $alreadySentMap = $this->applyGlobalInvoiceLogFilter(
      DB::table('whats_log')->whereIn('customer_id', $batchCustomerIds),
      $pesanPrefixes,
      $activeStatuses
    )
      ->pluck('customer_id')
      ->flip();

    $invoicesByCustomer = Invoice::with('customer', 'paket')
      ->where('status_id', 7)
      ->whereMonth('jatuh_tempo', $bulan)
      ->whereYear('jatuh_tempo', $tahun)
      ->whereIn('customer_id', $batchCustomerIds)
      ->get()
      ->groupBy('customer_id');

    $dispatchedCount = 0;
    $skippedCount = 0;
    $failedCount = 0;

    foreach ($customersBatch as $customer) {
      if ($alreadySentMap->has($customer->id)) {
        $skippedCount++;
        continue;
      }

      $invoiceGroup = $invoicesByCustomer->get($customer->id);
      if (!$invoiceGroup || $invoiceGroup->isEmpty()) {
        $skippedCount++;
        continue;
      }

      $status = 'pending';
      $errorMessage = null;
      $broadcastId = null;

      try {
        $hasil = $chat->notifTagihanMassal($customer->no_hp, $invoiceGroup, $template);

        if (isset($hasil['success']) && $hasil['success'] === false) {
          $status = 'failed';
          $errorMessage = is_string($hasil['error'] ?? null)
            ? $hasil['error']
            : 'Internal Server Error';
          $failedCount++;
        } elseif (isset($hasil['status']) && in_array(strtolower((string) $hasil['status']), ['failed', 'error'], true)) {
          $status = 'failed';
          $errorMessage = $hasil['error']['message'] ?? $hasil['message'] ?? 'Message rejected';
          $failedCount++;
        } else {
          $status = $hasil['status'] ?? 'pending';
          $broadcastId = $hasil['message_id'] ?? null;
          $dispatchedCount++;
        }
      } catch (\Throwable $e) {
        $status = 'failed';
        $errorMessage = $e->getMessage();
        $failedCount++;
        Log::error("Gagal memproses globalInvoice untuk customer {$customer->id}: " . $e->getMessage());
      }

      // Logika Update Otomatis Field Cek Tabel Invoice
      $cekValue = ($status === 'failed') ? 0 : 1;
      $invoiceIds = $invoiceGroup->pluck('id')->all();
      Invoice::whereIn('id', $invoiceIds)->update(['cek' => $cekValue]);

      DB::table('whats_log')->insert([
        'customer_id' => $customer->id,
        'jenis_pesan' => 'kirim_invoice',
        'pesan' => "Invoice Global ({$namaBulanId} {$tahun})",
        'qontak_broadcast_id' => $broadcastId,
        'status_pengiriman' => $status,
        'no_tujuan' => $customer->no_hp,
        'error_message' => $errorMessage,
        'created_at' => Carbon::now(),
        'updated_at' => Carbon::now(),
      ]);

      // Jeda 100 milidetik per request hanya saat memanggil Qontak API
      usleep(100000);
    }

    // Catat aktivitas jika batch pertama
    if ($offset === 0 && ($afterId === null || $afterId === 0)) {
      activity('Send Invoice')
        ->causedBy(auth()->user())
        ->log(auth()->user()->name . " Memulai pengiriman invoice global batching ({$namaBulanId} {$tahun})");
    }

    return response()->json([
      'status' => 'success',
      'processed' => $customersBatch->count(),
      'sent' => $dispatchedCount,
      'skipped' => $skippedCount,
      'failed' => $failedCount,
      'offset_next' => $offset + $customersBatch->count(),
      'last_id' => $customersBatch->last()?->id ?? $afterId,
      'has_more' => $hasMore,
    ]);
  }

  public function kirimInvoice($id)
  {
    $invoice = Invoice::with('customer')->findOrFail($id);

    // Cegah kirim manual ke customer yang sudah di-soft-delete
    if ($invoice->customer->trashed()) {
      return redirect()->back()->with('error', 'Tidak dapat mengirim invoice. User telah dinonaktifkan / dihapus.');
    }

    $customerName = $invoice->customer->nama_customer;
    $chat = new QontakServices();
    $hasil = $chat->notifTagihan($invoice->customer->no_hp, $invoice);

    // Logika Update Otomatis Field Cek Tabel Invoice
    if (isset($hasil['success']) && $hasil['success'] === false) {
        $invoice->cek = 0;
    } else if (isset($hasil['status']) && ($hasil['status'] === 'failed' || $hasil['status'] === 'error')) {
        $invoice->cek = 0;
    } else {
        $invoice->cek = 1;
    }
    $invoice->save();

    activity('Send Invoice')
      ->causedBy(auth()->user())
      ->log(auth()->user()->name . ' Mengirim invoice ke ' . $invoice->customer->nama_customer);
    return redirect()->back()->with('success', "Invoice berhasil dikirim ke {$customerName}.");
  }

  public function hapusUser($id)
  {
    $user = User::find($id);
    $user->delete();
    return redirect()->back()->with('success', 'User berhasil dihapus');
  }


  public function requestEdit()
  {
    $pembayaran = Pembayaran::where('status_id', 1)->paginate(10);
    return view('/keuangan/editPembayaran', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'pembayaran' => $pembayaran
    ]);
  }

  public function konfirmasiEditPembayaran($id)
  {
    $pembayaran = Pembayaran::findOrFail($id);
    $pembayaran->update([
      'status_id' => 8,
      'jumlah_bayar' => $pembayaran->jumlah_bayar_baru,
      'metode_bayar' => $pembayaran->metode_bayar_new
    ]);

    $kas = Kas::where('customer_id', $pembayaran->invoice->customer_id);
    $kas->update([
      'debit' => $pembayaran->jumlah_bayar_baru,
      'status_id' => 3
    ]);

    // Catat Log Aktivitas
    activity('Super Admin')
      ->causedBy(auth()->user())
      ->performedOn($pembayaran)
      ->log(auth()->user()->name . ' Mengkonfirmasi request edit pembayaran dari ' . $pembayaran->admin->name);

    return redirect('/data/pembayaran')->with('toast_success', 'Berhasil Konfirmasi Edit Pembayaran');

  }

  public function rejectEditPembayaran($id)
  {
    $pembayaran = Pembayaran::findOrFail($id);
    $pembayaran->update([
      'status_id' => 8,
      'jumlah_bayar' => $pembayaran->jumlah_bayar,
      'metode_bayar' => $pembayaran->metode_bayar
    ]);
    // Catat Log Aktivitas
    activity('Super Admin')
      ->causedBy(auth()->user())
      ->performedOn($pembayaran)
      ->log(auth()->user()->name . ' Mengkonfirmasi request edit pembayaran dari ' . $pembayaran->admin->name);
    return redirect('/data/pembayaran')->with('toast_success', 'Berhasil Di Reject');
  }

  public function FormBeritaAcara(Request $request, $id)
  {
    $data = Customer::with(['paket:id,nama_paket', 'status:id,nama_status'])->findOrFail($id);
    $kategori = KategoriTiket::all();
    return view('SuperAdmin.payment.form-berita-acara', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $data,
      'kategori' => $kategori,
    ]);
  }

  public function StoreBeritaAcara(Request $request, $id)
  {
    DB::beginTransaction();
    $customer = null;

    try {
      $customer = Customer::findOrFail($id);

      // Ambil invoice terakhir dengan status tertentu (opsional)
      $invoice = $customer->invoice()->latest()->first();

      if (!$invoice) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Invoice tidak ditemukan untuk customer ini.');
      }

      // Simpan berita acara
      BeritaAcara::create([
        'customer_id' => $customer->id,
        'invoice_id' => $invoice->id,
        'tanggal_ba' => Carbon::parse($request->tanggal_mulai),
        'tanggal_selesai_ba' => Carbon::parse($request->tanggal_selesai),
        'keterangan' => $request->keterangan,
        'kategori_tiket' => $request->kategori,
        'admin_id' => auth()->user()->id,
      ]);

      DB::commit();
      Log::info('Berhasil Membuat Berita Acara Untuk Customer: ' . $customer->nama_customer);
      return redirect('/berita-acara')->with('success', 'Berhasil Membuat Berita Acara');
    } catch (\Exception $e) {
      DB::rollBack();
      $customerLabel = $customer?->nama_customer ?? "ID {$id}";
      Log::error('Gagal Membuat Berita Acara Untuk Customer: ' . $customerLabel . ' Error: ' . $e->getMessage());
      return redirect()->back()->with('error', 'Gagal membuat Berita Acara: ' . $e->getMessage());
    }
  }

  public function PreviewBeritaAcara($id)
  {
    $data = BeritaAcara::where('customer_id', $id)->latest()->first();
    $invoice = $data->customer->invoice()->latest()->first();
    return view('SuperAdmin.payment.preview-berita-acara', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $data,
      'invoice' => $invoice,
    ]);
  }

  public function viewBeritaAcara()
  {
    $data = Customer::select(['id', 'nama_customer', 'alamat', 'paket_id', 'status_id'])
      ->with('paket:id,nama_paket')
      ->whereIn('status_id', [3, 9])
      ->orderBy('nama_customer')
      ->get();
    return view('SuperAdmin.payment.view-berita-acara', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $data,
    ]);
  }

  public function ApproveBeritaAcara($id)
  {
    $data = Customer::findOrFail($id);
    $berita = BeritaAcara::where('customer_id', $id)->latest()->first();

    if (!$berita) {
      return redirect('/berita-acara')->with('error', 'Berita Acara tidak ditemukan.');
    }

    $updatePayload = [
      'noc_id' => auth()->user()->id,
    ];
    if ($berita->tanggal_selesai_ba) {
      $updatePayload['tanggal_selesai_ba'] = $berita->tanggal_selesai_ba->format('Y-m-d H:i:s');
    }

    // Update Berita acara
    $berita->update($updatePayload);

    // Update Mikrotik Profile sesuai Usersecret
    if ($data->status_id == 9) {
      $mikrotik = new MikrotikServices();
      $client = MikrotikServices::connect($data->router);
      $mikrotik->unblokUser($client, $data->usersecret, $data->paket->paket_name);
      $mikrotik->removeActiveConnections($client, $data->usersecret);

      // Update Status Id ke 3
      $data->update([
        'status_id' => 3
      ]);
    }

    // Catat Log Aktivitas
    activity('NOC')
      ->causedBy(auth()->user())
      ->log(auth()->user()->name . ' Menyetujui pengajuan Aktivasi sementara dari ' . $berita->admin->name . ' Untuk pelanggan ' . $berita->customer->nama_customer);

    return redirect('/berita-acara')->with('toast_success', 'Berhasil Menyetujui');
  }

  public function hapusBeritaAcara($id)
  {
    $data = BeritaAcara::findOrFail($id);
    $data->delete();

    // Catat Log Aktivitas
    activity('Hapus BA')
      ->causedBy(auth()->user())
      ->log(auth()->user()->name . ' Menghapus Berita Acara');

    return redirect('/berita-acara')->with('toast_success', 'Berhasil Menghapus Berita Acara');
  }

  public function importUpgrade(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    try {
      Excel::import(new UpgradeCustomer, $request->file('file'));
      return redirect()->back()->with('success', 'Data customer berhasil diimport!');
    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Gagal import: ' . $e->getMessage());
    }
  }
}
