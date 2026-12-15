<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\JenisKas;
use App\Models\Kas;
use App\Models\KategoriLogistik;
use App\Models\Metode;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Perangkat;
use App\Models\Roles;
use App\Models\User;
use App\Services\QontakServices;
use App\Services\TripayServices;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class CustomCustomerDiscountTest extends TestCase
{
    use DatabaseTransactions;

    private User $superAdmin;
    private User $adminKeuangan;
    private User $agenUser;
    private Paket $paket;
    private Perangkat $perangkat;
    private string $channelsCacheKey;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        $roleSuperAdmin = Roles::firstOrCreate(['name' => 'Super Admin'])->id;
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

        Metode::firstOrCreate(['nama_metode' => 'Cash']);

        $this->superAdmin = User::factory()->create(['roles_id' => $roleSuperAdmin]);
        $this->adminKeuangan = User::factory()->create(['roles_id' => $roleAdminKeuangan]);
        $this->agenUser = User::factory()->create(['roles_id' => $roleAgen]);

        $this->paket = Paket::create([
            'nama_paket' => 'Home 30 Mbps Discount Test',
            'harga' => '150000',
        ]);

        $kategori = KategoriLogistik::firstOrCreate(['nama_logistik' => 'modem']);
        $this->perangkat = Perangkat::create([
            'nama_perangkat' => 'ONT Discount Test',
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
        ], now()->addMinutes(5));
    }

    protected function tearDown(): void
    {
        Cache::forget($this->channelsCacheKey);
        Mockery::close();
        parent::tearDown();
    }

    private function createCustomer(string $suffix, array $overrides = []): Customer
    {
        return Customer::create(array_merge([
            'nama_customer' => 'Pelanggan Diskon ' . $suffix,
            'no_hp' => '0812555' . random_int(10000, 99999),
            'alamat' => 'Jl. Diskon No. ' . $suffix,
            'paket_id' => $this->paket->id,
            'perangkat_id' => $this->perangkat->id,
            'status_id' => 3,
            'agen_id' => $this->agenUser->id,
            'seri_perangkat' => 'SN-DISC-' . $suffix,
            'mac_address' => 'BB:CC:DD:11:22:' . substr(md5($suffix), 0, 2),
        ], $overrides));
    }

    private function createInvoice(Customer $customer, array $overrides = []): Invoice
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
            'jatuh_tempo' => Carbon::create(2026, 12, 31, 23, 59, 59),
            'tanggal_blokir' => 10,
            'merchant_ref' => 'INV-' . $customer->id . '-' . random_int(1700000000, 1799999999),
        ], $overrides));
    }

    public function test_hanya_super_admin_dan_admin_keuangan_yang_dapat_mengatur_diskon(): void
    {
        $customer = $this->createCustomer('AUTH01');
        $invoice = $this->createInvoice($customer);

        $this->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
            'diskon_persen' => 10,
        ])->assertStatus(401);

        $this->actingAs($this->agenUser)
            ->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
                'diskon_persen' => 10,
            ])
            ->assertStatus(403);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
                'diskon_persen' => 10,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);

        $this->actingAs($this->superAdmin)
            ->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
                'diskon_persen' => 15,
            ])
            ->assertOk()
            ->assertJson(['success' => true]);
    }

    public function test_validasi_persentase_diskon_dan_tolak_invoice_sudah_lunas(): void
    {
        $customer = $this->createCustomer('VAL02');
        $unpaid = $this->createInvoice($customer);
        $paid = $this->createInvoice($customer, ['status_id' => 8]);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $unpaid->id), [
                'diskon_persen' => -5,
            ])
            ->assertStatus(422);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $unpaid->id), [
                'diskon_persen' => 101,
            ])
            ->assertStatus(422);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $unpaid->id), [
                'diskon_persen' => 12.5,
                'catatan_diskon' => 'Promo desimal 12.5%',
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'diskon_persen' => 12.5,
                    'diskon_nominal' => 18750,
                ],
            ]);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $paid->id), [
                'diskon_persen' => 20,
            ])
            ->assertStatus(422);
    }

    public function test_diskon_hanya_invoice_memotong_tagihan_pokok_saja_dan_mereset_reference_tripay(): void
    {
        $customer = $this->createCustomer('ONCE03');
        $oldReference = 'T-STALE-REF-03';
        Cache::put('tripay_active_tx_' . md5($oldReference), ['status' => 'UNPAID'], now()->addMinutes(5));

        $invoice = $this->createInvoice($customer, [
            'tagihan' => '150000',
            'tambahan' => '20000',
            'tunggakan' => '10000',
            'saldo' => '5000',
            'reference' => $oldReference,
        ]);

        // 20% hanya dihitung dari tagihan pokok 150.000 => 30.000 (tambahan & tunggakan tidak didiskon)
        $response = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
                'diskon_persen' => 20,
                'catatan_diskon' => 'Kompensasi gangguan',
                'apply_to_customer' => false,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'diskon_persen' => 20,
                    'diskon_nominal' => 30000,
                    'total_net' => 145000,
                    'customer_diskon_persen' => 0,
                    'reference_reset' => true,
                ],
            ]);

        $invoice->refresh();
        $customer->refresh();

        $this->assertEquals(150000, (float) $invoice->tagihan);
        $this->assertEquals(20.0, (float) $invoice->diskon_persen);
        $this->assertEquals(30000.0, (float) $invoice->diskon_nominal);
        $this->assertSame('Kompensasi gangguan', $invoice->catatan_diskon);
        $this->assertNull($invoice->reference);
        $this->assertNull(Cache::get('tripay_active_tx_' . md5($oldReference)));
        $this->assertEquals(0.0, (float) $customer->diskon_persen);
    }

    public function test_diskon_berulang_mewariskan_diskon_ke_invoice_bulan_depan_dan_pembayaran_manual(): void
    {
        $customer = $this->createCustomer('REC04');
        $invoice = $this->createInvoice($customer, [
            'tagihan' => '150000',
            'jatuh_tempo' => Carbon::create(2026, 11, 30, 23, 59, 59),
        ]);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pendapatan.invoice.diskon', $invoice->id), [
                'diskon_persen' => 25,
                'catatan_diskon' => 'Diskon loyalitas 25%',
                'apply_to_customer' => true,
            ])
            ->assertOk()
            ->assertJson([
                'success' => true,
                'data' => [
                    'diskon_persen' => 25,
                    'diskon_nominal' => 37500,
                    'customer_diskon_persen' => 25,
                ],
            ]);

        $kasBefore = Kas::count();

        $payResponse = $this->actingAs($this->adminKeuangan)
            ->post('/request/pembayaran/' . $invoice->id, [
                'invoice_id' => $invoice->id,
                'tipe_pembayaran' => 'diskon',
                'bayar' => ['tagihan'],
                'jumlah_bayar' => 112500,
                'metode_id' => 'Cash',
            ]);

        $payResponse->assertRedirect();

        $invoice->refresh();
        $this->assertSame(8, (int) $invoice->status_id);

        $pembayaran = Pembayaran::where('invoice_id', $invoice->id)->firstOrFail();
        $this->assertEquals(112500.0, (float) $pembayaran->jumlah_bayar);
        $this->assertSame('diskon', $pembayaran->tipe_pembayaran);
        $this->assertSame($kasBefore + 1, Kas::count());

        // Invoice bulan Desember 2026 harus otomatis mewarisi diskon 25% (Rp 37.500)
        $nextInvoice = Invoice::where('customer_id', $customer->id)
            ->where('id', '!=', $invoice->id)
            ->firstOrFail();
        $this->assertEquals(150000.0, (float) $nextInvoice->tagihan);
        $this->assertEquals(25.0, (float) $nextInvoice->diskon_persen);
        $this->assertEquals(37500.0, (float) $nextInvoice->diskon_nominal);
        $this->assertSame('Diskon loyalitas 25%', $nextInvoice->catatan_diskon);
    }

    public function test_callback_paid_dan_generate_invoice_memperhitungkan_dan_mewariskan_diskon(): void
    {
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        config(['tripay.private_key' => 'secret-discount-cb-key']);

        $customerCb = $this->createCustomer('CB05', [
            'diskon_persen' => 20,
            'catatan_diskon' => 'Diskon tetap 20%',
        ]);
        $invoiceCb = $this->createInvoice($customerCb, [
            'tagihan' => '150000',
            'diskon_persen' => 20,
            'diskon_nominal' => 30000,
            'catatan_diskon' => 'Diskon tetap 20%',
            'tambahan' => '10000',
            'jatuh_tempo' => Carbon::create(2026, 11, 30, 23, 59, 59),
            'reference' => 'T-DISC-CB-05',
        ]);

        $payload = json_encode([
            'reference' => 'T-DISC-CB-05',
            'merchant_ref' => $invoiceCb->merchant_ref,
            'payment_method' => 'BRIVA',
            'status' => 'PAID',
        ]);
        $headers = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => hash_hmac('sha256', $payload, 'secret-discount-cb-key'),
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ];

        $this->call('POST', '/payment/callback', [], [], [], $headers, $payload)->assertOk();

        $pembayaran = Pembayaran::where('invoice_id', $invoiceCb->id)->firstOrFail();
        $this->assertEquals(130000.0, (float) $pembayaran->jumlah_bayar);

        $nextCbInvoice = Invoice::where('customer_id', $customerCb->id)
            ->where('id', '!=', $invoiceCb->id)
            ->firstOrFail();
        $this->assertEquals(20.0, (float) $nextCbInvoice->diskon_persen);
        $this->assertEquals(30000.0, (float) $nextCbInvoice->diskon_nominal);

        // Uji command app:generate-invoice mewariskan diskon default pelanggan pada bulan berjalan
        $customerGen = $this->createCustomer('GEN06', [
            'diskon_persen' => 40,
            'catatan_diskon' => 'Diskon CSR 40%',
        ]);

        Artisan::call('app:generate-invoice');

        $generatedInvoice = Invoice::where('customer_id', $customerGen->id)
            ->whereMonth('jatuh_tempo', now()->month)
            ->whereYear('jatuh_tempo', now()->year)
            ->firstOrFail();

        $this->assertEquals(150000.0, (float) $generatedInvoice->tagihan);
        $this->assertEquals(40.0, (float) $generatedInvoice->diskon_persen);
        $this->assertEquals(60000.0, (float) $generatedInvoice->diskon_nominal);
        $this->assertSame('Diskon CSR 40%', $generatedInvoice->catatan_diskon);
    }

    public function test_tripay_halaman_bayar_dan_qontak_menggunakan_nominal_setelah_diskon(): void
    {
        $customer = $this->createCustomer('SYNC07');
        $invoice = $this->createInvoice($customer, [
            'tagihan' => '150000',
            'diskon_persen' => 20,
            'diskon_nominal' => 30000,
            'tambahan' => '20000',
            'catatan_diskon' => 'Diskon 20%',
        ]);

        // 1. Halaman pembayaran pelanggan menampilkan rincian diskon dan total bersih Rp 140.000
        $showResponse = $this->get(route('payment.show', encrypt($customer->id)) . '?invoice_id=' . $invoice->id);
        $showResponse->assertOk()
            ->assertSeeText('Diskon Pelanggan (20%)')
            ->assertSeeText('- Rp 30.000')
            ->assertSeeText('Bayar Rp 140.000');

        config([
            'tripay.api_key' => 'test-api-key',
            'tripay.private_key' => 'test-private-key',
            'tripay.merchant_code' => 'T0001',
            'tripay.base_url' => 'https://tripay.test/api',
            'qontak.MEKARI_API_BASE_URL' => 'https://api.mekari.test',
            'qontak.MEKARI_CLIENT_ID' => 'test-client-id',
            'qontak.MEKARI_SECRET_ID' => 'test-secret-id',
            'qontak.CHANNEL_ID' => 'test-channel-id',
        ]);

        // 2. TripayServices::createTransaction mengirim amount 140.000 & order_items cocok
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
                            'reference' => 'T-DISC-SP-07',
                            'merchant_ref' => $this->captured['merchant_ref'] ?? '',
                            'checkout_url' => 'https://tripay.co.id/checkout/T-DISC-SP-07',
                        ],
                    ]),
                ];
            }
        };

        $txRes = $tripaySpy->createTransaction($invoice->fresh('customer'), 'BRIVA');
        $this->assertTrue($txRes['success']);
        $this->assertEquals(140000, (int) ($capturedPayload['amount'] ?? 0));
        $itemsSum = collect($capturedPayload['order_items'] ?? [])->sum(fn ($item) => (int) ($item['subtotal'] ?? 0));
        $this->assertEquals(140000, $itemsSum);
        $this->assertStringContainsString('Diskon 20%', (string) ($capturedPayload['order_items'][0]['name'] ?? ''));

        // 3. Diskon 100% memblokir checkout Tripay dengan aman (amount Rp 0)
        $invoiceZero = $this->createInvoice($customer, [
            'tagihan' => '150000',
            'diskon_persen' => 100,
            'diskon_nominal' => 150000,
            'tambahan' => '0',
        ]);
        $paymentUrl = route('payment.show', encrypt($customer->id)) . '?invoice_id=' . $invoiceZero->id;
        $zeroRes = $this->from($paymentUrl)->post(
            route('tripay.payment', encrypt($customer->id)) . '?invoice_id=' . $invoiceZero->id,
            ['payment_method' => 'BRIVA']
        );
        $zeroRes->assertRedirect($paymentUrl)->assertSessionHas('info');
        $this->assertStringContainsString('diskon 100%', (string) session('info'));

        // 4. QontakServices::notifTagihan mengirim nominal tagihan 140.000
        Http::fake([
            'https://api.mekari.test/qontak/chat/v1/templates/whatsapp' => Http::response([
                'data' => [['id' => 'tpl-payment-invoice', 'name' => 'payment_invoice']],
            ], 200),
            'https://api.mekari.test/qontak/chat/v1/broadcasts/whatsapp/direct' => Http::response([
                'data' => ['id' => 'msg-disc-001', 'execute_status' => 'todo'],
            ], 200),
        ]);

        $qontak = new QontakServices($customer);
        $qRes = $qontak->notifTagihan($customer->no_hp, $invoice->fresh('customer'));
        $this->assertTrue($qRes['success']);

        Http::assertSent(function (HttpClientRequest $request) {
            if (!str_contains($request->url(), '/broadcasts/whatsapp/direct')) {
                return true;
            }
            $params = collect($request->data()['parameters']['body'] ?? [])->keyBy('value');
            return ($params['tagihan']['value_text'] ?? null) === '140.000';
        });
    }

    public function test_halaman_data_pendapatan_dan_ajax_menyertakan_data_dan_kontrol_diskon(): void
    {
        $customer = $this->createCustomer('UI08', ['diskon_persen' => 15]);
        $invoice = $this->createInvoice($customer, [
            'tagihan' => '150000',
            'diskon_persen' => 15,
            'diskon_nominal' => 22500,
            'catatan_diskon' => 'Promo Pelanggan Tetap',
        ]);

        $pageResponse = $this->actingAs($this->adminKeuangan)->get('/data/pendapatan');
        $pageResponse->assertOk()
            ->assertSee('id="modalAturDiskon"', false)
            ->assertSee('js-open-discount-modal', false)
            ->assertSee('-Diskon 15%', false)
            ->assertSee('Rp 127.500', false);

        $ajaxResponse = $this->actingAs($this->adminKeuangan)
            ->getJson(route('pendapatan.ajax', ['search' => $customer->nama_customer]));

        $ajaxResponse->assertOk()
            ->assertJson(['success' => true]);

        $found = collect($ajaxResponse->json('data.invoices'))->firstWhere('id', $invoice->id);
        $this->assertNotNull($found);
        $this->assertEquals(15.0, (float) ($found['diskon_persen'] ?? 0));
        $this->assertEquals(22500.0, (float) ($found['diskon_nominal'] ?? 0));
        $this->assertSame('Promo Pelanggan Tetap', $found['catatan_diskon'] ?? null);
        $this->assertEquals(15.0, (float) ($found['customer']['diskon_persen'] ?? 0));
    }
}
