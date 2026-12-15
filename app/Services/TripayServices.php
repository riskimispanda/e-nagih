<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Pembayaran;
use App\Models\Invoice;
use App\Models\InvoiceBundle;
use App\Models\Customer;
use App\Models\Kas;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class TripayServices
{
  /**
   * Error message dari request Tripay terakhir (untuk di-surface ke view).
   *
   * @var string|null
   */
  public ?string $lastError = null;

  /**
   * Eksekusi request HTTP ke API Tripay dengan pengaturan yang konsisten:
   * proxy dari env, connect timeout, logging errno + HTTP code.
   *
   * @param string $url
   * @param array $options Override/perset tambahan untuk curl_setopt_array
   * @return array{body: string, errno: int, error: string, httpCode: int}
   */
  protected function httpRequest(string $url, array $options = []): array
  {
    $apiKey = config('tripay.api_key');
    $proxy = $this->getProxy();

    $curlOpts = [
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_HTTPHEADER => ['Authorization: Bearer ' . $apiKey],
      CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
      CURLOPT_CONNECTTIMEOUT => 10,
      CURLOPT_TIMEOUT => 20,
    ];

    if ($proxy) {
      $curlOpts[CURLOPT_PROXY] = $proxy;
    }

    foreach ($options as $key => $value) {
      if ($key === CURLOPT_HTTPHEADER && isset($curlOpts[CURLOPT_HTTPHEADER])) {
        $curlOpts[CURLOPT_HTTPHEADER] = array_merge($curlOpts[CURLOPT_HTTPHEADER], $value);
        continue;
      }
      $curlOpts[$key] = $value;
    }

    $curl = curl_init();
    curl_setopt_array($curl, $curlOpts);

    $body = curl_exec($curl);
    $errno = curl_errno($curl);
    $error = curl_error($curl);
    $httpCode = (int) curl_getinfo($curl, CURLINFO_HTTP_CODE);
    curl_close($curl);

    return [
      'body' => $body === false ? '' : $body,
      'errno' => $errno,
      'error' => $error,
      'httpCode' => $httpCode,
    ];
  }

  /**
   * Ambil proxy dari environment (HTTPS_PROXY / HTTP_PROXY) jika diset.
   *
   * @return string|null
   */
  protected function getProxy(): ?string
  {
    return getenv('HTTPS_PROXY')
      ?: getenv('https_proxy')
      ?: getenv('HTTP_PROXY')
      ?: getenv('http_proxy')
      ?: null;
  }

  /**
   * Get payment instructions for a specific payment method
   *
   * @param string $code Payment method code (e.g., 'BRIVA', 'MANDIRIVA')
   * @return array Payment instructions
   */
  public function getPaymentInstructions(string $code): array
  {
    $baseUrl = rtrim(config('tripay.base_url'), '/');
    $url = $baseUrl . '/payment/instruction?code=' . urlencode($code);

    $result = $this->httpRequest($url);

    if ($result['errno']) {
      $message = $result['error'] . ' (errno ' . $result['errno'] . ')';
      Log::error('Tripay Payment Instruction Error', [
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
      ]);
      return [
        'success' => false,
        'message' => $message,
        'data' => null
      ];
    }

    $decoded = json_decode($result['body'], true);

    if (!($decoded['success'] ?? false)) {
      Log::warning('Tripay Instruction Response Error', [
        'http_code' => $result['httpCode'],
        'response' => $result['body'],
      ]);
    }

    return $decoded ?: ['success' => false, 'message' => 'Invalid response from Tripay', 'data' => null];
  }


  /**
   * Get transaction details by reference
   *
   * @param string $reference Merchant reference
   * @return array Transaction details
   */
  public function getTransactionDetails(string $reference): array
  {
    $baseUrl = rtrim(config('tripay.base_url'), '/');
    $url = $baseUrl . '/transaction/detail?reference=' . urlencode($reference);

    $result = $this->httpRequest($url);

    if ($result['errno']) {
      $message = $result['error'] . ' (errno ' . $result['errno'] . ')';
      Log::error('Tripay Transaction Detail Error', [
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
      ]);
      return [
        'success' => false,
        'message' => $message,
        'data' => null
      ];
    }

    $decoded = json_decode($result['body'], true);

    if (!($decoded['success'] ?? false)) {
      Log::warning('Tripay Transaction Detail Failed', [
        'http_code' => $result['httpCode'],
        'response' => $result['body'],
      ]);
    }

    return $decoded ?: ['success' => false, 'message' => 'Invalid response from Tripay', 'data' => null];
  }

  /**
   * Ambil daftar transaksi merchant dari API Tripay (GET /merchant/transactions).
   *
   * @param array $params Parameter filter opsional: page, per_page (maks 50), sort, reference, merchant_ref, method, status
   * @param bool $forceRefresh Lewati cache 30 detik bila true
   * @return array{success: bool, message: string, data: array, pagination: ?array, http_code: int}
   */
  public function getMerchantTransactions(array $params = [], bool $forceRefresh = false): array
  {
    $this->lastError = null;

    $query = [
      'page' => max(1, (int) ($params['page'] ?? 1)),
      'per_page' => min(50, max(1, (int) ($params['per_page'] ?? 25))),
      'sort' => in_array(strtolower((string) ($params['sort'] ?? 'desc')), ['asc', 'desc'], true)
        ? strtolower((string) ($params['sort'] ?? 'desc'))
        : 'desc',
    ];

    $reference = trim((string) ($params['reference'] ?? ''));
    if ($reference !== '') {
      $query['reference'] = $reference;
    }

    $merchantRef = trim((string) ($params['merchant_ref'] ?? ''));
    if ($merchantRef !== '') {
      $query['merchant_ref'] = $merchantRef;
    }

    $method = strtoupper(trim((string) ($params['method'] ?? '')));
    if ($method !== '') {
      $query['method'] = $method;
    }

    $status = strtoupper(trim((string) ($params['status'] ?? '')));
    if (in_array($status, ['UNPAID', 'PAID', 'EXPIRED', 'FAILED', 'REFUND'], true)) {
      $query['status'] = $status;
    }

    $cacheKey = 'tripay_merchant_tx_' . config('tripay.merchant_code') . '_' . md5(json_encode($query));

    if (!$forceRefresh) {
      $cached = Cache::get($cacheKey);
      if (is_array($cached) && ($cached['success'] ?? false)) {
        return $cached;
      }
    }

    $baseUrl = rtrim((string) config('tripay.base_url'), '/');
    $url = $baseUrl . '/merchant/transactions?' . http_build_query($query);

    $result = $this->httpRequest($url);

    if ($result['errno']) {
      $message = $result['error'] . ' (errno ' . $result['errno'] . ')';
      $this->lastError = $message;
      Log::error('Tripay Merchant Transactions Error', [
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
        'query' => $query,
      ]);

      return [
        'success' => false,
        'message' => 'Gagal terhubung ke server Tripay: ' . $message,
        'data' => [],
        'pagination' => null,
        'http_code' => $result['httpCode'],
      ];
    }

    $decoded = json_decode($result['body'], true);

    if (!is_array($decoded) || !($decoded['success'] ?? false)) {
      $message = is_array($decoded) && !empty($decoded['message'])
        ? $decoded['message']
        : 'Respon tidak valid dari API Tripay (HTTP ' . $result['httpCode'] . ')';
      $this->lastError = $message;
      Log::warning('Tripay Merchant Transactions Failed', [
        'http_code' => $result['httpCode'],
        'query' => $query,
        'response' => $result['body'],
      ]);

      return [
        'success' => false,
        'message' => $message,
        'data' => [],
        'pagination' => null,
        'http_code' => $result['httpCode'],
      ];
    }

    $payload = [
      'success' => true,
      'message' => (string) ($decoded['message'] ?? 'Success'),
      'data' => is_array($decoded['data'] ?? null) ? $decoded['data'] : [],
      'pagination' => is_array($decoded['pagination'] ?? null) ? $decoded['pagination'] : null,
      'http_code' => $result['httpCode'],
    ];

    Cache::put($cacheKey, $payload, now()->addSeconds(30));

    return $payload;
  }


  public function getPaymentChannels(): array
  {
    $cacheKey = 'tripay_payment_channels_' . config('tripay.merchant_code');

    $cached = Cache::get($cacheKey);
    if (is_array($cached)) {
      return $cached;
    }

    $baseUrl = rtrim(config('tripay.base_url'), '/');
    $url = $baseUrl . '/merchant/payment-channel';

    $result = $this->httpRequest($url);

    if ($result['errno']) {
      $this->lastError = $result['error'] . ' (errno ' . $result['errno'] . ')';
      Log::error('Tripay Payment Channel Error', [
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
      ]);

      // Fallback ke cache lama (stale) supaya halaman tidak kosong saat Tripay tidak terjangkau
      $stale = Cache::get($cacheKey);
      if (is_array($stale)) {
        return $stale;
      }

      return [];
    }

    $decoded = json_decode($result['body'], true);

    if (($decoded['success'] ?? false) && isset($decoded['data'])) {
      $channels = $decoded['data'];
      Cache::put($cacheKey, $channels, now()->addMinutes(5));
      return $channels;
    }

    $this->lastError = ($decoded['message'] ?? 'Unexpected response from Tripay') . ' (HTTP ' . $result['httpCode'] . ')';
    Log::warning('Tripay Payment Channel Unexpected Response', [
      'http_code' => $result['httpCode'],
      'response' => $result['body'],
    ]);

    $stale = Cache::get($cacheKey);
    if (is_array($stale)) {
      return $stale;
    }

    return [];
  }


  public function createTransaction($invoice, $method): array
  {
    $apiKey = config('tripay.api_key');
    $privateKey = config('tripay.private_key');
    $merchantCode = config('tripay.merchant_code');
    $baseUrl = rtrim(config('tripay.base_url'), '/');

    // ✅ FIX: Generate merchant_ref once and save to database for consistency
    if (!$invoice->merchant_ref) {
      $merchantRef = 'INV-' . $invoice->id . '-' . $invoice->customer_id;
      $invoice->merchant_ref = $merchantRef;
      $invoice->save();

      \Log::info('Generated new merchant_ref', [
        'invoice_id' => $invoice->id,
        'merchant_ref' => $merchantRef
      ]);
    } else {
      $merchantRef = $invoice->merchant_ref;

      \Log::info('Using existing merchant_ref', [
        'invoice_id' => $invoice->id,
        'merchant_ref' => $merchantRef
      ]);
    }

    $customer = [
      'name' => $invoice->customer->nama_customer,
      'email' => $invoice->customer->email ?? 'customer@example.com',
      'phone' => $invoice->customer->no_hp ?? $invoice->customer->no_telp ?? '08123456789',
    ];

    // Jika Ada Saldo & Diskon
    $tagihan = (float) $invoice->tagihan;
    $diskonPersen = (float) ($invoice->diskon_persen ?? 0);
    $diskonNominal = (float) ($invoice->diskon_nominal ?? 0);
    $tagihanSetelahDiskon = max($tagihan - $diskonNominal, 0);
    $tambahan = $invoice->tambahan ?? 0;
    $saldo = $invoice->saldo ?? 0;
    $tunggakan = $invoice->tunggakan ?? 0;

    $items = [];

    // Item utama (pakai nominal setelah diskon agar sum(order_items) tetap sama dengan amount Tripay)
    $diskonLabel = $diskonNominal > 0
      ? ' (Diskon ' . rtrim(rtrim(number_format($diskonPersen, 2, '.', ''), '0'), '.') . '%)'
      : '';
    $items[] = [
      'name' => 'Tagihan Internet - ' . date('F Y') . $diskonLabel,
      'price' => $tagihanSetelahDiskon,
      'quantity' => 1,
      'subtotal' => $tagihanSetelahDiskon,
    ];

    // Tambahan jika ada
    if ($tambahan > 0) {
      $items[] = [
        'name' => 'Tambahan Panjang Kabel',
        'price' => $tambahan,
        'quantity' => 1,
        'subtotal' => $tambahan,
      ];
    }

    // Tunggakan jika ada
    if ($tunggakan > 0) {
      $items[] = [
        'name' => 'Tunggakan Bulan Sebelumnya',
        'price' => $tunggakan,
        'quantity' => 1,
        'subtotal' => $tunggakan,
      ];
    }

    // Hitung total dari item, lalu dikurangi saldo
    $itemsTotal = array_sum(array_column($items, 'subtotal'));
    $totalAmount = max($itemsTotal - $saldo, 0);

    $signature = hash_hmac('sha256', $merchantCode . $merchantRef . $totalAmount, $privateKey);

    $payload = [
      'method' => $method,
      'merchant_ref' => $invoice->merchant_ref ?? $merchantRef,
      'amount' => $totalAmount,
      'customer_name' => $customer['name'],
      'customer_email' => $customer['email'],
      'customer_phone' => $customer['phone'],
      'order_items' => $items,
      'callback_url' => url('/payment/callback'),
      'return_url' => url('/payment/invoice/' . encrypt($invoice->customer_id) . '?invoice_id=' . $invoice->id),
      'expired_time' => time() + (24 * 60 * 60),
      'signature' => $signature,
    ];

    \Log::info('Tripay transaction payload', ['payload' => $payload]);

    $result = $this->httpRequest($baseUrl . '/transaction/create', [
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => http_build_query($payload),
    ]);

    if ($result['errno']) {
      $message = $result['error'] . ' (errno ' . $result['errno'] . ')';
      Log::error('Error creating Tripay transaction', [
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
      ]);
      return ['success' => false, 'message' => $message];
    }

    $decoded = json_decode($result['body'], true);
    \Log::info('Tripay transaction response', ['response' => $decoded]);

    if ($decoded['success'] ?? false) {
      try {
        $invoice->update([
          'reference' => $decoded['data']['reference'] ?? null,
          'merchant_ref' => $merchantRef,
          'metode_bayar' => $method,
        ]);
        $finalMerchantRef = $invoice->fresh()->merchant_ref;
        \Log::info('Invoice updated with Tripay reference', [
          'invoice_id' => $invoice->id,
          'reference' => $invoice->reference,
          'merchant_ref' => $finalMerchantRef,
          'metode_bayar' => $method,
        ]);
      } catch (\Exception $e) {
        \Log::error('Failed to update invoice', [
          'invoice_id' => $invoice->id,
          'error' => $e->getMessage(),
        ]);
      }
    }

    return $decoded;
  }

  /**
   * Membuat transaksi Tripay gabungan (InvoiceBundle) untuk beberapa invoice sekaligus.
   */
  public function createBundleTransaction(
    InvoiceBundle $bundle,
    \Illuminate\Support\Collection $unpaidInvoices,
    string $method
  ): array {
    $apiKey = config('tripay.api_key');
    $privateKey = config('tripay.private_key');
    $merchantCode = config('tripay.merchant_code');
    $baseUrl = rtrim((string) config('tripay.base_url'), '/');

    $bundle->loadMissing('customer');
    $customerModel = $bundle->customer;

    $merchantRef = trim((string) ($bundle->merchant_ref ?? ''));
    if ($merchantRef === '') {
      $merchantRef = 'BND-' . $bundle->id . '-' . $bundle->customer_id;
      $bundle->merchant_ref = $merchantRef;
      $bundle->save();
    }

    $items = [];
    foreach ($unpaidInvoices as $inv) {
      $net = (int) round((float) $inv->net_tagihan);
      if ($net <= 0) {
        continue;
      }

      $periode = $inv->jatuh_tempo
        ? Carbon::parse($inv->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
        : ('#' . $inv->id);
      $diskonPersen = (float) ($inv->diskon_persen ?? 0);
      $diskonNominal = (float) ($inv->diskon_nominal ?? 0);
      $diskonLabel = $diskonNominal > 0
        ? ' (Diskon ' . rtrim(rtrim(number_format($diskonPersen, 2, '.', ''), '0'), '.') . '%)'
        : '';

      $items[] = [
        'name' => 'Tagihan Internet - ' . $periode . ' (#' . $inv->id . ')' . $diskonLabel,
        'price' => $net,
        'quantity' => 1,
        'subtotal' => $net,
      ];
    }

    $totalAmount = (int) array_sum(array_column($items, 'subtotal'));
    if ($totalAmount <= 0 || empty($items)) {
      return [
        'success' => false,
        'message' => 'Total tagihan gabungan adalah Rp 0 dan tidak memerlukan transaksi Tripay.',
      ];
    }

    $signature = hash_hmac('sha256', $merchantCode . $merchantRef . $totalAmount, $privateKey);

    $payload = [
      'method' => $method,
      'merchant_ref' => $merchantRef,
      'amount' => $totalAmount,
      'customer_name' => $customerModel->nama_customer ?? 'Pelanggan',
      'customer_email' => $customerModel->email ?? 'customer@example.com',
      'customer_phone' => $customerModel->no_hp ?? $customerModel->no_telp ?? '08123456789',
      'order_items' => $items,
      'callback_url' => url('/payment/callback'),
      'return_url' => url('/payment/bundle/' . $bundle->token),
      'expired_time' => time() + (24 * 60 * 60),
      'signature' => $signature,
    ];

    Log::info('Tripay bundle transaction payload', [
      'bundle_id' => $bundle->id,
      'merchant_ref' => $merchantRef,
      'amount' => $totalAmount,
      'items_count' => count($items),
    ]);

    $result = $this->httpRequest($baseUrl . '/transaction/create', [
      CURLOPT_POST => true,
      CURLOPT_POSTFIELDS => http_build_query($payload),
    ]);

    if ($result['errno']) {
      $message = $result['error'] . ' (errno ' . $result['errno'] . ')';
      Log::error('Error creating Tripay bundle transaction', [
        'bundle_id' => $bundle->id,
        'errno' => $result['errno'],
        'error' => $result['error'],
        'http_code' => $result['httpCode'],
      ]);
      return ['success' => false, 'message' => $message];
    }

    $decoded = json_decode($result['body'], true);

    if ($decoded['success'] ?? false) {
      $bundle->update([
        'reference' => $decoded['data']['reference'] ?? null,
        'merchant_ref' => $merchantRef,
        'metode_bayar' => $method,
        'total_amount' => $totalAmount,
      ]);
    }

    return is_array($decoded) ? $decoded : ['success' => false, 'message' => 'Respons Tripay tidak valid.'];
  }


  public static function replayPayment(array $data)
  {
    DB::beginTransaction();

    try {
      $reference = $data['reference'] ?? null;
      $merchantRef = $data['merchant_ref'] ?? null;
      $status = strtoupper($data['status'] ?? '');
      $metodeBayar = $data['payment_method'] ?? $data['payment_name'] ?? 'Tripay';

      // Ambil invoice berdasarkan merchant_ref
      $invoice = Invoice::where('merchant_ref', $merchantRef)
        ->orWhere('reference', $reference)
        ->first();

      if (!$invoice) {
        Log::warning('Invoice not found', $data);
        return ['success' => false, 'message' => 'Invoice tidak ditemukan'];
      }

      // Jika sudah lunas, skip
      if ($invoice->status_id == 8) {
        return ['success' => true, 'message' => 'Invoice sudah dibayar'];
      }

      if ($status === 'PAID') {
        // Update invoice
        $invoice->update([
          'status_id' => 8,
          'reference' => $reference ?? $invoice->reference,
          'metode_bayar' => $metodeBayar,
        ]);

        // Ambil customer
        $customer = Customer::with('paket')->find($invoice->customer_id);
        if (!$customer)
          throw new Exception('Customer tidak ditemukan');

        // Buka blokir jika diblokir
        if ($customer->status_id == 9) {
          try {
            $mikrotik = new MikrotikServices();
            $client = MikrotikServices::connect($customer->router);
            $mikrotik->removeActiveConnections($client, $customer->usersecret);
            $mikrotik->unblokUser($client, $customer->usersecret, $customer->paket->paket_name);

            $customer->update(['status_id' => 3]);
          } catch (Exception $e) {
            Log::error('Gagal buka blokir customer', ['error' => $e->getMessage()]);
          }
        }

        $totalBayar = max(
          (float) $invoice->tagihan
          - (float) ($invoice->diskon_nominal ?? 0)
          + (float) ($invoice->tambahan ?? 0)
          + (float) ($invoice->tunggakan ?? 0)
          - (float) ($invoice->saldo ?? 0),
          0
        );

        // Simpan pembayaran
        $pembayaran = Pembayaran::create([
          'invoice_id' => $invoice->id,
          'jumlah_bayar' => $totalBayar,
          'tanggal_bayar' => now(),
          'metode_bayar' => $metodeBayar,
          'keterangan' => 'Pembayaran via ' . $metodeBayar . ' untuk ' . $customer->nama_customer,
          'status_id' => 8,
        ]);

        // Simpan ke kas
        Kas::create([
          'tanggal_kas' => now(),
          'debit' => $totalBayar,
          'kas_id' => 1,
          'status_id' => 3,
          'keterangan' => 'Pembayaran langganan dari ' . $customer->nama_customer . ' via ' . $metodeBayar,
        ]);

        // Buat invoice bulan depan
        self::generateNextMonthInvoice($invoice, $customer);

        DB::commit();

        // Kirim WA notifikasi
        try {
          $pembayaran->load('invoice.customer');
          $chat = new ChatServices();
          $chat->pembayaranBerhasil($customer->no_hp, $pembayaran);
        } catch (Exception $e) {
          Log::error('Gagal kirim WA notifikasi', ['error' => $e->getMessage()]);
        }

        return ['success' => true, 'message' => 'Invoice berhasil dibayar'];
      }

      return ['success' => false, 'message' => 'Status bukan PAID'];
    } catch (Exception $e) {
      DB::rollBack();
      Log::error('Gagal proses payment', ['error' => $e->getMessage()]);
      return ['success' => false, 'message' => $e->getMessage()];
    }
  }

  protected static function generateNextMonthInvoice($invoice, $customer)
  {
    $jatuhTempo = $invoice->jatuh_tempo;
    if (!$jatuhTempo)
      return;

    $bulanDepan = \Carbon\Carbon::parse($jatuhTempo)->addMonthsNoOverflow(1);

    $sudahAda = Invoice::where('customer_id', $invoice->customer_id)
      ->whereMonth('jatuh_tempo', $bulanDepan->month)
      ->whereYear('jatuh_tempo', $bulanDepan->year)
      ->exists();

    if (!$sudahAda) {
      $nextTagihanPokok = (float) ($customer->paket->harga ?? 0);
      Invoice::create(array_merge([
        'customer_id' => $invoice->customer_id,
        'paket_id' => $customer->paket_id,
        'tagihan' => $nextTagihanPokok,
        'tambahan' => 0,
        'status_id' => 7,
        'jatuh_tempo' => $bulanDepan->copy()->endOfMonth()->setTime(23, 59, 59),
        'tanggal_blokir' => $bulanDepan->copy()->endOfMonth()->addDays(3),
        'metode_bayar' => $invoice->metode_bayar,
      ], Invoice::buildDiscountAttributes($customer, $nextTagihanPokok)));
    }
  }
}
