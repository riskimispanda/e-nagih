<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\JenisKas;
use App\Models\Kas;
use App\Models\KategoriLogistik;
use App\Models\Lokasi;
use App\Models\ODC;
use App\Models\ODP;
use App\Models\Paket;
use App\Models\Pembayaran;
use App\Models\Perangkat;
use App\Models\Roles;
use App\Models\Server;
use App\Models\User;
use App\Services\TripayServices;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class TripayTransactionsIntegrationTest extends TestCase
{
    use DatabaseTransactions;

    private User $adminKeuangan;
    private User $agenUser;
    private Paket $paket;
    private Perangkat $perangkat;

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
            'nama_paket' => 'Home 30 Mbps Tripay Sync',
            'harga' => '150000',
        ]);

        $kategori = KategoriLogistik::firstOrCreate(['nama_logistik' => 'modem']);
        $this->perangkat = Perangkat::create([
            'nama_perangkat' => 'ONT Tripay Sync Test',
            'jumlah_stok' => 5,
            'harga' => 100000,
            'kategori_id' => $kategori->id,
        ]);
    }

    private function createCustomer(string $suffix, int $statusId = 3): Customer
    {
        return Customer::create([
            'nama_customer' => 'Pelanggan Tripay ' . $suffix,
            'no_hp' => '0812888' . random_int(10000, 99999),
            'alamat' => 'Jl. Rekonsiliasi No. ' . $suffix,
            'paket_id' => $this->paket->id,
            'perangkat_id' => $this->perangkat->id,
            'status_id' => $statusId,
            'seri_perangkat' => 'SN-TRP-' . $suffix,
            'mac_address' => 'AA:BB:DD:11:22:' . substr(md5($suffix), 0, 2),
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
        ], $overrides));
    }

    public function test_hanya_super_admin_dan_admin_keuangan_yang_dapat_mengakses_endpoint_tripay(): void
    {
        $this->get('/transaksi-tripay')->assertRedirect();
        $this->get(route('pembayaran.tripay-transactions'))->assertRedirect();
        $this->post(route('pembayaran.tripay-sync'), ['reference' => 'T123'])->assertRedirect();

        $this->actingAs($this->agenUser)
            ->get('/transaksi-tripay')
            ->assertStatus(403);

        $this->actingAs($this->agenUser)
            ->getJson(route('pembayaran.tripay-transactions'))
            ->assertStatus(403);

        $this->actingAs($this->agenUser)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T123'])
            ->assertStatus(403);

        $roleSuperAdmin = Roles::firstOrCreate(['name' => 'Super Admin'])->id;
        $superAdmin = User::factory()->create(['roles_id' => $roleSuperAdmin]);
        $this->actingAs($superAdmin)
            ->get('/transaksi-tripay')
            ->assertOk();
    }

    public function test_daftar_transaksi_tripay_mencocokkan_lima_status_rekonsiliasi_dan_ringkasan(): void
    {
        $server = Server::create([
            'lokasi_server' => 'Server Tripay ODP Test',
            'ip_address' => '10.88.88.1',
        ]);
        $olt = Lokasi::create([
            'nama_lokasi' => 'OLT-TRIPAY-01',
            'jumlah_pon' => 8,
            'id_server' => $server->id,
        ]);
        $odc = ODC::create([
            'nama_odc' => 'ODC-TRIPAY-01',
            'lokasi_id' => $olt->id,
        ]);
        $odp = ODP::create([
            'nama_odp' => 'ODP-SAPTOSARI-01',
            'odc_id' => $odc->id,
        ]);

        $custSynced = $this->createCustomer('SYNC01');
        $custSynced->update(['lokasi_id' => $odp->id]);
        $invSynced = $this->createInvoice($custSynced, [
            'status_id' => 8,
            'reference' => 'T-SYNCED-001',
            'merchant_ref' => 'INV-SYNC-001',
        ]);
        Pembayaran::create([
            'invoice_id' => $invSynced->id,
            'status_id' => 8,
            'jumlah_bayar' => 150000,
            'metode_bayar' => 'QRIS',
            'tanggal_bayar' => '2026-12-10',
            'keterangan' => 'Pembayaran Tripay',
        ]);

        // Fallback matching via merchant_ref format INV-{invoice_id}-{customer_id} tanpa reference di invoice
        $custMissing = $this->createCustomer('MISS02');
        $invMissing = $this->createInvoice($custMissing, [
            'status_id' => 7,
            'reference' => null,
            'merchant_ref' => null,
        ]);
        $missingMerchantRef = "INV-{$invMissing->id}-{$custMissing->id}";

        $custMismatch = $this->createCustomer('MISM03');
        $invMismatch = $this->createInvoice($custMismatch, [
            'status_id' => 8,
            'reference' => 'T-MISMATCH-003',
            'merchant_ref' => "INV-{$custMismatch->id}-3",
        ]);
        Pembayaran::create([
            'invoice_id' => $invMismatch->id,
            'status_id' => 8,
            'jumlah_bayar' => 100000,
            'metode_bayar' => 'BRIVA',
            'tanggal_bayar' => '2026-12-10',
            'keterangan' => 'Nominal beda',
        ]);

        $custUnpaid = $this->createCustomer('UNP04');
        $invUnpaid = $this->createInvoice($custUnpaid, [
            'status_id' => 7,
            'reference' => 'T-UNPAID-004',
            'merchant_ref' => "INV-{$custUnpaid->id}-4",
        ]);

        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getMerchantTransactions')
            ->once()
            ->andReturn([
                'success' => true,
                'message' => 'Success',
                'data' => [
                    [
                        'reference' => 'T-SYNCED-001',
                        'merchant_ref' => 'INV-SYNC-001',
                        'payment_method' => 'QRIS',
                        'payment_name' => 'QRIS',
                        'customer_name' => $custSynced->nama_customer,
                        'amount' => 151500,
                        'total_fee' => 1500,
                        'amount_received' => 150000,
                        'status' => 'PAID',
                        'created_at' => 1796950000,
                        'paid_at' => 1796950600,
                    ],
                    [
                        'reference' => 'T-MISSING-002',
                        'merchant_ref' => $missingMerchantRef,
                        'payment_method' => 'BRIVA',
                        'payment_name' => 'BRI Virtual Account',
                        'customer_name' => $custMissing->nama_customer,
                        'amount' => 154500,
                        'total_fee' => 4500,
                        'amount_received' => 150000,
                        'status' => 'PAID',
                        'created_at' => 1796951000,
                        'paid_at' => 1796951600,
                    ],
                    [
                        'reference' => 'T-MISMATCH-003',
                        'merchant_ref' => "INV-{$custMismatch->id}-3",
                        'payment_method' => 'BRIVA',
                        'payment_name' => 'BRI Virtual Account',
                        'customer_name' => $custMismatch->nama_customer,
                        'amount' => 154500,
                        'total_fee' => 4500,
                        'amount_received' => 150000,
                        'status' => 'PAID',
                        'created_at' => 1796952000,
                        'paid_at' => 1796952600,
                    ],
                    [
                        'reference' => 'T-UNPAID-004',
                        'merchant_ref' => "INV-{$custUnpaid->id}-4",
                        'payment_method' => 'BCAVA',
                        'payment_name' => 'BCA Virtual Account',
                        'customer_name' => $custUnpaid->nama_customer,
                        'amount' => 155500,
                        'total_fee' => 5500,
                        'amount_received' => 150000,
                        'status' => 'UNPAID',
                        'checkout_url' => 'https://tripay.co.id/checkout/T-UNPAID-004',
                        'created_at' => 1796953000,
                        'expired_at' => 1797039400,
                    ],
                    [
                        'reference' => 'T-UNKNOWN-005',
                        'merchant_ref' => 'EXT-ORDER-999999',
                        'payment_method' => 'DANA',
                        'payment_name' => 'DANA',
                        'customer_name' => 'Pelanggan Luar',
                        'amount' => 153000,
                        'total_fee' => 3000,
                        'amount_received' => 150000,
                        'status' => 'PAID',
                        'created_at' => 1796954000,
                        'paid_at' => 1796954600,
                    ],
                ],
                'pagination' => [
                    'current_page' => 1,
                    'last_page' => 1,
                    'total_records' => 5,
                    'offset' => ['from' => 1, 'to' => 5],
                ],
                'http_code' => 200,
            ]);
        $this->app->instance(TripayServices::class, $mock);

        $response = $this->actingAs($this->adminKeuangan)
            ->getJson(route('pembayaran.tripay-transactions'));

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'summary' => [
                    'total_shown' => 5,
                    'paid_count' => 4,
                    'synced_count' => 1,
                    'missing_local_count' => 1,
                    'mismatch_count' => 1,
                    'paid_amount_received' => 600000,
                ],
            ]);

        $byRef = collect($response->json('data'))->keyBy('reference');

        $this->assertSame('synced', $byRef['T-SYNCED-001']['sync_status']);
        $this->assertFalse($byRef['T-SYNCED-001']['can_sync']);
        $this->assertEquals(150000.0, (float) $byRef['T-SYNCED-001']['local_invoice']['total_tagihan']);
        $this->assertSame('31-12-2026', $byRef['T-SYNCED-001']['local_invoice']['jatuh_tempo_formatted']);
        $this->assertSame('ODP-SAPTOSARI-01', $byRef['T-SYNCED-001']['local_invoice']['customer_odp']);
        $this->assertSame('Pembayaran Tripay', $byRef['T-SYNCED-001']['local_payment']['keterangan']);

        $this->assertSame('missing_local', $byRef['T-MISSING-002']['sync_status']);
        $this->assertTrue($byRef['T-MISSING-002']['can_sync']);
        $this->assertSame($invMissing->id, $byRef['T-MISSING-002']['local_invoice']['id']);
        $this->assertNull($byRef['T-MISSING-002']['local_invoice']['customer_odp']);
        $this->assertEquals(150000.0, (float) $byRef['T-MISSING-002']['local_invoice']['tagihan']);
        $this->assertNull($byRef['T-MISSING-002']['local_payment']);

        $this->assertSame('amount_mismatch', $byRef['T-MISMATCH-003']['sync_status']);
        $this->assertFalse($byRef['T-MISMATCH-003']['can_sync']);

        $this->assertSame('not_paid', $byRef['T-UNPAID-004']['sync_status']);
        $this->assertFalse($byRef['T-UNPAID-004']['can_sync']);

        $this->assertSame('invoice_not_found', $byRef['T-UNKNOWN-005']['sync_status']);
        $this->assertFalse($byRef['T-UNKNOWN-005']['can_sync']);
    }

    public function test_error_api_tripay_mengembalikan_status_502_dengan_pesan_jelas(): void
    {
        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getMerchantTransactions')
            ->once()
            ->andReturn([
                'success' => false,
                'message' => 'Invalid API Key',
                'data' => [],
                'pagination' => null,
                'http_code' => 401,
            ]);
        $this->app->instance(TripayServices::class, $mock);

        $this->actingAs($this->adminKeuangan)
            ->getJson(route('pembayaran.tripay-transactions'))
            ->assertStatus(502)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid API Key',
            ]);
    }

    public function test_sinkronisasi_manual_mencatat_amount_received_kas_invoice_bulan_depan_tanpa_kirim_wa(): void
    {
        Http::fake();

        $customer = $this->createCustomer('SYNC_OK', 3);
        $invoice = $this->createInvoice($customer, [
            'status_id' => 7,
            'reference' => null,
            'merchant_ref' => null,
            'jatuh_tempo' => Carbon::create(2026, 12, 31, 23, 59, 59),
        ]);
        $reference = 'T-MANUAL-SYNC-101';
        $merchantRef = "INV-{$invoice->id}-{$customer->id}";

        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getTransactionDetails')
            ->once()
            ->with($reference)
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => $reference,
                    'merchant_ref' => $merchantRef,
                    'payment_method' => 'BRIVA',
                    'payment_name' => 'BRI Virtual Account',
                    'customer_name' => $customer->nama_customer,
                    'amount' => 154500,
                    'total_fee' => 4500,
                    'amount_received' => 150000,
                    'status' => 'PAID',
                    'paid_at' => Carbon::create(2026, 12, 12, 10, 30, 0, 'Asia/Jakarta')->timestamp,
                ],
            ]);
        $this->app->instance(TripayServices::class, $mock);

        $response = $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => $reference]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'already_synced' => false,
                'data' => [
                    'invoice_id' => $invoice->id,
                    'jumlah_bayar' => 150000,
                ],
            ]);

        $invoice->refresh();
        $this->assertSame(8, (int) $invoice->status_id);
        $this->assertSame($reference, $invoice->reference);
        $this->assertSame($merchantRef, $invoice->merchant_ref);
        $this->assertSame('BRI Virtual Account', $invoice->metode_bayar);

        $pembayaran = Pembayaran::where('invoice_id', $invoice->id)->first();
        $this->assertNotNull($pembayaran);
        $this->assertEquals(150000.0, (float) $pembayaran->jumlah_bayar);
        $this->assertSame('BRI Virtual Account', $pembayaran->metode_bayar);
        $this->assertSame('2026-12-12', $pembayaran->tanggal_bayar);

        $kas = Kas::where('keterangan', 'like', "%{$reference}%")->first();
        $this->assertNotNull($kas);
        $this->assertEquals(150000.0, (float) $kas->debit);
        $this->assertSame(1, (int) $kas->kas_id);
        $this->assertSame(3, (int) $kas->status_id);

        $nextInvoice = Invoice::where('customer_id', $customer->id)
            ->where('status_id', 7)
            ->whereYear('jatuh_tempo', 2027)
            ->whereMonth('jatuh_tempo', 1)
            ->first();
        $this->assertNotNull($nextInvoice);

        // Pastikan tidak ada panggilan HTTP keluar (tidak ada notifikasi WhatsApp)
        Http::assertNothingSent();
    }

    public function test_sinkronisasi_manual_bersifat_idempoten_dan_tidak_menduplikasi_pembayaran_atau_kas(): void
    {
        Http::fake();

        $customer = $this->createCustomer('IDEMP01', 3);
        $invoice = $this->createInvoice($customer, [
            'status_id' => 7,
            'reference' => 'T-IDEMP-202',
            'merchant_ref' => "INV-{$customer->id}-IDEMP",
        ]);

        $detailPayload = [
            'success' => true,
            'data' => [
                'reference' => 'T-IDEMP-202',
                'merchant_ref' => "INV-{$customer->id}-IDEMP",
                'payment_method' => 'QRIS',
                'payment_name' => 'QRIS',
                'customer_name' => $customer->nama_customer,
                'amount' => 151500,
                'total_fee' => 1500,
                'amount_received' => 150000,
                'status' => 'PAID',
                'paid_at' => Carbon::create(2026, 12, 12, 11, 0, 0, 'Asia/Jakarta')->timestamp,
            ],
        ];

        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getTransactionDetails')
            ->twice()
            ->with('T-IDEMP-202')
            ->andReturn($detailPayload);
        $this->app->instance(TripayServices::class, $mock);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T-IDEMP-202'])
            ->assertOk()
            ->assertJson(['success' => true, 'already_synced' => false]);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T-IDEMP-202'])
            ->assertOk()
            ->assertJson(['success' => true, 'already_synced' => true]);

        $this->assertSame(1, Pembayaran::where('invoice_id', $invoice->id)->count());
        $this->assertSame(1, Kas::where('keterangan', 'like', '%T-IDEMP-202%')->count());
        Http::assertNothingSent();
    }

    public function test_sinkronisasi_manual_menolak_transaksi_yang_bukan_paid(): void
    {
        $customer = $this->createCustomer('NOTPAID', 3);
        $invoice = $this->createInvoice($customer, [
            'status_id' => 7,
            'reference' => 'T-UNPAID-303',
        ]);

        $mock = Mockery::mock(TripayServices::class);
        $mock->shouldReceive('getTransactionDetails')
            ->once()
            ->with('T-UNPAID-303')
            ->andReturn([
                'success' => true,
                'data' => [
                    'reference' => 'T-UNPAID-303',
                    'merchant_ref' => "INV-{$invoice->id}-{$customer->id}",
                    'status' => 'UNPAID',
                    'amount' => 150000,
                    'amount_received' => 150000,
                ],
            ]);
        $this->app->instance(TripayServices::class, $mock);

        $this->actingAs($this->adminKeuangan)
            ->postJson(route('pembayaran.tripay-sync'), ['reference' => 'T-UNPAID-303'])
            ->assertStatus(422)
            ->assertJson(['success' => false]);

        $invoice->refresh();
        $this->assertSame(7, (int) $invoice->status_id);
        $this->assertSame(0, Pembayaran::where('invoice_id', $invoice->id)->count());
    }

    public function test_halaman_transaksi_tripay_tampil_mandiri_mendukung_query_filter_dan_tidak_muncul_di_sidebar(): void
    {
        $response = $this->actingAs($this->adminKeuangan)
            ->get('/transaksi-tripay?reference=T-QUERY-888&status=PAID');

        $response->assertOk()
            ->assertSee('Transaksi Tripay', false)
            ->assertSee('id="tripayFilterForm"', false)
            ->assertSee('id="tripayTransactionsTable"', false)
            ->assertSee('value="T-QUERY-888"', false)
            ->assertSee('js-toggle-invoice', false)
            ->assertSee('Informasi Invoice NBilling', false)
            ->assertSee('inv.customer_odp', false)
            ->assertSee('tt-detail-row', false)
            ->assertSee('tanpa mengirim notifikasi WhatsApp', false);

        $html = $response->getContent();
        if (preg_match('/<aside\b[^>]*>[\s\S]*?<\/aside>/i', $html, $asideMatch)) {
            $this->assertStringNotContainsString('/transaksi-tripay', $asideMatch[0]);
            $this->assertStringNotContainsString('Transaksi Tripay', $asideMatch[0]);
        }
    }

    public function test_halaman_data_pembayaran_tidak_lagi_menampilkan_tab_transaksi_tripay(): void
    {
        $response = $this->actingAs($this->adminKeuangan)
            ->get('/data/pembayaran');

        $response->assertOk()
            ->assertDontSee('id="tab-tripay"', false)
            ->assertDontSee('id="panel-tripay"', false);
    }
}
