<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\JenisKas;
use App\Models\Kas;
use App\Models\KategoriLogistik;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Perangkat;
use App\Services\QontakServices;
use App\Services\TripayServices;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class TripayIdempotencyTest extends TestCase
{
    use DatabaseTransactions;

    private Paket $paket;
    private Perangkat $perangkat;
    private string $channelsCacheKey;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);

        foreach ([
            3 => 'Aktif',
            7 => 'Belum Bayar',
            8 => 'Sudah Bayar',
            9 => 'Isolir',
            10 => 'Gagal',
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

        $this->paket = Paket::create([
            'nama_paket' => 'Home 30 Mbps Idempotency Test',
            'harga' => '150000',
        ]);

        $kategori = KategoriLogistik::firstOrCreate(['nama_logistik' => 'modem']);
        $this->perangkat = Perangkat::create([
            'nama_perangkat' => 'ONT Idempotency Test',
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
            'nama_customer' => 'Pelanggan Idempoten ' . $suffix,
            'no_hp' => '0812777' . random_int(10000, 99999),
            'alamat' => 'Jl. Pengujian No. ' . $suffix,
            'paket_id' => $this->paket->id,
            'perangkat_id' => $this->perangkat->id,
            'status_id' => $statusId,
            'seri_perangkat' => 'SN-IDEMP-' . $suffix,
            'mac_address' => 'AA:CC:DD:11:22:' . substr(md5($suffix), 0, 2),
        ]);
    }

    private function createInvoice(Customer $customer, array $overrides = []): Invoice
    {
        return Invoice::create(array_merge([
            'customer_id' => $customer->id,
            'status_id' => 7,
            'paket_id' => $this->paket->id,
            'tagihan' => '150000',
            'tambahan' => '0',
            'tunggakan' => '0',
            'saldo' => '0',
            'jatuh_tempo' => Carbon::create(2026, 12, 31, 23, 59, 59),
            'tanggal_blokir' => 10,
            'merchant_ref' => 'INV-' . $customer->id . '-' . random_int(1700000000, 1799999999),
        ], $overrides));
    }

    public function test_submit_metode_sama_saat_transaksi_unpaid_masih_aktif_menggunakan_ulang_checkout_url(): void
    {
        $customer = $this->createCustomer('REUSE01');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-ACTIVE-BRIVA-01',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMock = Mockery::mock(TripayServices::class);
        $tripayMock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-ACTIVE-BRIVA-01')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-ACTIVE-BRIVA-01',
                    'merchant_ref' => $invoice->merchant_ref,
                    'status' => 'UNPAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'pay_code' => '12808000123456',
                    'amount' => 154250,
                    'checkout_url' => 'https://tripay.co.id/checkout/T-ACTIVE-BRIVA-01',
                    'expired_time' => time() + 3600,
                ],
            ]);
        $tripayMock->shouldNotReceive('createTransaction');
        $this->app->instance(TripayServices::class, $tripayMock);

        $response = $this->post(
            route('tripay.payment', encrypt($customer->id)) . '?invoice_id=' . $invoice->id,
            ['payment_method' => 'BRIVA']
        );

        $response->assertRedirect('https://tripay.co.id/checkout/T-ACTIVE-BRIVA-01');
        $this->assertSame('T-ACTIVE-BRIVA-01', $invoice->fresh()->reference);
    }

    public function test_submit_metode_berbeda_saat_transaksi_unpaid_aktif_membuat_transaksi_baru(): void
    {
        $customer = $this->createCustomer('SWITCH02');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-ACTIVE-BRIVA-02',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMock = Mockery::mock(TripayServices::class);
        $tripayMock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-ACTIVE-BRIVA-02')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-ACTIVE-BRIVA-02',
                    'merchant_ref' => $invoice->merchant_ref,
                    'status' => 'UNPAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'checkout_url' => 'https://tripay.co.id/checkout/T-ACTIVE-BRIVA-02',
                    'expired_time' => time() + 3600,
                ],
            ]);
        $tripayMock->shouldReceive('createTransaction')
            ->once()
            ->withArgs(function ($argInvoice, $method) use ($invoice) {
                return $argInvoice->id === $invoice->id && $method === 'QRIS';
            })
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-NEW-QRIS-02',
                    'merchant_ref' => $invoice->merchant_ref,
                    'checkout_url' => 'https://tripay.co.id/checkout/T-NEW-QRIS-02',
                ],
            ]);
        $this->app->instance(TripayServices::class, $tripayMock);

        $response = $this->post(
            route('tripay.payment', encrypt($customer->id)) . '?invoice_id=' . $invoice->id,
            ['payment_method' => 'QRIS']
        );

        $response->assertRedirect('https://tripay.co.id/checkout/T-NEW-QRIS-02');
        $fresh = $invoice->fresh();
        $this->assertSame('T-NEW-QRIS-02', $fresh->reference);
        $this->assertSame('QRIS', $fresh->metode_bayar);
    }

    public function test_submit_dicegah_jika_transaksi_sebelumnya_sudah_paid_di_tripay(): void
    {
        $customer = $this->createCustomer('PAID03');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-ALREADY-PAID-03',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMock = Mockery::mock(TripayServices::class);
        $tripayMock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-ALREADY-PAID-03')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-ALREADY-PAID-03',
                    'status' => 'PAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                ],
            ]);
        $tripayMock->shouldNotReceive('createTransaction');
        $this->app->instance(TripayServices::class, $tripayMock);

        $paymentUrl = route('payment.show', encrypt($customer->id)) . '?invoice_id=' . $invoice->id;

        $response = $this->from($paymentUrl)->post(
            route('tripay.payment', encrypt($customer->id)) . '?invoice_id=' . $invoice->id,
            ['payment_method' => 'BRIVA']
        );

        $response->assertRedirect($paymentUrl)
            ->assertSessionHas('info');
        $this->assertStringContainsString('sudah diterima oleh Tripay', (string) session('info'));
    }

    public function test_submit_membuat_transaksi_baru_jika_transaksi_sebelumnya_expired(): void
    {
        $customer = $this->createCustomer('EXPIRED04');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-EXPIRED-BRIVA-04',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMock = Mockery::mock(TripayServices::class);
        $tripayMock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-EXPIRED-BRIVA-04')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-EXPIRED-BRIVA-04',
                    'status' => 'EXPIRED',
                    'payment_method' => 'BRIVA',
                    'checkout_url' => 'https://tripay.co.id/checkout/T-EXPIRED-BRIVA-04',
                    'expired_time' => time() - 300,
                ],
            ]);
        $tripayMock->shouldReceive('createTransaction')
            ->once()
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-FRESH-BRIVA-04',
                    'merchant_ref' => $invoice->merchant_ref,
                    'checkout_url' => 'https://tripay.co.id/checkout/T-FRESH-BRIVA-04',
                ],
            ]);
        $this->app->instance(TripayServices::class, $tripayMock);

        $response = $this->post(
            route('tripay.payment', encrypt($customer->id)) . '?invoice_id=' . $invoice->id,
            ['payment_method' => 'BRIVA']
        );

        $response->assertRedirect('https://tripay.co.id/checkout/T-FRESH-BRIVA-04');
        $this->assertSame('T-FRESH-BRIVA-04', $invoice->fresh()->reference);
    }

    public function test_halaman_invoice_menampilkan_banner_transaksi_aktif_dan_paid_pending_sync(): void
    {
        $customerA = $this->createCustomer('BANNERA05');
        $invoiceA = $this->createInvoice($customerA, [
            'reference' => 'T-SHOW-ACTIVE-05',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMockA = Mockery::mock(TripayServices::class);
        $tripayMockA->lastError = '';
        $tripayMockA->shouldReceive('getPaymentChannels')->once()->andReturn(Cache::get($this->channelsCacheKey));
        $tripayMockA->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-SHOW-ACTIVE-05')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-SHOW-ACTIVE-05',
                    'merchant_ref' => $invoiceA->merchant_ref,
                    'status' => 'UNPAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'pay_code' => '12808000999888',
                    'amount' => 154250,
                    'checkout_url' => 'https://tripay.co.id/checkout/T-SHOW-ACTIVE-05',
                    'expired_time' => time() + 7200,
                ],
            ]);
        $this->app->instance(TripayServices::class, $tripayMockA);

        $responseA = $this->get(route('payment.show', encrypt($customerA->id)) . '?invoice_id=' . $invoiceA->id);
        $responseA->assertOk()
            ->assertSee('id="active-tx-banner"', false)
            ->assertSeeText('Transaksi Pembayaran Masih Aktif')
            ->assertSeeText('12808000999888')
            ->assertSee('id="copy-active-pay-code"', false)
            ->assertSee('https://tripay.co.id/checkout/T-SHOW-ACTIVE-05', false)
            ->assertSee('id="payment-form"', false);

        $customerB = $this->createCustomer('BANNERB06');
        $invoiceB = $this->createInvoice($customerB, [
            'reference' => 'T-SHOW-PAID-06',
            'metode_bayar' => 'BRIVA',
        ]);

        $tripayMockB = Mockery::mock(TripayServices::class);
        $tripayMockB->lastError = '';
        $tripayMockB->shouldReceive('getPaymentChannels')->once()->andReturn(Cache::get($this->channelsCacheKey));
        $tripayMockB->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-SHOW-PAID-06')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-SHOW-PAID-06',
                    'status' => 'PAID',
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                ],
            ]);
        $this->app->instance(TripayServices::class, $tripayMockB);

        $responseB = $this->get(route('payment.show', encrypt($customerB->id)) . '?invoice_id=' . $invoiceB->id);
        $responseB->assertOk()
            ->assertSee('id="tripay-paid-pending-banner"', false)
            ->assertSeeText('Pembayaran Anda sudah diterima oleh Tripay')
            ->assertDontSee('id="payment-form"', false);
    }

    public function test_callback_paid_idempoten_hanya_mencatat_pembayaran_dan_kas_sekali(): void
    {
        Http::fake(['*' => Http::response(['status' => true], 200)]);
        config(['tripay.private_key' => 'secret-callback-key-test']);

        $customer = $this->createCustomer('CALLBACK07');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-CB-PAID-07',
            'metode_bayar' => 'BRIVA',
        ]);

        $kasBefore = Kas::count();

        $payload = json_encode([
            'reference' => 'T-CB-PAID-07',
            'merchant_ref' => $invoice->merchant_ref,
            'payment_method' => 'BRIVA',
            'payment_name' => 'BRI Virtual Account',
            'status' => 'PAID',
            'total_amount' => 154250,
        ]);
        $signature = hash_hmac('sha256', $payload, 'secret-callback-key-test');

        $headers = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => $signature,
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ];

        $first = $this->call('POST', '/payment/callback', [], [], [], $headers, $payload);
        $first->assertOk()->assertJson(['success' => true]);

        // Kirim ulang callback PAID dengan reference berbeda namun merchant_ref sama (simulasi transaksi lama terbayar)
        $duplicatePayload = json_encode([
            'reference' => 'T-CB-PAID-07-DUP',
            'merchant_ref' => $invoice->merchant_ref,
            'payment_method' => 'BRIVA',
            'payment_name' => 'BRI Virtual Account',
            'status' => 'PAID',
            'total_amount' => 154250,
        ]);
        $duplicateHeaders = array_merge($headers, [
            'HTTP_X_CALLBACK_SIGNATURE' => hash_hmac('sha256', $duplicatePayload, 'secret-callback-key-test'),
        ]);

        $second = $this->call('POST', '/payment/callback', [], [], [], $duplicateHeaders, $duplicatePayload);
        $second->assertOk()->assertJson(['success' => true]);

        $this->assertSame(8, (int) $invoice->fresh()->status_id);
        $this->assertSame(1, Pembayaran::where('invoice_id', $invoice->id)->count());
        $this->assertSame($kasBefore + 1, Kas::count());
        $this->assertSame(2, Invoice::where('customer_id', $customer->id)->count());
    }

    public function test_callback_failed_reference_lama_tidak_menimpa_transaksi_baru_dan_fallback_aman(): void
    {
        config(['tripay.private_key' => 'secret-callback-key-test']);

        $customer = $this->createCustomer('CALLBACK08');
        $invoice = $this->createInvoice($customer, [
            'reference' => 'T-NEW-REF-08',
            'metode_bayar' => 'QRIS',
            'status_id' => 7,
        ]);

        $oldFailedPayload = json_encode([
            'reference' => 'T-OLD-REF-08',
            'merchant_ref' => $invoice->merchant_ref,
            'payment_method' => 'BRIVA',
            'status' => 'FAILED',
        ]);
        $failedResponse = $this->call('POST', '/payment/callback', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => hash_hmac('sha256', $oldFailedPayload, 'secret-callback-key-test'),
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ], $oldFailedPayload);

        $failedResponse->assertOk()->assertJson(['success' => true]);
        $this->assertSame(7, (int) $invoice->fresh()->status_id);
        $this->assertSame('T-NEW-REF-08', $invoice->fresh()->reference);

        // Pastikan fallback INV-{id}-{customer_id} tidak salah mengenai invoice saat formatnya INV-{customer_id}-{timestamp}
        $collidingPayload = json_encode([
            'reference' => 'T-UNKNOWN-REF-99',
            'merchant_ref' => 'INV-' . $invoice->id . '-1799999999',
            'payment_method' => 'BRIVA',
            'status' => 'PAID',
        ]);
        $collidingResponse = $this->call('POST', '/payment/callback', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_CALLBACK_SIGNATURE' => hash_hmac('sha256', $collidingPayload, 'secret-callback-key-test'),
            'HTTP_X_CALLBACK_EVENT' => 'payment_status',
        ], $collidingPayload);

        $collidingResponse->assertStatus(400)->assertJson(['success' => false]);
        $this->assertSame(7, (int) $invoice->fresh()->status_id);
    }

    public function test_qontak_services_menyertakan_invoice_id_pada_url_pembayaran(): void
    {
        config([
            'qontak.MEKARI_API_BASE_URL' => 'https://api.mekari.test',
            'qontak.MEKARI_CLIENT_ID' => 'test-client-id',
            'qontak.MEKARI_SECRET_ID' => 'test-secret-id',
            'qontak.CHANNEL_ID' => 'test-channel-id',
        ]);

        Http::fake([
            'https://api.mekari.test/qontak/chat/v1/templates/whatsapp' => Http::response([
                'data' => [
                    ['id' => 'tpl-payment-invoice', 'name' => 'payment_invoice'],
                    ['id' => 'tpl-notif-prorate', 'name' => 'notif_prorate'],
                ],
            ], 200),
            'https://api.mekari.test/qontak/chat/v1/broadcasts/whatsapp/direct' => Http::response([
                'data' => ['id' => 'msg-test-001', 'execute_status' => 'todo'],
            ], 200),
        ]);

        $customer = $this->createCustomer('QONTAK09');
        $invoice = $this->createInvoice($customer);
        $invoice->load('customer');

        $qontak = new QontakServices($customer);

        $resTagihan = $qontak->notifTagihan($customer->no_hp, $invoice);
        $resProrate = $qontak->notifProrate($customer->no_hp, $invoice);
        $resMassal = $qontak->notifTagihanMassal(
            $customer->no_hp,
            collect([$invoice]),
            ['id' => 'tpl-payment-invoice', 'name' => 'payment_invoice']
        );

        $this->assertTrue($resTagihan['success']);
        $this->assertTrue($resProrate['success']);
        $this->assertTrue($resMassal['success']);

        $sentLinks = [];
        Http::assertSent(function (HttpClientRequest $request) use (&$sentLinks) {
            if (str_contains($request->url(), '/broadcasts/whatsapp/direct')) {
                $bodyParams = $request->data()['parameters']['body'] ?? [];
                foreach ($bodyParams as $param) {
                    if (($param['value'] ?? '') === 'link') {
                        $sentLinks[] = (string) ($param['value_text'] ?? '');
                    }
                }
            }
            return true;
        });

        $this->assertCount(3, $sentLinks);
        foreach ($sentLinks as $link) {
            $parsed = parse_url($link);
            parse_str($parsed['query'] ?? '', $query);
            $this->assertSame((string) $invoice->id, (string) ($query['invoice_id'] ?? ''));

            $segments = explode('/', trim((string) ($parsed['path'] ?? ''), '/'));
            $encryptedCustomerId = end($segments);
            $this->assertSame($customer->id, decrypt($encryptedCustomerId));
        }
    }
}
