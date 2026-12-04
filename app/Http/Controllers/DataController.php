<?php
namespace App\Http\Controllers;

use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;
use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\Metode;
use App\Models\Pembayaran;
use App\Events\UpdateBaru;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\Month;
use App\Models\Paket;
use App\Models\Router;
use App\Models\Server as BTS;
use App\Models\Lokasi;
use App\Models\ODC;
use App\Models\ODP;
use App\Models\Koneksi;
use App\Models\MediaKoneksi;
use App\Models\Perangkat;
use App\Models\Invoice;
use App\Services\MikrotikServices;
use App\Imports\CustomerImport;
use App\Imports\CustomerKhusus;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ModemDetail;
use App\Models\TiketOpen;
use App\Models\User;
use App\Helpers\LogistikStatus;

class DataController extends Controller
{
  public function pelanggan(Request $request)
  {
    // Get search and sort parameters
    $search = $request->get('search');
    $sort = $request->get('sort', 'default');
    $perPage = $request->get('per_page', 10);
    $perPage = $perPage > 500 ? 500 : $perPage;
    $agen_id = $request->get('agen_id');

    // Build base query
    $query = Customer::with([
      'status',
      'paket',
      'invoice.status',
      'invoice',
      'getServer',
      'odp.odc.olt'
    ])->whereIn('status_id', [3, 4, 9, 16, 17])
      ->whereNull('deleted_at');

    if ($agen_id) {
      $query->where('agen_id', $agen_id);
    }

    $import = Customer::where('cek', 'Imported')->count();
    $dismantle = Customer::onlyTrashed()
      ->whereNotNull('deleted_at')
      ->whereMonth('deleted_at', now()->month)
      ->whereYear('deleted_at', now()->year)
      ->orderBy('deleted_at', 'desc')
      ->count();

    $dismantleGet = Customer::onlyTrashed()->whereNotNull('deleted_at')->whereMonth('deleted_at', now()->month)
      ->whereYear('deleted_at', now()->year)->orderBy('deleted_at', 'desc')->get();
    $countAgen = User::where('roles_id', 6)->count();
    // Apply search filter
    if ($search) {
      $query->where(function ($q) use ($search) {
        $q->where('nama_customer', 'like', '%' . $search . '%')
          ->orWhere('alamat', 'like', '%' . $search . '%')
          ->orWhere('no_hp', 'like', '%' . $search . '%')
          ->orWhere('usersecret', 'like', '%' . $search . '%')
          ->orWhereHas('paket', function ($p) use ($search) {
            $p->where('nama_paket', 'like', '%' . $search . '%');
          })
          ->orWhereHas('odp', function ($p) use ($search) {
            $p->where('nama_odp', 'like', '%' . $search . '%');
          })
          ->orWhereHas('odp.odc', function ($p) use ($search) {
            $p->where('nama_odc', 'like', '%' . $search . '%');
          })
          ->orWhereHas('odp.odc.olt', function ($p) use ($search) {
            $p->where('nama_lokasi', 'like', '%' . $search . '%');
          })
          ->orWhereHas('agen', function ($p) use ($search) {
            $p->where('name', 'like', '%' . $search . '%');
          });
      });
    }

    $query->when($request->filled('paket_id'), function ($q) use ($request) {
      $q->where('paket_id', $request->paket_id);
    });

    // Apply Infrastructure Filters
    $query->when($request->filled('olt_id'), function ($q) use ($request) {
      $q->whereHas('odp.odc', function ($sq) use ($request) {
        $sq->where('lokasi_id', $request->olt_id);
      });
    });

    $query->when($request->filled('odc_id'), function ($q) use ($request) {
      $q->whereHas('odp', function ($sq) use ($request) {
        $sq->where('odc_id', $request->odc_id);
      });
    });

    $query->when($request->filled('odp_id'), function ($q) use ($request) {
      $q->where('lokasi_id', $request->odp_id);
    });

    // Apply sorting
    switch ($sort) {
      case 'name-asc':
        $query->orderBy('nama_customer', 'asc');
        break;
      case 'name-desc':
        $query->orderBy('nama_customer', 'desc');
        break;
      case 'status-active':
        $query->orderByRaw('CASE WHEN status_id = 3 THEN 0 ELSE 1 END');
        break;
      case 'status-inactive':
        $query->orderByRaw('CASE WHEN status_id = 9 THEN 0 ELSE 1 END');
        break;
      case 'maintenance':
        $query->where('status_id', 4);
        break;
      case 'package':
        $query->join('pakets', 'customers.paket_id', '=', 'pakets.id')
          ->orderBy('pakets.nama_paket', 'asc')
          ->select('customers.*');
        break;
      default:
        $query->orderBy('created_at', 'desc');
        break;
    }

    // Get paginated results
    $customers = $query->paginate($perPage)->appends($request->query());

    $customers->getCollection()->transform(function ($customer) {
      $invoiceIds = $customer->invoice->pluck('id');
      $lastPembayaran = Pembayaran::whereIn('invoice_id', $invoiceIds)
        ->latest('tanggal_bayar')
        ->first();

      $customer->last_pembayaran = $lastPembayaran?->tanggal_bayar
        ? \Carbon\Carbon::parse($lastPembayaran->tanggal_bayar)->locale('id')->isoFormat('dddd, D-MMMM-Y')
        : '-';

      return $customer;
    });

    // Get statistics data (independent of pagination)
    $totalCustomers = Customer::whereIn('status_id', [3, 4, 9])->count();
    $totalActive = Customer::where('status_id', 3)->count();
    $totalInactive = Customer::where('status_id', 9)->count();

    $metode = Metode::all();
    $pembayaran = Pembayaran::where('status_id', 6)->get();
    $hariIni = Customer::whereDate('tanggal_selesai', today())
      ->whereIn('status_id', [3, 4, 9])
      ->orderBy('updated_at', 'desc')
      ->count();
    // $hariIni = Customer::where('status_id', 3)->count();

    $menunggu = Customer::whereDate('created_at', today())
      ->whereIn('status_id', [1, 2, 5])
      ->count();
    // $menunggu = Customer::whereIn('status_id', [1, 2, 3])->count();

    $maintenance = TiketOpen::where('status_id', 6)
      ->whereHas('customer', function ($query) {
        $query->whereNull('deleted_at');
      })
      ->get();

    $antrian = Customer::whereIn('status_id', [1, 2, 5])
      ->whereDate('created_at', today())
      ->with('teknisi')
      ->get();

    $selesai = Customer::whereIn('status_id', [3, 4, 9])
      ->whereDate('tanggal_selesai', today())
      ->orderBy('tanggal_selesai', 'desc')
      ->with('teknisi')
      ->get();


    $startDate = now()->startOfMonth();
    $endDate = now()->endOfMonth();

    $instalasiBulanan = Customer::whereIn('status_id', [3, 4, 9])
      ->whereBetween('tanggal_selesai', [$startDate, $endDate])
      ->with('teknisi')
      ->orderBy('tanggal_selesai', 'desc')
      ->get();

    $bulananInstallasiQuery = Customer::whereIn('status_id', [3, 4, 9])
      ->whereMonth('tanggal_selesai', now()->month)
      ->whereYear('tanggal_selesai', now()->year);

    if ($agen_id) {
      $bulananInstallasiQuery->where('agen_id', $agen_id);
    }
    $bulananInstallasi = $bulananInstallasiQuery->count();

    $nonAktifQuery = Customer::where('status_id', 9)->whereNot('paket_id', 11)->whereNull('deleted_at')->orderBy('updated_at', 'desc');
    $countPelangganAktifQuery = Customer::whereIn('status_id', [3, 4])->whereNot('paket_id', 11)->whereNull('deleted_at');
    $allDataQuery = Customer::whereIn('status_id', [3, 4, 9])->whereNot('paket_id', 11)->whereNull('deleted_at');

    if ($agen_id) {
      $nonAktifQuery->where('agen_id', $agen_id);
      $countPelangganAktifQuery->where('agen_id', $agen_id);
      $allDataQuery->where('agen_id', $agen_id);
    }

    $nonAktif = $nonAktifQuery->get();
    $countPelangganAktif = $countPelangganAktifQuery->count();
    $allData = $allDataQuery->count();
    $dateBlokir = Invoice::with('customer')->first();
    // Handle AJAX requests
    if ($request->ajax()) {
      return response()->json([
        'success' => true,
        'data' => $customers->items(),
        'pagination' => [
          'current_page' => $customers->currentPage(),
          'last_page' => $customers->lastPage(),
          'per_page' => $customers->perPage(),
          'total' => $customers->total(),
          'from' => $customers->firstItem(),
          'to' => $customers->lastItem(),
          'links' => $customers->links()->render()
        ]
      ]);
    }

    // Format data for WebSocket (only for non-AJAX requests)
    $customerData = $customers->map(function ($customer) {
      $latestInvoice = $customer->invoice->sortByDesc('created_at')->first();

      return [
        'id' => $customer->id,
        'nama_customer' => $customer->nama_customer ?? 'Unknown',
        'alamat' => $customer->alamat ?? '',
        'no_hp' => $customer->no_hp ?? '',
        'status_id' => $customer->status_id,
        'status' => [
          'id' => $customer->status->id ?? null,
          'nama_status' => $customer->status->nama_status ?? 'Unknown',
        ],
        'paket' => [
          'id' => $customer->paket->id ?? null,
          'nama_paket' => $customer->paket->nama_paket ?? 'Unknown',
        ],
        'getServer' => [
          'lokasi_server' => $customer->getServer->lokasi_server ?? 'Unknown'
        ],
        'invoice' => $customer->invoice->map(function ($invoice) {
          return [
            'id' => $invoice->id,
            'status' => [
              'id' => $invoice->status->id ?? null,
              'nama_status' => $invoice->status->nama_status ?? 'Unknown'
            ],
            'tagihan' => $invoice->tagihan,
            'jatuh_tempo' => $invoice->jatuh_tempo
          ];
        })->values()->toArray(),
        'updated_at' => $customer->updated_at ? $customer->updated_at->format('Y-m-d H:i:s') : null,
      ];
    });

    // Check for data changes (only for non-AJAX requests)
    $currentUpdate = md5($customerData->toJson());
    $lastUpdate = cache('last_customer_update');

    if (!$lastUpdate || $lastUpdate !== $currentUpdate) {
      $message = 'Data pelanggan berhasil diperbarui';
      event(new UpdateBaru(
        $customerData->toArray(),
        'success',
        $message
      ));
      cache(['last_customer_update' => $currentUpdate], now()->addMinutes(5));
    }
    $sumData = Invoice::whereIn('status_id', [7, 8])
      ->whereMonth('jatuh_tempo', now()->month)
      ->whereYear('jatuh_tempo', now()->year)
      ->whereHas('customer', function ($query) {
        $query->whereNull('deleted_at'); // Include soft deleted customers
      })
      ->selectRaw('
        SUM(tagihan) as total_tagihan,
        SUM(tambahan) as total_tambahan,
        SUM(tunggakan) as total_tunggakan,
        SUM(saldo) as total_saldo
    ')
      ->first();

    // $totalPendapatan = Invoice::whereIn('status_id', [7, 8])
    //     ->whereHas('customer', function ($q) {
    //       $q->whereNull('deleted_at')->whereIn('status_id', [3,4,9]);
    //     })
    //     ->where('paket_id', '!=', 11)
    //     ->whereMonth('jatuh_tempo', Carbon::now()->month)
    //     ->join('paket', 'invoice.paket_id', '=', 'paket.id')
    //     ->sum('paket.harga');

    // Hitung total pendapatan berdasarkan harga paket (bukan tagihan aktual)
    $totalPendapatanQuery = Customer::join('paket', 'customer.paket_id', '=', 'paket.id')
      ->whereIn('customer.status_id', [3, 4, 9])
      ->where('customer.paket_id', '!=', 11)
      ->whereNull('customer.deleted_at');

    if ($agen_id) {
      $totalPendapatanQuery->where('customer.agen_id', $agen_id);
    }
    $totalPendapatan = $totalPendapatanQuery->sum('paket.harga');


    // Hitung customer yang sudah bayar untuk invoice bulan ini
    $sudahBayarQuery = Invoice::where('status_id', 8)
      ->whereMonth('jatuh_tempo', Carbon::now()->month)
      ->whereYear('jatuh_tempo', Carbon::now()->year)
      ->whereHas('customer', function ($q) use ($agen_id) {
        $q->whereNull('deleted_at')
          ->whereIn('status_id', [3, 4, 9]);
        if ($agen_id) {
          $q->where('agen_id', $agen_id);
        }
      });
    $sudahBayar = $sudahBayarQuery->distinct('customer_id')->count('customer_id');

    // Hitung customer yang belum bayar untuk invoice bulan ini
    $belumBayarQuery = Invoice::where('status_id', 7)
      ->whereMonth('jatuh_tempo', Carbon::now()->month)
      ->whereYear('jatuh_tempo', Carbon::now()->year)
      ->whereHas('customer', function ($q) use ($agen_id) {
        $q->whereNull('deleted_at')
          ->whereIn('status_id', [3, 4, 9]);
        if ($agen_id) {
          $q->where('agen_id', $agen_id);
        }
      });
    $belumBayar = $belumBayarQuery->distinct('customer_id')->count('customer_id');

    $fasumQuery = Customer::where('paket_id', 11)->whereIn('status_id', [3,4,9])->whereNull('deleted_at');
    if ($agen_id) {
      $fasumQuery->where('agen_id', $agen_id);
    }
    $fasum = $fasumQuery->count();

    return view('data.data-pelanggan', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $customers,
      'metode' => $metode,
      'pembayaran' => $pembayaran,
      'hariIni' => $hariIni,
      'menunggu' => $menunggu,
      'maintenance' => $maintenance,
      'customerData' => $customerData->toArray(),
      'antrian' => $antrian,
      'selesai' => $selesai,
      'bulananInstallasi' => $bulananInstallasi,
      'installasiBulanan' => $instalasiBulanan,
      'nonAktif' => $nonAktif,
      'importData' => $import,
      'countAgen' => $countAgen,
      'totalPendapatan' => $totalPendapatan,
      'sudahBayar' => $sudahBayar,
      'belumBayar' => $belumBayar,
      'pelangganAktif' => $countPelangganAktif,
      'dismantle' => $dismantle,
      'dismantleGet' => $dismantleGet,
      'allData' => $allData,
      'dateBlokir' => $dateBlokir,
      'fasum' => $fasum,
      'agents' => User::where('roles_id', 6)->get(),
      'agen_id' => $agen_id,
      'olts' => Lokasi::orderBy('nama_lokasi')->get(['id', 'nama_lokasi']),
      'olt_id' => $request->get('olt_id'),
    ]);
  }

