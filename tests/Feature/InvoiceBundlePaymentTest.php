<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\InvoiceBundle;
use App\Models\JenisKas;
use App\Models\Kas;
use App\Models\KategoriLogistik;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Perangkat;
use App\Models\Roles;
use App\Models\User;
use App\Services\TripayServices;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class InvoiceBundlePaymentTest extends TestCase
{
    use DatabaseTransactions;

    private User $adminKeuangan;
    private User $agenUser;
    private Paket $paket;
    private Perangkat $perangkat;
    private string $channelsCacheKey;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $roleAdminKeuangan = Roles::firstOrCreate(['name' => 'Admin Keuangan'])->id;
        $roleAgen = Roles::firstOrCreate(['name' => 'Agen'])->id;

        foreach ([
            3 => 'Aktif',
            7 => 'Belum Bayar',
            8 => 'Sudah Bayar',
            9 => 'Isolir',
        ] as $id => $nama) {
            DB::table('status')->insertOrIgnore([
                'id' => $id,
                'nama_status' => $nama,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        DB::table((new JenisKas())->getTable())->insertOrIgnore([
            'id' => 1,
            'jenis_kas' => 'Kas Utama',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->adminKeuangan = User::factory()->create(['roles_id' => $roleAdminKeuangan]);
        $this->agenUser = User::factory()->create(['roles_id' => $roleAgen]);

        $this->paket = Paket::create([
            'nama_paket' => 'Home 30 Mbps Bundle Test',
            'harga' => '150000',
        ]);

        $kategori = KategoriLogistik::firstOrCreate(['nama_logistik' => 'modem']);
        $this->perangkat = Perangkat::create([
            'nama_perangkat' => 'ONT Bundle Test',
            'jumlah_stok' => 5,
            'harga' => 100000,
            'kategori_id' => $kategori->id,
        ]);

        $this->channelsCacheKey = 'tripay_payment_channels_' . config('tripay.merchant_code');
        Cache::put($this->channelsCacheKey, [
            [
                'code' => 'BRIVA',
                'name' => 'BRI Virtual Account',
                'group' => 'Virtual Account',
                'icon_url' => 'https://tripay.co.id/images/payment-channel/briva.png',
                'fee_customer' => ['flat' => 4250, 'percent' => 0],
            ],
            [
                'code' => 'QRIS',
                'name' => 'QRIS',
                'group' => 'E-Wallet',
                'icon_url' => 'https://tripay.co.id/images/payment-channel/qris.png',
                'fee_customer' => ['flat' => 750, 'percent' => 0.7],
            ],
        ], now()->addMinutes(5));
    }

    protected function tearDown(): void
    {
        Cache::forget($this->channelsCacheKey);
        Mockery::close();
        parent::tearDown();
    }

    private function createCustomer(string $suffix, int $statusId = 3): Customer
    {
        return Customer::create([
            'nama_customer' => 'Pelanggan Bundle ' . $suffix,
            'no_hp' => '0812666' . random_int(10000, 99999),
            'alamat' => 'Jl. Bundle No. ' . $suffix,
            'paket_id' => $this->paket->id,
            'perangkat_id' => $this->perangkat->id,
            'status_id' => $statusId,
            'seri_perangkat' => 'SN-BND-' . $suffix,
            'mac_address' => 'CC:DD:EE:11:22:' . substr(md5($suffix), 0, 2),
        ]);
    }

    private function createInvoice(Customer $customer, Carbon $jatuhTempo, array $overrides = []): Invoice
    {
        return Invoice::create(array_merge([
            'customer_id' => $customer->id,
            'status_id' => 7,
            'paket_id' => $this->paket->id,
            'tagihan' => '150000',
            'diskon_persen' => 0,
            'diskon_nominal' => 0,
            'tambahan' => '0',
            'tunggakan' => '0',
            'saldo' => '0',
            'jatuh_tempo' => $jatuhTempo,
            'tanggal_blokir' => 10,
            'merchant_ref' => 'INV-' . $customer->id . '-' . random_int(1700000000, 1799999999),
        ], $overrides));
    }

    public function test_admin_membuat_link_gabungan_juni_dan_desember_serta_tolak_lintas_pelanggan(): void
    {
        $custA = $this->createCustomer('A01');
        $custB = $this->createCustomer('B01');

        $invJuni = $this->createInvoice($custA, Carbon::create(2026, 6, 30, 23, 59, 59), [
            'diskon_persen' => 20,
            'diskon_nominal' => 30000, // net = 120.000
        ]);
        $invDesember = $this->createInvoice($custA, Carbon::create(2026, 12, 31, 23, 59, 59)); // net = 150.000
        $invCustB = $this->createInvoice($custB, Carbon::create(2026, 12, 31, 23, 59, 59));

        // Agen ditolak 403
        $this->actingAs($this->agenUser)
            ->getJson(route('pendapatan.customer.unpaid-invoices', $custA->id))
            ->assertStatus(403);
        $this->actingAs($this->agenUser)
            ->postJson(route('pendapatan.invoice-bundle.create'), [
                'customer_id' => $custA->id,
                'invoice_ids' => [$invJuni->id, $invDesember->id],
            ])
            ->assertStatus(403);

        // Kurang dari 2 invoice ditolak 422
        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice-bundle.create'), [
                'customer_id' => $custA->id,
                'invoice_ids' => [$invJuni->id],
            ])
            ->assertStatus(422);

        // Lintas pelanggan berbeda ditolak 422
        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice-bundle.create'), [
                'customer_id' => $custA->id,
                'invoice_ids' => [$invJuni->id, $invCustB->id],
            ])
            ->assertStatus(422);

        // Endpoint list tagihan belum bayar memuat Juni + Desember
        $listRes = $this->actingAs($this->adminKeuangan)
            ->getJson(route('pendapatan.customer.unpaid-invoices', $custA->id));
        $listRes->assertOk()
            ->assertJson(['success' => true]);
        $this->assertCount(2, $listRes->json('data.invoices'));

        // Buat link gabungan pertama kali
        $createRes = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice-bundle.create'), [
                'customer_id' => $custA->id,
                'invoice_ids' => [$invJuni->id, $invDesember->id],
            ]);

        $createRes->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'total_amount' => 270000,
                    'invoice_count' => 2,
                ],
            ]);

        $bundleId = $createRes->json('data.bundle_id');
        $merchantRef = $createRes->json('data.merchant_ref');
        $this->assertStringStartsWith('BND-' . $bundleId . '-' . $custA->id, $merchantRef);

        // Meminta lagi dengan set invoice identik mengembalikan bundle yang sama (tidak duplikat)
        $reuseRes = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice-bundle.create'), [
                'customer_id' => $custA->id,
                'invoice_ids' => [$invDesember->id, $invJuni->id],
            ]);
        $reuseRes->assertOk();
        $this->assertSame($bundleId, $reuseRes->json('data.bundle_id'));
    }

    public function test_pelanggan_bisa_klik_bayar_sekaligus_dan_checkout_tripay_idempoten(): void
    {
        $customer = $this->createCustomer('SELF02');
        $invJuni = $this->createInvoice($customer, Carbon::create(2026, 6, 30, 23, 59, 59), [
            'diskon_persen' => 10,
            'diskon_nominal' => 15000, // 135.000
        ]);
        $invDesember = $this->createInvoice($customer, Carbon::create(2026, 12, 31, 23, 59, 59)); // 150.000

        $encId = encrypt($customer->id);

        // Halaman invoice satuan menampilkan banner Bayar Sekaligus (2 Tagihan)
        $singlePage = $this->get(route('payment.show', $encId) . '?invoice_id=' . $invDesember->id);
        $singlePage->assertOk()
            ->assertSee('id="multi-invoice-bundle-banner"', false)
            ->assertSeeText('Terdapat 2 Tagihan Belum Bayar')
            ->assertSeeText('Bayar Sekaligus (2 Tagihan)');

        // Klik Bayar Sekaligus membuat/mengambil bundle & redirect ke halaman bundle
        $redirectRes = $this->post(route('payment.bundle.create-customer', $encId));
        $bundle = InvoiceBundle::where('customer_id', $customer->id)->firstOrFail();
        $redirectRes->assertRedirect(route('payment.bundle.show', $bundle->token));

        $bundlePage = $this->get(route('payment.bundle.show', $bundle->token));
        $bundlePage->assertOk()
            ->assertSeeText('Pembayaran Gabungan')
            ->assertSeeText('Rp 285.000')
            ->assertSeeText('Bayar Gabungan Rp 285.000');

        // 1. Verifikasi TripayServices::createBundleTransaction menghasilkan 2 order_items = 285.000
        config([
            'tripay.api_key' => 'test-api',
            'tripay.private_key' => 'test-priv',
            'tripay.merchant_code' => 'T0001',
            'tripay.base_url' => 'https://tripay.test/api',
        ]);

        $capturedPayload = [];
        $tripaySpy = new class($capturedPayload) extends TripayServices {
            private array $captured;

            public function __construct(array &$captured)
            {
                $this->captured = &$captured;
            }

            protected function httpRequest(string $url, array $curlOptions = []): array
            {
                parse_str((string) ($curlOptions[CURLOPT_POSTFIELDS] ?? ''), $this->captured);
                return [
                    'errno' => 0,
                    'error' => '',
                    'httpCode' => 200,
                    'body' => json_encode([
                        'success' => true,
                        'data' => [
                            'reference' => 'T-BND-SPY-02',
                            'merchant_ref' => $this->captured['merchant_ref'] ?? '',
                            'checkout_url' => 'https://tripay.co.id/checkout/T-BND-SPY-02',
                        ],
                    ]),
                ];
            }
        };

        $txRes = $tripaySpy->createBundleTransaction($bundle->fresh(), collect([$invJuni, $invDesember]), 'BRIVA');
        $this->assertTrue($txRes['success']);
        $this->assertEquals(285000, (int) ($capturedPayload['amount'] ?? 0));
        $this->assertCount(2, $capturedPayload['order_items'] ?? []);
        $this->assertEquals(135000, (int) $capturedPayload['order_items'][0]['subtotal']);
        $this->assertEquals(150000, (int) $capturedPayload['order_items'][1]['subtotal']);

        // 2. Uji reuse transaksi UNPAID saat double-submit dengan metode sama (Opsi 1)
        $bundle->refresh();
        $tripayMock = Mockery::mock(TripayServices::class);
        $tripayMock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-BND-SPY-02')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-BND-SPY-02',
                    'merchant_ref' => $bundle->merchant_ref,
                    'status' => 'UNPAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'checkout_url' => 'https://tripay.co.id/checkout/T-BND-SPY-02',
                    'expired_time' => time() + 3600,
                ],
            ]);
        $tripayMock->shouldNotReceive('createBundleTransaction');
        $this->app->instance(TripayServices::class, $tripayMock);

        $reSubmit = $this->post(route('tripay.payment.bundle', $bundle->token), [
            'payment_method' => 'BRIVA',
        ]);
        $reSubmit->assertRedirect('https://tripay.co.id/checkout/T-BND-SPY-02');
    }

    public function test_pembayaran_parsial_otomatis_mengeluarkan_invoice_lunas_dan_menghitung_ulang_total(): void
    {
        $customer = $this->createCustomer('PART03');
        $invJuni = $this->createInvoice($customer, Carbon::create(2026, 6, 30, 23, 59, 59));
        $invDesember = $this->createInvoice($customer, Carbon::create(2026, 12, 31, 23, 59, 59), [
            'tambahan' => '15000', // 165.000
        ]);

        $bundle = InvoiceBundle::findOrCreateForInvoices($customer->id, [$invJuni->id, $invDesember->id], $this->adminKeuangan->id);
        $staleRef = 'T-STALE-BUNDLE-03';
        $bundle->update(['reference' => $staleRef, 'metode_bayar' => 'BRIVA']);
        Cache::put('tripay_active_tx_' . md5($staleRef), ['status' => 'UNPAID'], now()->addMinutes(5));

        // Simulasikan invoice Juni dilunasi terpisah (mis. cash ke agen)
        $invJuni->update(['status_id' => 8]);

        $pageRes = $this->get(route('payment.bundle.show', $bundle->token));
        $pageRes->assertOk()
            ->assertSee('id="bundle-partial-notice"', false)
            ->assertSeeText('Sebagian tagihan sudah dibayar terpisah.')
            ->assertSeeText('Rp 165.000')
            ->assertSeeText('Bayar Gabungan Rp 165.000');

        $bundle->refresh();
        $this->assertEquals(165000.0, (float) $bundle->total_amount);
        $this->assertNull($bundle->reference);
        $this->assertNull(Cache::get('tripay_active_tx_' . md5($staleRef)));
    }

    public function test_callback_paid_bundle_melunasi_juni_dan_desember_mencatat_kas_gabungan_dan_hanya_buat_januari(): void
    {
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        config(['tripay.private_key' => 'secret-bundle-cb-key']);

        $customer = $this->createCustomer('CB04');
        $invJuni = $this->createInvoice($customer, Carbon::create(2026, 6, 30, 23, 59, 59), [
            'diskon_persen' => 20,
            'diskon_nominal' => 30000, // 120.000
        ]);
        $invDesember = $this->createInvoice($customer, Carbon::create(2026, 12, 31, 23, 59, 59)); // 150.000

        $bundle = InvoiceBundle::findOrCreateForInvoices($customer->id, [$invJuni->id, $invDesember->id], $this->adminKeuangan->id);
        $bundle->update([
            'reference' => 'T-BND-CB-04',
            'metode_bayar' => 'BRIVA',
        ]);

        $kasBefore = Kas::count();

        $payload = json_encode([
            'reference' => 'T-BND-CB-04',
            'merchant_ref' => $bundle->merchant_ref,
            'payment_method' => 'BRIVA',
            'payment_name' => 'BRI Virtual Account',
            'status' => 'PAID',
            'total_amount' => 274250,
            'amount_received' => 270000,
        ]);
        $headers = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => hash_hmac('sha256', $payload, 'secret-bundle-cb-key'),
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ];

        $this->call('POST', '/payment/callback', [], [], [], $headers, $payload)
            ->assertOk()
            ->assertJson(['success' => true]);

        // Kirim callback duplikat -> harus tetap idempoten
        $this->call('POST', '/payment/callback', [], [], [], $headers, $payload)
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->assertSame('paid', $bundle->fresh()->status);
        $this->assertSame(8, (int) $invJuni->fresh()->status_id);
        $this->assertSame(8, (int) $invDesember->fresh()->status_id);

        // 1 baris Pembayaran per invoice
        $payJuni = Pembayaran::where('invoice_id', $invJuni->id)->get();
        $payDes = Pembayaran::where('invoice_id', $invDesember->id)->get();
        $this->assertCount(1, $payJuni);
        $this->assertCount(1, $payDes);
        $this->assertEquals(120000.0, (float) $payJuni->first()->jumlah_bayar);
        $this->assertSame('diskon', $payJuni->first()->tipe_pembayaran);
        $this->assertEquals(150000.0, (float) $payDes->first()->jumlah_bayar);
        $this->assertSame('reguler', $payDes->first()->tipe_pembayaran);

        // 1 baris Kas gabungan sebesar 270.000
        $this->assertSame($kasBefore + 1, Kas::count());
        $latestKas = Kas::orderByDesc('id')->firstOrFail();
        $this->assertEquals(270000.0, (float) $latestKas->debit);

        // Next month invoice HANYA dibuat untuk Januari 2027 (dari Desember 2026), BUKAN Juli 2026!
        $allCustInvoices = Invoice::where('customer_id', $customer->id)->orderBy('jatuh_tempo', 'asc')->get();
        $this->assertCount(3, $allCustInvoices);
        $generated = $allCustInvoices->last();
        $this->assertSame('2027-01', Carbon::parse($generated->jatuh_tempo)->format('Y-m'));
        $this->assertSame(7, (int) $generated->status_id);
    }

    public function test_transaksi_tripay_mendeteksi_dan_mensinkronkan_bundle_secara_idempoten(): void
    {
        $customer = $this->createCustomer('SYNC05');
        $invJuni = $this->createInvoice($customer, Carbon::create(2026, 6, 30, 23, 59, 59));
        $invDesember = $this->createInvoice($customer, Carbon::create(2026, 12, 31, 23, 59, 59));
        $bundle = InvoiceBundle::findOrCreateForInvoices($customer->id, [$invJuni->id, $invDesember->id], $this->adminKeuangan->id);
        $bundle->update([
            'reference' => 'T-BND-SYNC-05',
            'metode_bayar' => 'BRIVA',
        ]);

        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getMerchantTransactions')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Success',
                'data' => [
                    [
                        'reference' => 'T-BND-SYNC-05',
                        'merchant_ref' => $bundle->merchant_ref,
                        'payment_method' => 'BRIVA',
                        'payment_name' => 'BRI Virtual Account',
                        'customer_name' => $customer->nama_customer,
                        'amount' => 304250,
                        'total_fee' => 4250,
                        'amount_received' => 300000,
                        'status' => 'PAID',
                        'created_at' => 1797200000,
                        'paid_at' => 1797200300,
                    ],
                ],
                'pagination' => ['current_page' => 1, 'last_page' => 1, 'total_records' => 1],
            ]);
        $mock->shouldReceive('getTransactionDetails')
            ->twice()
            ->with('T-BND-SYNC-05')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-BND-SYNC-05',
                    'merchant_ref' => $bundle->merchant_ref,
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'customer_name' => $customer->nama_customer,
                    'amount' => 304250,
                    'amount_received' => 300000,
                    'status' => 'PAID',
                    'paid_at' => 1797200300,
                ],
            ]);
        $this->app->instance(TripayServices::class, $mock);

        // 1. List /data/pembayaran/tripay-transactions mengenali sebagai bundle & status missing_local
        $listRes = $this->actingAs($this->adminKeuangan)->getJson(route('pembayaran.tripay-transactions'));
        $listRes->assertOk()
            ->assertJson([
                'success' => true,
                'summary' => ['missing_local_count' => 1],
            ]);
        $row = $listRes->json('data.0');
        $this->assertTrue($row['is_bundle']);
        $this->assertSame('missing_local', $row['sync_status']);
        $this->assertTrue($row['can_sync']);
        $this->assertCount(2, $row['bundle_info']['invoices']);

        // 2. Sinkronisasi manual melunasi kedua invoice idempoten tanpa WA
        Http::fake();
        $kasBefore = Kas::count();

        $syncRes = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T-BND-SYNC-05']);
        $syncRes->assertOk()
            ->assertJson(['success' => true, 'already_synced' => false]);

        $syncAgain = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T-BND-SYNC-05']);
        $syncAgain->assertOk()
            ->assertJson(['success' => true, 'already_synced' => true]);

        $this->assertSame('paid', $bundle->fresh()->status);
        $this->assertSame(8, (int) $invJuni->fresh()->status_id);
        $this->assertSame(8, (int) $invDesember->fresh()->status_id);
        $this->assertSame(1, Pembayaran::where('invoice_id', $invJuni->id)->count());
        $this->assertSame(1, Pembayaran::where('invoice_id', $invDesember->id)->count());
        $this->assertSame($kasBefore + 1, Kas::count());
        Http::assertNothingSent();
    }
}