  public function detailAntrianPelanggan($id)
  {
    $customer = Customer::with('router')->findOrFail($id);
    // dd($customer);
    return view('/teknisi/detail-antrian-pelanggan', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'data' => $customer,
    ]);
  }

  public function filterPendapatan(Request $request)
  {
    try {
      // Get filter parameters
      $search = $request->get('search');
      $bulan = $request->get('bulan');

      // Build query for invoices with relationships
      $query = Invoice::with(['customer', 'paket', 'status'])
        ->orderBy('created_at', 'desc')
        ->whereIn('status_id', [1, 7]);


      // Apply search filter
      if ($search) {
        $query->whereHas('customer', function ($q) use ($search) {
          $q->where('nama_customer', 'like', '%' . $search . '%')
            ->orWhere('no_hp', 'like', '%' . $search . '%')
            ->orWhere('alamat', 'like', '%' . $search . '%')
            ->orWhere('usersecret', 'like', '%' . $search . '%');
        })->orWhereHas('paket', function ($q) use ($search) {
          $q->where('nama_paket', 'like', '%' . $search . '%');
        });
      }

      $perki = Invoice::whereIn('status_id', [7, 8]);

      // Apply month filter
      if ($bulan && $bulan !== '' && $bulan !== null) {
        $query->whereMonth('jatuh_tempo', $bulan);
      }

      // Clone query sebelum pagination
      $allFilteredQuery = clone $query;
      $invoices = $query->paginate(10);

      if ($bulan) {
        $perki->whereMonth('jatuh_tempo', $bulan);
      }

      // Ambil semua data untuk kalkulasi
      $allInvoices = $perki->with('paket')->get();

      // Hitung estimasi
      $perkiraanPendapatan = $allInvoices->sum(fn($inv) => $inv->tagihan ?? 0);
      $tambahan = $allInvoices->sum(fn($inv) => $inv->tambahan ?? 0);
      $tunggakan = $allInvoices->sum(fn($inv) => $inv->tunggakan ?? 0);
      $saldo = $allInvoices->sum(fn($inv) => $inv->saldo ?? 0);

      $estimasi = $perkiraanPendapatan + $tambahan + $tunggakan - $saldo;

      // === Statistik ===
      if ($bulan && $bulan !== '' && $bulan !== null) {
        $allFilteredInvoices = $allFilteredQuery->get();

        $totalRevenue = 0;
        $pendingRevenue = 0;
        $totalInvoices = 0;

        foreach ($allFilteredInvoices as $invoice) {
          if ($invoice->status_id == 7) {
            $totalInvoices++;
          }

          if ($invoice->status_id == 8) { // Sudah Bayar
            $totalRevenue += ($invoice->tagihan + $invoice->tambahan + $invoice->tunggakan);
          } elseif ($invoice->status_id == 7) { // Belum Bayar
            $pendingRevenue += ($invoice->tagihan + $invoice->tambahan + $invoice->tunggakan);
          }
        }
      } else {
        $totalRevenue = Pembayaran::sum('jumlah_bayar');

        $pendingRevenue = Invoice::where('status_id', 7)
          ->sum('tagihan') + Invoice::where('status_id', 7)
            ->sum('tambahan') + Invoice::where('status_id', 7)
            ->sum('tunggakan') - Invoice::where('status_id', 7)->sum('saldo');

        $totalInvoices = Invoice::where('status_id', 7)->count();
      }

      // Monthly revenue dari Pembayaran
      if ($bulan && $bulan !== '' && $bulan !== null) {
        $monthlyRevenue = Pembayaran::whereMonth('tanggal_bayar', $bulan)
          ->whereYear('tanggal_bayar', \Carbon\Carbon::now()->year)
          ->sum('jumlah_bayar');
      } else {
        $monthlyRevenue = Pembayaran::sum('jumlah_bayar');
      }

      // Return JSON response
      return response()->json([
        'success' => true,
        'data' => [
          'invoices' => $invoices->items(),
          'pagination' => [
            'current_page' => $invoices->currentPage(),
            'last_page' => $invoices->lastPage(),
            'per_page' => $invoices->perPage(),
            'total' => $invoices->total(),
            'from' => $invoices->firstItem(),
            'to' => $invoices->lastItem(),
          ],
          'statistics' => [
            'totalRevenue' => $totalRevenue,
            'monthlyRevenue' => $monthlyRevenue,
            'pendingRevenue' => $pendingRevenue,
            'totalInvoices' => $totalInvoices,
            'perkiraan' => $estimasi,
          ]
        ]
      ]);

    } catch (\Exception $e) {
      return response()->json([
        'success' => false,
        'message' => 'Terjadi kesalahan saat memuat data: ' . $e->getMessage()
      ], 500);
    }
  }


  public function editPelanggan($id)
  {
    $pelanggan = Customer::with('paket', 'odp.odc.olt')->findOrFail($id);
    $paket = Paket::whereNot('nama_paket', 'ISOLIREBILLING')->get();
    $bts = BTS::all();
    $router = Router::all();
    $olt = Lokasi::all();
    $odc = ODC::all();
    $odp = ODP::all();
    $koneksi = Koneksi::all();
    $media = MediaKoneksi::all();
    // Hanya perangkat kategori Modem yang ditampilkan (nama_logistik mengandung 'modem')
    $perangkat = Perangkat::with('kategori')
      ->whereHas('kategori', function ($q) {
        $q->whereRaw('LOWER(nama_logistik) LIKE ?', ['%modem%']);
      })
      ->get();

    // Serial number (ModemDetail) tersedia dari logistik untuk setiap tipe modem,
    // termasuk unit yang sedang dipakai pelanggan ini agar nilainya tetap muncul.
    $logistikSerial = ModemDetail::with('perangkat.kategori')
      ->whereHas('perangkat.kategori', function ($q) {
        $q->whereRaw('LOWER(nama_logistik) LIKE ?', ['%modem%']);
      })
      ->whereIn('status_id', [
        \App\Helpers\LogistikStatus::TERSEIDA,       // Tersedia
        \App\Helpers\LogistikStatus::TERPAKAI,       // Terpakai
        \App\Helpers\LogistikStatus::MAINTENANCE,    // Maintenance
      ])
      ->where(function ($q) use ($pelanggan) {
        $q->whereNull('customer_id')
          ->orWhere('customer_id', $pelanggan->id);
      })
      ->orderBy('serial_number')
      ->get()
      ->map(fn($m) => [
        'id'            => $m->id,
        'logistik_id'   => $m->logistik_id,
        'serial_number' => $m->serial_number ?: ('ID-' . $m->id . ' (Tanpa SN)'),
        'mac_address'   => $m->mac_address,
        'status_id'     => $m->status_id,
      ]);

    $agen = User::where('roles_id', 6)->get();

    return view('/pelanggan/edit', [
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
      'pelanggan' => $pelanggan,
      'paket' => $paket,
      'router' => $router,
      'bts' => $bts,
      'olt' => $olt,
      'odc' => $odc,
      'odp' => $odp,
      'koneksi' => $koneksi,
      'media' => $media,
      'perangkat' => $perangkat,
      'agen' => $agen,
      'logistikSerial' => $logistikSerial,
    ]);
  }

  // public function updatePelanggan(Request $request, $id)
  // {
  //   $invoice = Invoice::where('customer_id', $id)->latest()->first();

  //   DB::beginTransaction();
  //   try {
  //     $pelanggan = Customer::findOrFail($id);

  //     // Handle File Upload for Identitas
  //     $identitasPath = $pelanggan->identitas; // Default keep existing
  //     if ($request->hasFile('identitas_file')) {
  //       $file = $request->file('identitas_file');
  //       $fileName = uniqid() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
  //       $savePath = public_path('uploads/identitas/' . $fileName);

  //       // Ensure directory exists
  //       if (!file_exists(public_path('uploads/identitas'))) {
  //         mkdir(public_path('uploads/identitas'), 0755, true);
  //       }

  //       // Use Intervention Image to resize and save
  //       $manager = new ImageManager(Driver::class);
  //       $image = $manager->read($file->getRealPath());
  //       $image->scale(width: 1024); // Resize to max width 1024
  //       $image->toJpeg(75)->save($savePath);

  //       $identitasPath = 'uploads/identitas/' . $fileName;

  //       // Optional: Delete old file if exists
  //       if ($pelanggan->identitas && file_exists(public_path($pelanggan->identitas))) {
  //         @unlink(public_path($pelanggan->identitas));
  //       }
  //     }

  //     // Data request langsung diassign ke pelanggan
  //     $data = [
  //       'nama_customer' => $request->nama,
  //       'no_hp' => $request->no_hp,
  //       'alamat' => $request->alamat,
  //       'gps' => $request->gps,
  //       'no_identitas' => $request->no_identitas,
  //       'router_id' => $request->router,
  //       'paket_id' => $request->paket,
  //       'lokasi_id' => $request->odp,
  //       'access_point' => $request->access_point,
  //       'koneksi_id' => $request->koneksi,
  //       'media_id' => $request->media,
  //       'perangkat_id' => $request->perangkat,
  //       'local_address' => $request->local_address,
  //       'remote_address' => $request->remote_address,
  //       'remote' => $request->remote,
  //       'seri_perangkat' => $request->seri,
  //       'mac_address' => $request->mac,
  //       'usersecret' => $request->usersecret,
  //       'pass_secret' => $request->pass_secret,
  //       'agen_id' => $request->agen_id,
  //       'identitas' => $identitasPath, // Include foto path
  //     ];

  //     // Update langsung tanpa filter
  //     $pelanggan->update($data);
  //     $pelanggan->refresh();

  //     // Tentukan router & paket (selalu ambil dari request)
  //     $router = Router::findOrFail($request->router);
  //     $paket = Paket::findOrFail($request->paket);
  //     $tanggalSelesai = Carbon::parse($pelanggan->tanggal_selesai);
  //     $hargaPaket = $paket->harga;
  //     $tanggalMulaiLangganan = $tanggalSelesai;
  //     $tagihanProrate = ($tanggalMulaiLangganan->day == 1)
  //       ? $hargaPaket
  //       : $this->calculateProrate($hargaPaket, $tanggalMulaiLangganan);


  //     if ($invoice && $paket->id != $invoice->paket_id) {
  //       $invoice->update([
  //         'paket_id' => $paket->id,
  //         'tagihan' => $tagihanProrate
  //       ]);
  //     }


  //     // Update profile di MikroTik
  //     $konek = strtolower($pelanggan->koneksi->nama_koneksi);

  //     $client = MikrotikServices::connect($router);
  //     $existingSecret = MikrotikServices::checkPPPSecret($client, $pelanggan->usersecret);
  //     if ($existingSecret) {
  //       MikrotikServices::UpgradeDowngrade($client, $pelanggan->usersecret, $pelanggan->paket->paket_name, $pelanggan->local_address, $pelanggan->remote_address);
  //       MikrotikServices::removeActiveConnections($client, $pelanggan->usersecret);
  //     } else {
  //       MikrotikServices::addPPPSecret($client, [
  //         'name' => $pelanggan->usersecret,
  //         'password' => $pelanggan->pass_secret,
  //         'profile' => $pelanggan->paket->paket_name,
  //         'service' => $konek,
  //         'remoteAddress' => $pelanggan->remote_address,
  //         'localAddress' => $pelanggan->local_address,
  //       ]);
  //     }


  //     Log::info('Success update profile Pelanggan di Mikrotik: ' . $pelanggan->nama_customer . '-' . $pelanggan->usersecret . '-' . $paket->paket_name);

  //     // Update Data Modem
  //     ModemDetail::updateOrCreate(
  //       ['customer_id' => $pelanggan->id], // kondisi cek
  //       [
  //         'logistik_id' => $request->perangkat,
  //         'serial_number' => $pelanggan->seri_perangkat,
  //         'mac_address' => $pelanggan->mac_address,
  //         'status_id' => 13
  //       ]
  //     );
  //     activity('Edit Pelanggan')
  //       ->causedBy(auth()->user())
  //       ->log(auth()->user()->name . ' Melakukan Edit Data Pelanggan ' . $pelanggan->nama_customer);
  //     DB::commit();

  //     return redirect('/data/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');
  //   } catch (\Exception $e) {
  //     DB::rollBack();
  //     Log::error('Gagal update pelanggan: ' . $e->getMessage());
  //     return back()->with('error', 'Terjadi kesalahan saat memperbarui data.');
  //   }
  // }

  public function updatePelanggan(Request $request, $id)
  {
    $invoice = Invoice::where('customer_id', $id)->latest()->first();

    DB::beginTransaction();
    try {
      $pelanggan = Customer::findOrFail($id);

      // Sanitize phone number (digits only, replace leading 0 with 62)
      $noHp = preg_replace('/[^0-9]/', '', $request->no_hp);
      $noHp = preg_replace('/^0/', '62', $noHp);

      // Handle File Upload for Identitas
      $identitasPath = $pelanggan->identitas;
      if ($request->hasFile('identitas_file')) {
        $file = $request->file('identitas_file');
        $fileName = uniqid() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        $savePath = public_path('uploads/identitas/' . $fileName);

        if (!file_exists(public_path('uploads/identitas'))) {
          mkdir(public_path('uploads/identitas'), 0755, true);
        }

        $manager = new ImageManager(Driver::class);
        $image = $manager->read($file->getRealPath());
        $image->scale(width: 1024);
        $image->toJpeg(75)->save($savePath);

        $identitasPath = 'uploads/identitas/' . $fileName;

        if ($pelanggan->identitas && file_exists(public_path($pelanggan->identitas))) {
          @unlink(public_path($pelanggan->identitas));
        }
      }

      // Handle File Upload for Foto Rumah
      $fotoRumahPath = $pelanggan->foto_rumah;
      if ($request->hasFile('foto_rumah')) {
        $file = $request->file('foto_rumah');
        $fileName = uniqid() . '_' . str_replace(' ', '_', $file->getClientOriginalName());
        $savePath = public_path('uploads/foto_rumah/' . $fileName);

        if (!file_exists(public_path('uploads/foto_rumah'))) {
          mkdir(public_path('uploads/foto_rumah'), 0755, true);
        }

        $manager = new ImageManager(Driver::class);
        $image = $manager->read($file->getRealPath());
        $image->scale(width: 1024);
        $image->toJpeg(75)->save($savePath);

        $fotoRumahPath = 'uploads/foto_rumah/' . $fileName;

        if ($pelanggan->foto_rumah && file_exists(public_path($pelanggan->foto_rumah))) {
          @unlink(public_path($pelanggan->foto_rumah));
        }
      }

      // 🔥 AMBIL NILAI DARI REQUEST UNTUK MIKROTIK
      $localAddress = $request->has('local_address') ? $request->local_address : $pelanggan->local_address;
      $remoteAddress = $request->has('remote_address') ? $request->remote_address : $pelanggan->remote_address;
      $usersecret = $request->filled('usersecret') ? $request->usersecret : $pelanggan->usersecret;
      $passSecret = $request->filled('pass_secret') ? $request->pass_secret : $pelanggan->pass_secret;
      $paketId = $request->filled('paket') ? $request->paket : $pelanggan->paket_id;
      $routerId = $request->filled('router') ? $request->router : $pelanggan->router_id;

      // 🔥 UPDATE MIKROTIK DULU (dengan nilai dari request)
      $router = Router::findOrFail($routerId);
      $paket = Paket::findOrFail($paketId);
      $konek = strtolower($pelanggan->koneksi->nama_koneksi ?? 'pppoe');

      // Cek apakah pelanggan sedang dalam status isolir (status_id == 9)
      $isIsolir = ($pelanggan->status_id == 9);
      // Jika pelanggan sedang isolir, Mikrotik harus tetap menggunakan profile isolir
      $targetProfile = $isIsolir ? 'ISOLIREBILLING' : $paket->paket_name;

      $client = MikrotikServices::connect($router);
      $existingSecret = MikrotikServices::checkPPPSecret($client, $usersecret);

      if ($existingSecret) {
        // Update profile di Mikrotik dengan target profile yang sesuai
        $updateResult = MikrotikServices::UpgradeDowngrade(
          $client,
          $usersecret,
          $targetProfile,
          $localAddress,  // ✅ Pakai nilai dari request
          $remoteAddress   // ✅ Pakai nilai dari request
        );

        if (!$updateResult) {
          Log::warning("Gagal update Mikrotik, tetapi lanjut update database", [
            'usersecret' => $usersecret,
            'targetProfile' => $targetProfile,
            'isIsolir' => $isIsolir
          ]);
        }

        MikrotikServices::removeActiveConnections($client, $usersecret);
      } else {
        // Add new secret di Mikrotik
        $newDial = MikrotikServices::addPPPSecret($client, [
          'name' => $usersecret,
          'password' => $passSecret,
          'profile' => $targetProfile,
          'service' => $konek,
          'remoteAddress' => $remoteAddress,
          'localAddress' => $localAddress,
        ]);
        // Wajib Evaluasi
        if (!$newDial) {
          throw new \Exception("Gagal membuat Dial Secret baru di Mikrotik. Cek Format Alamat IP atau Profil!");
        }
      }

      Log::info('Success update profile Pelanggan di Mikrotik: ' . $usersecret . '-' . $targetProfile . ($isIsolir ? ' (Status: Isolir)' : ''));

      // 📡 Sinkronisasi Data Modem & Serial Number
      // Melepas unit lama dan memasang unit baru pada ModemDetail. Stok logistik
      // (stok tersedia) dihitung dari status unit, jadi perubahan status di sini
      // otomatis memperbarui stok tanpa mengurangi jumlah_stok (total fisik).
      [$perangkatId, $seriPerangkat, $macAddress] = $this->syncModemPelanggan($pelanggan, $request);

      // 🔥 BARU UPDATE DATABASE (setelah Mikrotik sukses)
      $data = [
        'nama_customer' => $request->nama,
        'no_hp' => $noHp,
        'alamat' => $request->alamat,
        'gps' => $request->gps,
        'no_identitas' => $request->no_identitas,
        'router_id' => $routerId,
        'paket_id' => $paketId,
        'lokasi_id' => $request->has('odp') ? $request->odp : $pelanggan->lokasi_id,
        'access_point' => $request->has('access_point') ? $request->access_point : $pelanggan->access_point,
        'koneksi_id' => $request->has('koneksi') ? $request->koneksi : $pelanggan->koneksi_id,
        'media_id' => $request->has('media') ? $request->media : $pelanggan->media_id,
        'perangkat_id' => $perangkatId,
        'local_address' => $localAddress,  // ✅ Nilai dari request
        'remote_address' => $remoteAddress, // ✅ Nilai dari request
        'remote' => $request->has('remote') ? $request->remote : $pelanggan->remote,
        'seri_perangkat' => $seriPerangkat,
        'mac_address' => $macAddress,
        'usersecret' => $usersecret,
        'pass_secret' => $passSecret,
        'agen_id' => $request->agen_id,
        'identitas' => $identitasPath,
        'foto_rumah' => $fotoRumahPath,
      ];

      $pelanggan->update($data);
      $pelanggan->refresh();

      // Update invoice sesuai penyesuaian prorata
      if ($invoice) {
        $tanggalSelesai = Carbon::parse($pelanggan->tanggal_selesai);
        $hargaPaket = $paket->harga;
        $tanggalMulaiLangganan = $tanggalSelesai;

        $jenisPelanggan = $request->jenis_pelanggan ?? 'baru';

        if ($jenisPelanggan === 'lama') {
          $tagihanProrate = $hargaPaket; // Pelanggan lama, tidak di prorata
        } else {
          $tagihanProrate = ($tanggalMulaiLangganan->day == 1)
            ? $hargaPaket
            : $this->calculateProrate($hargaPaket, $tanggalMulaiLangganan);
        }

        $invoice->update([
          'paket_id' => $paket->id,
          'tagihan' => $tagihanProrate
        ]);
      }

      activity('Edit Pelanggan')
        ->causedBy(auth()->user())
        ->log(auth()->user()->name . ' Melakukan Edit Data Pelanggan ' . $pelanggan->nama_customer);

      DB::commit();

      return redirect('/data/pelanggan')->with('success', 'Data pelanggan berhasil diperbarui.');

    } catch (\Exception $e) {
      DB::rollBack();
      Log::error('Gagal update pelanggan: ' . $e->getMessage(), [
        'trace' => $e->getTraceAsString()
      ]);
      return back()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage());
    }
  }



  public function Import(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    $data = $request->file('file');

    $import = Excel::import(new CustomerImport, $data);
    Log::info('Berhasil Import Data Customer', ['import' => $import]);
    return back()->with('success', 'Data Customer berhasil diimport!');
  }

  public function ImportKhusus(Request $request)
  {
    $request->validate([
      'file' => 'required|mimes:xlsx,xls,csv'
    ]);

    $data = $request->file('file');

    $import = Excel::import(new CustomerKhusus, $data);
    Log::info('Berhasil Import Data Customer Khusus', ['import' => $import]);
    return back()->with('success', 'Data Customer Khusus berhasil diimport!');
  }

  public function hapusImport()
  {
    try {
      $invoice = Invoice::where('cek', 'Imported')->delete();
      $deletedRows = Customer::where('cek', 'Imported')->delete();
      $modem = ModemDetail::where('cek', 'Imported')->delete();

      Log::info('Berhasil menghapus data import sementara.', ['deleted_rows' => $deletedRows, 'deleted_invoice' => $invoice, 'deleted_modem' => $modem]);

      // ! Catat Log Critical
      activity('Hapus data Import')
        ->causedBy(auth()->user())
        ->log(auth()->user()->name . ' Menghapus data import');

      return redirect('/setting')->with('success', 'Data import sementara berhasil dihapus.');
    } catch (\Exception $e) {
      Log::error('Gagal menghapus data import sementara: ' . $e->getMessage());
      return redirect('/data/pelanggan')->with('error', 'Terjadi kesalahan saat menghapus data import sementara.');
    }
  }

  public function cekImport()
  {
    $customer = Customer::where('nama_customer', 'Anis Aminasari')->first();
    $merchant = 'INV-' . $customer->id . '-' . time();
    $jatuhTempo = Carbon::create(now()->year, 12, 31);
    ;
    // Buat invoice baru
    $invoice = Invoice::create([
      'customer_id' => $customer->id,
      'status_id' => 7,
      'paket_id' => $customer->paket_id,
      'tagihan' => $customer->paket->harga,
      'merchant_ref' => $merchant,
      'jatuh_tempo' => $jatuhTempo,
    ]);
    dd('Customer: ' . $customer . 'Invoice: ' . $invoice);
  }

  /**
   * Sinkronkan unit modem pelanggan.
   *
   * Aturan:
   * - Unit yang dipilih lewat modem_detail_id (atau SN yang cocok) diikat ke pelanggan.
   * - Unit aktif lama dilepas ke status Tersedia, bukan ditimpa SN-nya.
   * - Kalau modem tidak berubah, status/stok tidak diubah.
   * - SN baru yang belum terdaftar dibuatkan baris baru; baris lama tidak ditimpa.
   *
   * @return array{0: int|null, 1: string|null, 2: string|null}
   */
  private function syncModemPelanggan(Customer $pelanggan, Request $request): array
  {
    $perangkatId = $request->filled('perangkat') ? (int) $request->perangkat : $pelanggan->perangkat_id;
    $seriPerangkat = $pelanggan->seri_perangkat;
    $macAddress = $request->filled('mac') ? $request->mac : $pelanggan->mac_address;

    $modemDetailId = trim((string) $request->input('modem_detail_id', ''));
    $inputSeri = trim((string) $request->input('seri', ''));
    $currentSerial = trim((string) $pelanggan->seri_perangkat);
    $explicitSelection = $modemDetailId !== '';

    // Hanya unit kategori modem yang boleh dilepas/dipasang dari form ini.
    $modemCategory = fn ($q) => $q->whereRaw('LOWER(nama_logistik) LIKE ?', ['%modem%']);

    $target = null;
    if ($explicitSelection) {
      $target = ModemDetail::with('perangkat.kategori')
        ->lockForUpdate()
        ->find($modemDetailId);

      if (!$target) {
        throw new \Exception('Serial number yang dipilih tidak ditemukan di logistik.');
      }
    } elseif ($inputSeri !== '') {
      $target = ModemDetail::with('perangkat.kategori')
        ->where('serial_number', $inputSeri)
        ->when($perangkatId, fn ($q) => $q->where('logistik_id', $perangkatId))
        ->lockForUpdate()
        ->first();

      if (!$target) {
        $target = ModemDetail::with('perangkat.kategori')
          ->where('serial_number', $inputSeri)
          ->lockForUpdate()
          ->first();
      }
    }

    $current = ModemDetail::where('customer_id', $pelanggan->id)
      ->where('status_id', LogistikStatus::TERPAKAI)
      ->whereHas('perangkat.kategori', $modemCategory)
      ->lockForUpdate()
      ->first();

    // Tidak ada unit yang dipilih dan tidak ada SN baru: pertahankan unit lama.
    if (!$target && $inputSeri === '') {
      if ($current) {
        $current->update([
          'logistik_id' => $perangkatId ?: $current->logistik_id,
          'mac_address' => $macAddress ?: $current->mac_address,
        ]);

        $perangkatId = $current->logistik_id ?: $perangkatId;
        $seriPerangkat = $current->serial_number ?: $seriPerangkat;
        $macAddress = $current->mac_address ?: $macAddress;
      }

      return [$perangkatId, $seriPerangkat, $macAddress];
    }

    // Unit yang dipilih sama dengan unit aktif: edit data tidak boleh mengubah stok.
    if ($current && $target && (int) $current->id === (int) $target->id) {
      $current->update([
        'logistik_id' => $perangkatId ?: $current->logistik_id,
        'mac_address' => $macAddress ?: $current->mac_address,
        'tanggal_terpakai' => $current->tanggal_terpakai ?: now(),
      ]);

      return [
        $current->logistik_id ?: $perangkatId,
        $current->serial_number ?: $seriPerangkat,
        $current->mac_address ?: $macAddress,
      ];
    }

    if ($target) {
      $targetCustomerId = $target->customer_id ? (int) $target->customer_id : null;

      if ($targetCustomerId && $targetCustomerId !== (int) $pelanggan->id) {
        throw new \Exception('Serial number ' . ($target->serial_number ?: $target->id) . ' sedang dipakai pelanggan lain.');
      }

      $kategori = strtolower($target->perangkat?->kategori?->nama_logistik ?? '');
      if (!str_contains($kategori, 'modem')) {
        throw new \Exception('Unit yang dipilih bukan perangkat modem.');
      }

      $isCurrentCustomerUnit = $targetCustomerId === (int) $pelanggan->id
        && $inputSeri !== ''
        && $inputSeri === $currentSerial;

      // Jangan ubah status unit maintenance/rusak hanya karena edit data.
      if ($isCurrentCustomerUnit && !$explicitSelection
        && in_array((int) $target->status_id, [LogistikStatus::MAINTENANCE, LogistikStatus::RUSAK], true)) {
        return [
          $target->logistik_id ?: $perangkatId,
          $target->serial_number ?: $seriPerangkat,
          $target->mac_address ?: $macAddress,
        ];
      }

      if ((int) $target->status_id === LogistikStatus::RUSAK) {
        throw new \Exception('Serial number ' . ($target->serial_number ?: $target->id) . ' berstatus rusak dan tidak dapat dipasang.');
      }

      Log::info('Sinkronisasi modem pelanggan', [
        'customer_id' => $pelanggan->id,
        'old_modem_id' => $current?->id,
        'old_serial_number' => $current?->serial_number,
        'new_modem_id' => $target->id,
        'new_serial_number' => $target->serial_number,
      ]);

      // Lepas unit aktif lama customer ini.
      ModemDetail::where('customer_id', $pelanggan->id)
        ->where('status_id', LogistikStatus::TERPAKAI)
        ->where('id', '!=', $target->id)
        ->whereHas('perangkat.kategori', $modemCategory)
        ->update([
          'customer_id' => null,
          'status_id' => LogistikStatus::TERSEIDA,
        ]);

      // Pasang unit terpilih.
      $target->update([
        'customer_id' => $pelanggan->id,
        'status_id' => LogistikStatus::TERPAKAI,
        'tanggal_terpakai' => $target->tanggal_terpakai ?: now(),
      ]);

      return [
        $target->logistik_id ?: $perangkatId,
        $target->serial_number ?: $seriPerangkat,
        $target->mac_address ?: $macAddress,
      ];
    }

    // SN baru belum terdaftar di ModemDetail. Jangan menimpa baris lama:
    // lepas unit aktif lama, lalu buat baris baru untuk SN tersebut.
    if (!$perangkatId) {
      throw new \Exception('Perangkat modem belum dipilih.');
    }

    $perangkat = Perangkat::with('kategori')->find($perangkatId);
    $kategori = strtolower($perangkat?->kategori?->nama_logistik ?? '');
    if (!$perangkat || !str_contains($kategori, 'modem')) {
      throw new \Exception('Perangkat modem yang dipilih tidak valid.');
    }

    ModemDetail::where('customer_id', $pelanggan->id)
      ->where('status_id', LogistikStatus::TERPAKAI)
      ->whereHas('perangkat.kategori', $modemCategory)
      ->update([
        'customer_id' => null,
        'status_id' => LogistikStatus::TERSEIDA,
      ]);

    $newModem = ModemDetail::create([
      'logistik_id' => $perangkatId,
      'serial_number' => $inputSeri,
      'mac_address' => $macAddress,
      'status_id' => LogistikStatus::TERPAKAI,
      'customer_id' => $pelanggan->id,
      'tanggal_terpakai' => now(),
    ]);

    Log::warning('ModemDetail baru dibuat saat edit pelanggan karena SN belum terdaftar', [
      'customer_id' => $pelanggan->id,
      'modem_detail_id' => $newModem->id,
      'serial_number' => $inputSeri,
      'logistik_id' => $perangkatId,
    ]);

    return [$perangkatId, $inputSeri, $macAddress];
  }

  private function calculateProrate($hargaPaket, $tanggalInstalasi)
  {
    try {
      // Validasi input
      if ($hargaPaket <= 0) {
        throw new \Exception('Harga paket tidak valid: ' . $hargaPaket);
      }

      $jumlahHariDalamBulan = $tanggalInstalasi->daysInMonth;
      $akhirBulan = $tanggalInstalasi->copy()->endOfMonth();
      $jumlahHariTersisa = $tanggalInstalasi->diffInDays($akhirBulan) + 1;

      $tagihanProrata = ($hargaPaket / $jumlahHariDalamBulan) * $jumlahHariTersisa;
      $hasil = round($tagihanProrata);

      // Tambah logging untuk debugging
      Log::info('Prorate calculated', [
        'harga_paket' => $hargaPaket,
        'jumlah_hari_bulan' => $jumlahHariDalamBulan,
        'jumlah_hari_tersisa' => $jumlahHariTersisa,
        'hasil_prorate' => $hasil
      ]);

      return $hasil;

    } catch (\Exception $e) {
      Log::error('Prorate calculation failed', [
        'harga_paket' => $hargaPaket,
        'tanggal_instalasi' => $tanggalInstalasi,
        'error' => $e->getMessage()
      ]);
      // Fallback ke harga penuh jika error
      return $hargaPaket;
    }
  }
}
