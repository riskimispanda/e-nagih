<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\Cache\LockTimeoutException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use App\Services\TripayServices;
use App\Models\Invoice;
use App\Models\InvoiceBundle;
use App\Models\Pembayaran;
use App\Models\Kas;
use App\Services\ChatServices;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Carbon;
use App\Services\MikrotikServices;

class TripayController extends Controller
{
  /**
   * Get payment instructions for a specific payment method
   *
   * @param string $code Payment method code
   * @return \Illuminate\Http\JsonResponse
   */
  public function getPaymentInstructions($code)
  {
    $tripay = new TripayServices();
    $instructions = $tripay->getPaymentInstructions($code);

    return response()->json($instructions);
  }

  public function getPaymentChannels()
  {
    $tripay = new TripayServices();
    $channels = $tripay->getPaymentChannels();

    return response()->json($channels);
  }

  public function showPaymentPage($id, Request $request)
  {
    $customerId = decrypt($id);

    // Check if specific invoice_id is requested via query parameter
    $requestedInvoiceId = $request->query('invoice_id');

    if ($requestedInvoiceId) {
      // Get specific invoice by ID and verify it belongs to this customer
      $invoice = Invoice::with(['customer', 'paket', 'status'])
        ->where('id', $requestedInvoiceId)
        ->where('customer_id', $customerId)
        ->first();

      // If invoice not found or doesn't belong to customer, fallback to latest
      if (!$invoice) {
        $invoice = Invoice::with(['customer', 'paket', 'status'])
          ->where('customer_id', $customerId)
          ->latest()
          ->first();
      }
    } else {
      // Default: Get the latest invoice
      $invoice = Invoice::with(['customer', 'paket', 'status'])
        ->where('customer_id', $customerId)
        ->latest()
        ->first();
    }

    // Get all invoices for this customer (all years for history modal)
    $invoiceAll = Invoice::with(['paket', 'status'])
      ->where('customer_id', $customerId)
      ->orderBy('jatuh_tempo', 'desc')
      ->get();

    $unpaidInvoices = $invoiceAll
      ->filter(fn ($inv) => (int) $inv->status_id !== 8)
      ->sortBy('jatuh_tempo')
      ->values();

    $isSingleMode = $request->query('mode') === 'single';
    $isTripayReturn = $request->filled('tripay_reference') || $request->filled('tripay_merchant_ref');
    $isViewingRequestedPaidInvoice = $requestedInvoiceId && $invoice && (int) $invoice->status_id === 8;

    if (!$isSingleMode && !$isTripayReturn && !$isViewingRequestedPaidInvoice && $unpaidInvoices->count() >= 2) {
      $unpaidIds = $unpaidInvoices->pluck('id')->all();
      $bundle = InvoiceBundle::findOrCreateForInvoices((int) $customerId, $unpaidIds, null);

      $bundleParams = ['token' => $bundle->token];
      if ($requestedInvoiceId) {
        $bundleParams['invoice_id'] = (int) $requestedInvoiceId;
      }

      return redirect()->route('payment.bundle.show', $bundleParams);
    }

    // Get payment channels
    $tripay = app(TripayServices::class);
    $channels = $tripay->getPaymentChannels();

    // Filter channels to only include the ones we want to display
    $allowedChannels = [
      'BRIVA',
      'BCAVA',
      'ALFAMART',
      'INDOMARET',
      'ALFAMIDI',
      'OVO',
      'QRIS',
      'QRIS2',
      'DANA',
      'SHOPEEPAY'
    ];

    $filteredChannels = array_filter($channels, function ($channel) use ($allowedChannels) {
      return in_array($channel['code'], $allowedChannels);
    });

    $activeTransaction = null;
    $tripayPaidPendingSync = false;
    if ($invoice && (int) $invoice->status_id !== 8 && !empty($invoice->reference)) {
      $resolvedTx = $this->resolveActiveTripayTransaction($tripay, $invoice, true);
      if ($resolvedTx) {
        if (($resolvedTx['status'] ?? '') === 'PAID') {
          $tripayPaidPendingSync = true;
        } elseif (($resolvedTx['status'] ?? '') === 'UNPAID') {
          $activeTransaction = $resolvedTx;
        }
      }
    }

    return view('/pelanggan/payment/invoice', [
      'invoice' => $invoice,
      'channels' => $filteredChannels,
      'invoiceAll' => $invoiceAll,
      'unpaidInvoices' => $unpaidInvoices,
      'channels_error' => $tripay->lastError ?: null,
      'activeTransaction' => $activeTransaction,
      'tripayPaidPendingSync' => $tripayPaidPendingSync,
    ]);
  }

  /**
   * Menggabungkan seluruh invoice belum dibayar milik pelanggan menjadi 1 tautan pembayaran bundle.
   */
  public function createCustomerBundle($id)
  {
    $customerId = decrypt($id);
    $unpaidIds = Invoice::where('customer_id', $customerId)
      ->where('status_id', '!=', 8)
      ->orderBy('jatuh_tempo', 'asc')
      ->pluck('id')
      ->all();

    if (count($unpaidIds) < 2) {
      return redirect()->route('payment.show', $id)
        ->with('info', 'Pelanggan hanya memiliki kurang dari 2 tagihan yang belum dibayar.');
    }

    $bundle = InvoiceBundle::findOrCreateForInvoices((int) $customerId, $unpaidIds, null);

    return redirect()->route('payment.bundle.show', $bundle->token);
  }

  /**
   * Sinkronisasi daftar invoice aktif pada bundle (Opsi A3: abaikan invoice yang sudah dibayar terpisah dan hitung ulang total).
   *
   * @return array{unpaidInvoices:\Illuminate\Support\Collection,paidInvoices:\Illuminate\Support\Collection,liveTotal:int,amountChanged:bool}
   */
  protected function syncBundleWithLiveInvoices(InvoiceBundle $bundle): array
  {
    $bundle->load(['customer', 'items.invoice.paket', 'items.invoice.status']);

    $memberInvoices = $bundle->items
      ->pluck('invoice')
      ->filter()
      ->sortBy('jatuh_tempo')
      ->values();

    $unpaidInvoices = $memberInvoices
      ->filter(fn (Invoice $inv) => (int) $inv->status_id !== 8)
      ->values();

    $paidInvoices = $memberInvoices
      ->filter(fn (Invoice $inv) => (int) $inv->status_id === 8)
      ->values();

    if ($unpaidInvoices->isEmpty()) {
      if ($bundle->status !== 'paid') {
        $bundle->status = 'paid';
        $bundle->paid_at = $bundle->paid_at ?? now();
        $bundle->save();
      }

      return [
        'unpaidInvoices' => $unpaidInvoices,
        'paidInvoices' => $paidInvoices,
        'liveTotal' => 0,
        'amountChanged' => false,
      ];
    }

    $liveTotal = (int) round($unpaidInvoices->sum(fn (Invoice $inv) => $inv->net_tagihan));
    $amountChanged = abs((float) $bundle->total_amount - $liveTotal) > 0.01;

    if ($amountChanged) {
      $oldReference = trim((string) ($bundle->reference ?? ''));
      $bundle->total_amount = $liveTotal;
      if ($oldReference !== '') {
        $bundle->reference = null;
      }
      $bundle->save();

      if ($oldReference !== '') {
        Cache::forget('tripay_active_tx_' . md5($oldReference));
      }
    }

    return [
      'unpaidInvoices' => $unpaidInvoices,
      'paidInvoices' => $paidInvoices,
      'liveTotal' => $liveTotal,
      'amountChanged' => $amountChanged,
    ];
  }

  /**
   * Menampilkan halaman pembayaran gabungan (multi-invoice dalam 1 link).
   */
  public function showBundlePaymentPage(string $token)
  {
    $bundle = InvoiceBundle::where('token', $token)->firstOrFail();
    $syncState = $this->syncBundleWithLiveInvoices($bundle);
    $unpaidInvoices = $syncState['unpaidInvoices'];
    $paidInvoices = $syncState['paidInvoices'];

    $tripay = app(TripayServices::class);
    $channels = $tripay->getPaymentChannels();
    $allowedChannels = [
      'BRIVA',
      'BCAVA',
      'ALFAMART',
      'INDOMARET',
      'ALFAMIDI',
      'OVO',
      'QRIS',
      'QRIS2',
      'DANA',
      'SHOPEEPAY',
    ];
    $filteredChannels = array_filter($channels, function ($channel) use ($allowedChannels) {
      return in_array($channel['code'], $allowedChannels);
    });

    $activeTransaction = null;
    $tripayPaidPendingSync = false;
    if ($unpaidInvoices->isNotEmpty() && !empty($bundle->reference)) {
      $resolvedTx = $this->resolveActiveTripayTransactionForReference(
        $tripay,
        (string) $bundle->reference,
        $bundle->metode_bayar,
        $bundle->merchant_ref,
        (int) $bundle->id,
        true
      );
      if ($resolvedTx) {
        if (($resolvedTx['status'] ?? '') === 'PAID') {
          $tripayPaidPendingSync = true;
        } elseif (($resolvedTx['status'] ?? '') === 'UNPAID') {
          $activeTransaction = $resolvedTx;
        }
      }
    }

    return view('pelanggan.payment.bundle', [
      'bundle' => $bundle,
      'customer' => $bundle->customer,
      'unpaidInvoices' => $unpaidInvoices,
      'paidInvoices' => $paidInvoices,
      'liveTotal' => $syncState['liveTotal'],
      'channels' => $filteredChannels,
      'channels_error' => $tripay->lastError ?: null,
      'activeTransaction' => $activeTransaction,
      'tripayPaidPendingSync' => $tripayPaidPendingSync,
    ]);
  }

  /**
   * Memproses checkout Tripay untuk pembayaran gabungan (bundle) dengan proteksi idempotensi lock & reuse VA aktif.
   */
  public function processBundlePayment(Request $request, string $token)
  {
    $request->validate([
      'payment_method' => 'required|string',
    ]);

    $bundle = InvoiceBundle::where('token', $token)->firstOrFail();
    $paymentMethod = strtoupper(trim((string) $request->payment_method));
    $tripay = app(TripayServices::class);
    $lockKey = 'tripay_create_tx_bundle_' . $bundle->id;

    $executeBundlePayment = function () use ($bundle, $paymentMethod, $tripay) {
      $bundle->refresh();
      $syncState = $this->syncBundleWithLiveInvoices($bundle);
      $unpaidInvoices = $syncState['unpaidInvoices'];
      $liveTotal = $syncState['liveTotal'];

      if ($unpaidInvoices->isEmpty()) {
        return redirect()->back()->with('info', 'Semua tagihan dalam tautan pembayaran gabungan ini sudah lunas.');
      }

      if ($liveTotal <= 0) {
        return redirect()->back()->with(
          'info',
          'Total tagihan Rp 0 (diskon 100%). Tidak perlu pembayaran melalui Tripay; silakan hubungi admin untuk konfirmasi pelunasan.'
        );
      }

      $previousReference = trim((string) ($bundle->reference ?? ''));
      if ($previousReference !== '') {
        $activeTx = $this->resolveActiveTripayTransactionForReference(
          $tripay,
          $previousReference,
          $bundle->metode_bayar,
          $bundle->merchant_ref,
          (int) $bundle->id,
          false
        );

        if ($activeTx && ($activeTx['status'] ?? '') === 'PAID') {
          return redirect()->back()->with(
            'info',
            'Pembayaran gabungan untuk tagihan ini sudah diterima oleh Tripay dan sedang diproses otomatis. Mohon muat ulang halaman beberapa saat lagi.'
          );
        }

        if (
          $activeTx
          && ($activeTx['status'] ?? '') === 'UNPAID'
          && ($activeTx['payment_method'] ?? '') === $paymentMethod
          && !empty($activeTx['checkout_url'])
        ) {
          session([
            'last_transaction_reference' => $activeTx['reference'],
            'last_transaction_data' => $activeTx['raw'] ?? $activeTx,
          ]);

          return redirect($activeTx['checkout_url']);
        }

        Cache::forget('tripay_active_tx_' . md5($previousReference));
      }

      $transaction = $tripay->createBundleTransaction($bundle, $unpaidInvoices, $paymentMethod);

      if (isset($transaction['success']) && $transaction['success'] && isset($transaction['data'])) {
        $newReference = (string) ($transaction['data']['reference'] ?? '');
        if ($newReference !== '') {
          Cache::forget('tripay_active_tx_' . md5($newReference));
        }

        session([
          'last_transaction_reference' => $newReference,
          'last_transaction_data' => $transaction['data'],
        ]);

        if (!empty($transaction['data']['checkout_url'])) {
          return redirect($transaction['data']['checkout_url']);
        }
      }

      $errorMessage = isset($transaction['message'])
        ? 'Error: ' . $transaction['message']
        : 'Terjadi kesalahan saat memproses pembayaran gabungan. Silakan coba lagi.';

      return redirect()->back()->with('error', $errorMessage);
    };

    try {
      return Cache::lock($lockKey, 25)->block(12, $executeBundlePayment);
    } catch (LockTimeoutException $e) {
      Log::warning('Tripay bundle payment lock timeout', [
        'bundle_id' => $bundle->id,
        'token' => $token,
        'payment_method' => $paymentMethod,
      ]);

      return redirect()->back()->with(
        'info',
        'Permintaan pembayaran gabungan masih sedang diproses. Mohon tunggu beberapa detik lalu muat ulang halaman.'
      );
    }
  }

  /**
   * Cek status transaksi Tripay aktif untuk sebuah invoice agar mencegah pembuatan transaksi duplikat.
   *
   * @return array<string, mixed>|null
   */
  protected function resolveActiveTripayTransaction(TripayServices $tripay, Invoice $invoice, bool $useCache = true): ?array
  {
    $reference = trim((string) ($invoice->reference ?? ''));
    if ($reference === '') {
      return null;
    }

    return $this->resolveActiveTripayTransactionForReference(
      $tripay,
      $reference,
      $invoice->metode_bayar,
      $invoice->merchant_ref,
      (int) $invoice->id,
      $useCache
    );
  }

  /**
   * Shared helper untuk mengecek status transaksi Tripay aktif berdasarkan reference (single invoice maupun bundle).
   *
   * @return array<string, mixed>|null
   */
  protected function resolveActiveTripayTransactionForReference(
    TripayServices $tripay,
    string $reference,
    ?string $defaultMethod,
    ?string $defaultMerchantRef,
    int $contextId,
    bool $useCache = true
  ): ?array {
    $reference = trim($reference);
    if ($reference === '') {
      return null;
    }

    $cacheKey = 'tripay_active_tx_' . md5($reference);
    if ($useCache) {
      $cached = Cache::get($cacheKey);
      if (is_array($cached)) {
        return ($cached['_none'] ?? false) ? null : $cached;
      }
    }

    try {
      $details = $tripay->getTransactionDetails($reference);
    } catch (\Throwable $e) {
      Log::warning('Gagal memeriksa transaksi Tripay aktif', [
        'context_id' => $contextId,
        'reference' => $reference,
        'error' => $e->getMessage(),
      ]);
      return null;
    }

    if (!($details['success'] ?? false) || empty($details['data']) || !is_array($details['data'])) {
      return null;
    }

    $data = $details['data'];
    $status = strtoupper((string) ($data['status'] ?? ''));

    if ($status === 'PAID') {
      $result = [
        'status' => 'PAID',
        'reference' => (string) ($data['reference'] ?? $reference),
        'payment_method' => strtoupper((string) ($data['payment_method'] ?? $defaultMethod ?? '')),
        'payment_name' => (string) ($data['payment_name'] ?? $data['payment_method'] ?? $defaultMethod ?? 'Tripay'),
      ];
      Cache::put($cacheKey, $result, now()->addSeconds(20));
      return $result;
    }

    $expiredTime = !empty($data['expired_time']) ? (int) $data['expired_time'] : null;
    $checkoutUrl = (string) ($data['checkout_url'] ?? '');
    $isStillValid = $expiredTime === null || $expiredTime > (time() + 60);

    if ($status === 'UNPAID' && $isStillValid && $checkoutUrl !== '') {
      $result = [
        'status' => 'UNPAID',
        'reference' => (string) ($data['reference'] ?? $reference),
        'merchant_ref' => (string) ($data['merchant_ref'] ?? $defaultMerchantRef ?? ''),
        'payment_method' => strtoupper((string) ($data['payment_method'] ?? $defaultMethod ?? '')),
        'payment_name' => (string) ($data['payment_name'] ?? $data['payment_method'] ?? $defaultMethod ?? 'Tripay'),
        'pay_code' => $data['pay_code'] ?? null,
        'amount' => (float) ($data['amount'] ?? 0),
        'checkout_url' => $checkoutUrl,
        'expired_time' => $expiredTime,
        'expired_at_label' => $expiredTime
          ? Carbon::createFromTimestamp($expiredTime)->timezone('Asia/Jakarta')->format('d M Y, H:i') . ' WIB'
          : null,
        'raw' => $data,
      ];
      Cache::put($cacheKey, $result, now()->addSeconds(20));
      return $result;
    }

    Cache::put($cacheKey, ['_none' => true], now()->addSeconds(20));
    return null;
  }

  /**
   * Show payment detail page
   *
   * @param string $reference Transaction reference
   * @return \Illuminate\View\View
   */
  public function showPaymentDetail($reference)
  {
    try {
      // Find the invoice by reference
      $invoice = Invoice::with(['customer', 'paket', 'status'])
        ->where('reference', $reference)
        ->firstOrFail();

      // Try to get transaction details from Tripay API
      $transaction = null;
      try {
        $tripay = new TripayServices();
        $transactionDetails = $tripay->getTransactionDetails($reference);

        if (isset($transactionDetails['success']) && $transactionDetails['success']) {
          $transaction = $transactionDetails['data'];
        }
      } catch (\Exception $e) {
        Log::error('Error getting transaction details for payment detail page', [
          'reference' => $reference,
          'error' => $e->getMessage()
        ]);
      }

      // If no transaction from API, try to get from session
      if (!$transaction && session('last_transaction_data')) {
        $sessionData = session('last_transaction_data');
        if ($sessionData['reference'] === $reference) {
          $transaction = $sessionData;
        }
      }

      return view('pelanggan.payment.detial-payment', [
        'invoice' => $invoice,
        'transaction' => $transaction,
        'users' => auth()->user(),
        'roles' => auth()->user()->roles,
      ]);
    } catch (\Exception $e) {
      Log::error('Error in showPaymentDetail', [
        'reference' => $reference,
        'error' => $e->getMessage()
      ]);

      return redirect()->route('payment.show', 1)->with('error', 'Transaksi tidak ditemukan atau telah kedaluwarsa.');
    }
  }

  /**
   * Process payment for an invoice - Create transaction and redirect to payment detail
   *
   * @param Request $request
   * @param int $id Encrypted Customer ID
   * @return \Illuminate\Http\RedirectResponse
   */
  public function processPayment(Request $request, $id)
  {
    $customerId = decrypt($id);

    // Validate the request
    $request->validate([
      'payment_method' => 'required|string',
    ]);

    try {
      // ✅ FIX: Check if specific invoice_id is requested via query parameter
      $requestedInvoiceId = $request->query('invoice_id');

      if ($requestedInvoiceId) {
        // Get specific invoice by ID and verify it belongs to this customer
        $invoice = Invoice::where('id', $requestedInvoiceId)
          ->where('customer_id', $customerId)
          ->first();

        // If invoice not found or doesn't belong to customer, return error
        if (!$invoice) {
          Log::warning('Invoice not found or unauthorized access', [
            'requested_invoice_id' => $requestedInvoiceId,
            'customer_id' => $customerId
          ]);
          return redirect()->back()->with('error', 'Invoice tidak ditemukan atau tidak valid.');
        }
      } else {
        // Default: Get the latest invoice
        $invoice = Invoice::where('customer_id', $customerId)->latest()->first();
      }

      if (!$invoice) {
        return redirect()->back()->with('error', 'Invoice tidak ditemukan.');
      }

      // Check if invoice is already paid before acquiring lock
      if ((int) $invoice->status_id === 8) {
        return redirect()->back()->with('info', 'Invoice ini sudah dibayar.');
      }

      $paymentMethod = strtoupper(trim((string) $request->payment_method));
      $tripay = app(TripayServices::class);
      $lockKey = 'tripay_create_tx_invoice_' . $invoice->id;

      $executePayment = function () use ($invoice, $customerId, $paymentMethod, $tripay, $id) {
        $invoice->refresh();

        if ((int) $invoice->status_id === 8) {
          return redirect()->back()->with('info', 'Invoice ini sudah dibayar.');
        }

        // Opsi 1: Cek transaksi Tripay aktif dari reference sebelumnya agar tidak membuat transaksi ganda
        $previousReference = trim((string) ($invoice->reference ?? ''));
        if ($previousReference !== '') {
          $activeTx = $this->resolveActiveTripayTransaction($tripay, $invoice, false);

          if ($activeTx && ($activeTx['status'] ?? '') === 'PAID') {
            Log::info('Prevented duplicate Tripay transaction because previous reference is already PAID', [
              'invoice_id' => $invoice->id,
              'customer_id' => $customerId,
              'reference' => $activeTx['reference'] ?? $previousReference,
            ]);
            return redirect()->back()->with(
              'info',
              'Pembayaran untuk tagihan ini sudah diterima oleh Tripay dan sedang diproses otomatis. Mohon muat ulang halaman beberapa saat lagi.'
            );
          }

          if (
            $activeTx
            && ($activeTx['status'] ?? '') === 'UNPAID'
            && ($activeTx['payment_method'] ?? '') === $paymentMethod
            && !empty($activeTx['checkout_url'])
          ) {
            Log::info('Reusing active UNPAID Tripay transaction for same payment method', [
              'invoice_id' => $invoice->id,
              'customer_id' => $customerId,
              'reference' => $activeTx['reference'],
              'payment_method' => $paymentMethod,
            ]);

            session([
              'last_transaction_reference' => $activeTx['reference'],
              'last_transaction_data' => $activeTx['raw'] ?? $activeTx,
            ]);

            return redirect($activeTx['checkout_url']);
          }

          // Pelanggan memilih metode berbeda atau transaksi lama sudah kedaluwarsa -> bersihkan cache lama
          Cache::forget('tripay_active_tx_' . md5($previousReference));
        }

        if ($invoice->net_tagihan <= 0) {
          return redirect()->back()->with(
            'info',
            'Total tagihan Rp 0 (diskon 100%). Tidak perlu pembayaran melalui Tripay; silakan hubungi admin untuk konfirmasi pelunasan.'
          );
        }

        Log::info('Payment attempt', [
          'invoice_id' => $invoice->id,
          'customer_id' => $customerId,
          'payment_method' => $paymentMethod,
          'amount' => $invoice->net_tagihan,
        ]);

        // Create transaction in Tripay
        $transaction = $tripay->createTransaction($invoice, $paymentMethod);

        // Check if transaction was created successfully
        if (isset($transaction['success']) && $transaction['success'] && isset($transaction['data'])) {
          $newReference = (string) ($transaction['data']['reference'] ?? '');
          $newMerchantRef = (string) ($transaction['data']['merchant_ref'] ?? $invoice->merchant_ref ?? '');

          session([
            'last_transaction_reference' => $newReference,
            'last_transaction_data' => $transaction['data']
          ]);

          // Pastikan reference dan merchant_ref tersimpan di invoice tanpa double-save berlebih
          if (
            $invoice->reference !== $newReference
            || ($newMerchantRef !== '' && $invoice->merchant_ref !== $newMerchantRef)
            || $invoice->metode_bayar !== $paymentMethod
          ) {
            $invoice->reference = $newReference;
            if ($newMerchantRef !== '') {
              $invoice->merchant_ref = $newMerchantRef;
            }
            $invoice->metode_bayar = $paymentMethod;
            $invoice->save();
          }

          if ($newReference !== '') {
            Cache::forget('tripay_active_tx_' . md5($newReference));
          }

          // Redirect directly to Tripay checkout URL for immediate payment processing
          if (isset($transaction['data']['checkout_url'])) {
            return redirect($transaction['data']['checkout_url']);
          }

          // Fallback: if no checkout_url, redirect to payment detail page
          return redirect()->route('payment.detail', $newReference)
            ->with('success', 'Transaksi berhasil dibuat. Silakan lanjutkan pembayaran.');
        }

        // Log the error
        Log::error('Payment processing error', [
          'invoice_id' => $id,
          'payment_method' => $paymentMethod,
          'response' => $transaction
        ]);

        // If there was an error, redirect back with error message
        $errorMessage = isset($transaction['message'])
          ? 'Error: ' . $transaction['message']
          : 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.';

        return redirect()->back()->with('error', $errorMessage);
      };

      try {
        return Cache::lock($lockKey, 25)->block(12, $executePayment);
      } catch (LockTimeoutException $e) {
        Log::warning('Tripay payment lock timeout for invoice', [
          'invoice_id' => $invoice->id,
          'customer_id' => $customerId,
          'payment_method' => $paymentMethod,
        ]);
        return redirect()->back()->with(
          'info',
          'Permintaan pembayaran Anda masih sedang diproses. Mohon tunggu beberapa detik lalu periksa kembali.'
        );
      }
    } catch (\Exception $e) {
      Log::error('Exception in payment processing', [
        'invoice_id' => $id,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);
      return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
    }
  }

  /**
   * Handle payment callback from Tripay
   *
   * @param Request $request
   * @return \Illuminate\Http\JsonResponse
   */
  public function paymentCallback(Request $request)
  {
    try {
      Log::info('Payment callback received', [
        'headers' => $request->headers->all(),
        'body' => $request->getContent(),
        'all' => $request->all(),
      ]);

      $isSandbox = env('APP_ENV') !== 'production';
      $callbackSignature = $request->header('X-Callback-Signature');
      $privateKey = config('tripay.private_key');

      $data = null;
      $invoiceId = null;
      $reference = null;
      $merchantRef = null;
      $paymentStatus = null;

      // === TEST MODE ===
      if ($request->has('test_mode')) {
        $data = (object) $request->all();
        $invoiceId = $request->input('invoice_id');
        $reference = $request->input('reference');
        $merchantRef = $request->input('merchant_ref');
        $paymentStatus = 'PAID';
      } else {
        $json = $request->getContent();

        if (empty($json)) {
          $data = (object) $request->all();
          $reference = $request->input('reference');
          $merchantRef = $request->input('merchant_ref');
          $paymentStatus = $request->input('status');
        } else {
          // ✅ Validasi Signature (hanya di production)
          if ($callbackSignature && !$isSandbox) {
            $signature = hash_hmac('sha256', $json, $privateKey);
            if ($signature !== $callbackSignature) {
              return response()->json(['success' => false, 'message' => 'Invalid signature'], 400);
            }
          }

          $data = json_decode($json);

          // ✅ Ambil data dari payload Tripay
          if (isset($data->payload)) {
            $reference = $data->payload->reference ?? null;
            $merchantRef = $data->payload->merchant_ref ?? null;
            $paymentStatus = $data->payload->status ?? null;
          } else {
            $reference = $data->reference ?? null;
            $merchantRef = $data->merchant_ref ?? null;
            $paymentStatus = $data->status ?? null;
          }
        }
      }

      // === Cari Invoice ===
      $invoice = null;
      if ($invoiceId) {
        $invoice = Invoice::find($invoiceId);
      }
      if (!$invoice && $merchantRef) {
        $invoice = Invoice::where('merchant_ref', $merchantRef)->first();
      }
      if (!$invoice && $reference) {
        $invoice = Invoice::where('reference', $reference)->first();
      }
      if (!$invoice && $merchantRef) {
        $parts = explode('-', $merchantRef);
        if (isset($parts[1]) && is_numeric($parts[1])) {
          $invoice = Invoice::find($parts[1]);
          if ($invoice) {
            if (!$invoice->reference && $reference) {
              $invoice->reference = $reference;
            }
            if (!$invoice->merchant_ref && $merchantRef) {
              $invoice->merchant_ref = $merchantRef;
            }
            $invoice->save();
          }
        }
      }

      if (!$invoice) {
        Log::warning('Invoice not found in callback', [
          'reference' => $reference,
          'merchantRef' => $merchantRef,
        ]);
        return response()->json([
          'success' => false,
          'message' => 'Invoice not found'
        ], 404);
      }

      // === Proses status pembayaran ===
      if (strtoupper($paymentStatus) === 'PAID') {
        if ($invoice->status_id == 8) {
          return response()->json(['success' => true, 'message' => 'Invoice already paid']);
        }

        $metodePembayaran = $data->payment_method ?? 'Tripay';
        $namaMetode = $data->payment_name ?? $metodePembayaran;

        // Tandai lunas
        $invoice->status_id = 8;
        $invoice->metode_bayar = $namaMetode;
        $invoice->reference = $reference ?? $invoice->reference;

        // ✅ update merchant_ref kalau belum ada
        if (!$invoice->merchant_ref && $merchantRef) {
          $invoice->merchant_ref = $merchantRef;
        }

        $invoice->save();

        Log::info('Invoice marked as paid via Tripay callback', [
          'invoice_id' => $invoice->id,
          'payment_status' => $paymentStatus,
          'amount' => $invoice->tagihan
        ]);

        // Simpan ke tabel pembayaran
        $pembayaran = Pembayaran::create([
          'invoice_id' => $invoice->id,
          'user_id' => $invoice->customer->user_id ?? null,
          'jumlah_bayar' => $invoice->tagihan,
          'tanggal_bayar' => now(),
          'metode_bayar' => $namaMetode,
          'keterangan' => 'Pembayaran otomatis via ' . $namaMetode,
          'status_id' => 8,
        ]);

        Log::info('Payment record created', [
          'payment_id' => $pembayaran->id,
          'invoice_id' => $invoice->id,
          'amount' => $invoice->tagihan
        ]);

        // Catat kas
        Kas::create([
          'debit' => $invoice->tagihan,
          'keterangan' => 'Pembayaran invoice #' . $invoice->id . ' oleh ' . ($invoice->customer->nama_customer ?? 'Pelanggan'),
          'tanggal_kas' => now(),
          'kas_id' => 1,
          'user_id' => $invoice->customer->user_id ?? null,
          'pembayaran_id' => $pembayaran->id,
          'status_id' => 3
        ]);

        // === Buat invoice baru bulan depan ===
        $tanggalJatuhTempoLama = \Carbon\Carbon::parse($invoice->jatuh_tempo);
        $tanggalAwal = $tanggalJatuhTempoLama->copy()->addMonthsNoOverflow()->startOfMonth();
        $tanggalJatuhTempo = $tanggalAwal->copy()->endOfMonth();

        $sudahAda = Invoice::where('customer_id', $invoice->customer_id)
          ->whereMonth('jatuh_tempo', $tanggalJatuhTempo->month)
          ->whereYear('jatuh_tempo', $tanggalJatuhTempo->year)
          ->exists();

        if (!$sudahAda) {
          $nextTagihanPokok = (float) ($invoice->customer->paket->harga ?? 0);
          Invoice::create(array_merge([
            'customer_id' => $invoice->customer_id,
            'paket_id' => $invoice->paket_id,
            'tagihan' => $nextTagihanPokok,
            'tambahan' => 0,
            'saldo' => 0,
            'status_id' => 7, // Belum bayar
            'created_at' => $tanggalAwal,
            'updated_at' => $tanggalAwal,
            'jatuh_tempo' => $tanggalJatuhTempo,
            'tanggal_blokir' => $tanggalJatuhTempo->copy()->addDays(3),
          ], \App\Models\Invoice::buildDiscountAttributes($invoice->customer, $nextTagihanPokok)));
        }

        return response()->json([
          'success' => true,
          'message' => 'Pembayaran berhasil dan invoice berikutnya dibuat',
          'data' => [
            'invoice_id' => $invoice->id,
            'payment_status' => $paymentStatus,
            'amount' => $invoice->tagihan
          ]
        ]);
      }

      return response()->json([
        'success' => false,
        'message' => 'Status pembayaran bukan PAID'
      ]);
    } catch (\Exception $e) {
      Log::error('Error in paymentCallback', ['error' => $e->getMessage()]);
      return response()->json([
        'success' => false,
        'message' => 'Internal Server Error'
      ], 500);
    }
  }



  /**
   * Show the callback tester form
   */
  public function showCallbackTester()
  {
    // Get all invoices for testing
    $invoices = Invoice::where('status_id', '!=', 8)->get();

    return view('payment.callback-tester', [
      'invoices' => $invoices,
      'callbackUrl' => route('payment.callback'),
      'users' => auth()->user(),
      'roles' => auth()->user()->roles,
    ]);
  }

  /**
   * Process the callback test
   */
  public function processCallbackTest(Request $request)
  {
    // dd($request->all());
    // Validate the request but don't use 'exists' validation to avoid table name issues
    $request->validate([
      'invoice_id' => 'required',
    ]);

    $invoice = Invoice::find($request->invoice_id);

    if (!$invoice) {
      return redirect()->back()->with('error', 'Invoice not found');
    }

    try {
      // Update the invoice status directly
      $invoice->status_id = 8; // Paid status
      $invoice->save();


      Log::info('Invoice marked as paid via test callback', ['invoice_id' => $invoice->id]);

      // Check if the request is coming from the invoice page
      $referer = request()->headers->get('referer');
      if (strpos($referer, 'payment/invoice') !== false) {
        // If coming from invoice page, redirect to the same page to show updated status
        return redirect()->route('payment.show', $invoice->id)->with('success', 'Pembayaran berhasil! Invoice #' . $invoice->id . ' telah ditandai sebagai lunas.');
      }

      // Otherwise, redirect back to the callback tester page
      return redirect()->back()->with('success', 'Callback test successful! Invoice #' . $invoice->id . ' marked as paid.');
    } catch (\Exception $e) {
      Log::error('Error in callback test', ['error' => $e->getMessage()]);
      return redirect()->back()->with('error', 'Callback test failed: ' . $e->getMessage());
    }
  }

  /**
   * Simulate sandbox payment completion
   * This method simulates what Tripay would send in a real callback
   */
  public function simulateSandboxPayment($invoiceId)
  {
    try {
      $invoice = Invoice::find($invoiceId);

      if (!$invoice) {
        Log::error('Invoice not found for sandbox simulation', ['invoice_id' => $invoiceId]);
        return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
      }

      // Ensure invoice has reference and merchant_ref
      if (!$invoice->reference) {
        $invoice->reference = 'SANDBOX-' . $invoice->id . '-' . time();
      }
      if (!$invoice->merchant_ref) {
        $invoice->merchant_ref = 'INV-' . $invoice->id . '-' . time();
      }
      $invoice->save();

      // Create a simulated Tripay callback payload that matches real Tripay format
      $simulatedPayload = [
        'reference' => $invoice->reference,
        'merchant_ref' => $invoice->merchant_ref,
        'payment_method' => 'SANDBOX',
        'payment_method_code' => 'SANDBOX',
        'total_amount' => $invoice->tagihan,
        'fee_merchant' => 0,
        'fee_customer' => 0,
        'total_fee' => 0,
        'amount_received' => $invoice->tagihan,
        'is_closed_payment' => 1,
        'status' => 'PAID',
        'paid_at' => time(),
        'note' => 'Sandbox payment simulation',
        'test_mode' => true
      ];

      Log::info('Simulating sandbox payment', [
        'invoice_id' => $invoiceId,
        'reference' => $invoice->reference,
        'merchant_ref' => $invoice->merchant_ref,
        'amount' => $invoice->tagihan
      ]);

      // Create a request object with the simulated data
      $request = new \Illuminate\Http\Request();
      $request->merge($simulatedPayload);

      // Call the callback handler
      $response = $this->paymentCallback($request);

      return $response;
    } catch (\Exception $e) {
      Log::error('Error in sandbox payment simulation', [
        'invoice_id' => $invoiceId,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Simulation failed: ' . $e->getMessage(),
        'error_code' => 'SIMULATION_ERROR'
      ], 500);
    }
  }

  /**
   * Simulate payment by reference (for testing payment detail page)
   */
  public function simulatePaymentByReference($reference)
  {
    try {
      $invoice = Invoice::where('reference', $reference)->first();

      if (!$invoice) {
        Log::error('Invoice not found for reference simulation', ['reference' => $reference]);
        return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
      }

      return $this->simulateSandboxPayment($invoice->id);
    } catch (\Exception $e) {
      Log::error('Error in reference payment simulation', [
        'reference' => $reference,
        'error' => $e->getMessage()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Simulation failed: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Handle Tripay test callback specifically
   * This method is designed to work with Tripay's test callback feature
   */
  public function handleTripayTestCallback(Request $request)
  {
    try {
      Log::info('Tripay test callback received', [
        'all_data' => $request->all(),
        'headers' => $request->headers->all(),
        'body' => $request->getContent(),
        'method' => $request->method(),
        'url' => $request->url()
      ]);

      // Get data from request (Tripay test sends as form data)
      $reference = $request->input('reference');
      $merchantRef = $request->input('merchant_ref');
      $status = $request->input('status', 'PAID'); // Default to PAID for test
      $amount = $request->input('amount');

      if (!$reference && !$merchantRef) {
        Log::error('No reference or merchant_ref in test callback');
        return response()->json([
          'success' => false,
          'message' => 'Missing reference or merchant_ref'
        ], 400);
      }

      // Find invoice
      $invoice = null;

      if ($reference) {
        $invoice = Invoice::where('reference', $reference)->first();
        Log::info('Looking for invoice by reference', ['reference' => $reference, 'found' => $invoice ? 'yes' : 'no']);
      }

      if (!$invoice && $merchantRef) {
        $invoice = Invoice::where('merchant_ref', $merchantRef)->first();
        Log::info('Looking for invoice by merchant_ref', ['merchant_ref' => $merchantRef, 'found' => $invoice ? 'yes' : 'no']);
      }

      // Try to extract invoice ID from merchant_ref pattern
      if (!$invoice && $merchantRef) {
        $parts = explode('-', $merchantRef);
        if (isset($parts[1]) && is_numeric($parts[1])) {
          $extractedId = $parts[1];
          $invoice = Invoice::find($extractedId);
          Log::info('Extracted invoice ID from merchant_ref', [
            'merchant_ref' => $merchantRef,
            'extracted_id' => $extractedId,
            'found' => $invoice ? 'yes' : 'no'
          ]);
        }
      }

      if (!$invoice) {
        Log::error('Invoice not found in test callback', [
          'reference' => $reference,
          'merchant_ref' => $merchantRef
        ]);
        return response()->json([
          'success' => false,
          'message' => 'Invoice not found',
          'debug' => [
            'reference' => $reference,
            'merchant_ref' => $merchantRef
          ]
        ], 404);
      }

      // Update invoice status if payment is successful
      if ($status === 'PAID') {
        if ($invoice->status_id != 8) {
          $invoice->status_id = 8; // Mark as paid
          $invoice->save();

          Log::info('Invoice marked as paid via Tripay test callback', [
            'invoice_id' => $invoice->id,
            'reference' => $reference,
            'merchant_ref' => $merchantRef,
            'amount' => $amount
          ]);
        } else {
          Log::info('Invoice already paid', ['invoice_id' => $invoice->id]);
        }
      }

      return response()->json([
        'success' => true,
        'message' => 'Test callback processed successfully',
        'data' => [
          'invoice_id' => $invoice->id,
          'reference' => $reference,
          'merchant_ref' => $merchantRef,
          'status' => $status,
          'invoice_status' => $invoice->status_id == 8 ? 'paid' : 'pending'
        ]
      ]);

    } catch (\Exception $e) {
      Log::error('Error in Tripay test callback', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString(),
        'request_data' => $request->all()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Test callback failed: ' . $e->getMessage()
      ], 500);
    }
  }

  /**
   * Check payment status from Tripay API and update invoice accordingly
   */
  public function checkPaymentStatus($invoiceId)
  {
    try {
      $invoice = Invoice::find($invoiceId);

      if (!$invoice) {
        return response()->json(['success' => false, 'message' => 'Invoice not found'], 404);
      }

      if (!$invoice->reference) {
        return response()->json(['success' => false, 'message' => 'No Tripay reference found for this invoice'], 400);
      }

      // Get transaction details from Tripay
      $tripay = new TripayServices();
      $transactionDetails = $tripay->getTransactionDetails($invoice->reference);

      Log::info('Checking payment status from Tripay API', [
        'invoice_id' => $invoiceId,
        'reference' => $invoice->reference,
        'response' => $transactionDetails
      ]);

      if (isset($transactionDetails['success']) && $transactionDetails['success'] && isset($transactionDetails['data'])) {
        $tripayData = $transactionDetails['data'];
        $status = $tripayData['status'] ?? 'UNKNOWN';

        // Update invoice status based on Tripay status
        if ($status === 'PAID') {
          if ($invoice->status_id != 8) {
            $invoice->status_id = 8; // Paid status
            $invoice->save();

            Log::info('Invoice status updated to PAID from Tripay API check', [
              'invoice_id' => $invoiceId,
              'tripay_status' => $status
            ]);
          }

          return response()->json([
            'success' => true,
            'message' => 'Payment confirmed as PAID',
            'status' => 'PAID',
            'invoice_status' => 'paid'
          ]);
        } else {
          return response()->json([
            'success' => true,
            'message' => 'Payment status checked',
            'status' => $status,
            'invoice_status' => $invoice->status_id == 8 ? 'paid' : 'pending'
          ]);
        }
      } else {
        return response()->json([
          'success' => false,
          'message' => 'Failed to get transaction details from Tripay',
          'response' => $transactionDetails
        ], 400);
      }
    } catch (\Exception $e) {
      Log::error('Error checking payment status', [
        'invoice_id' => $invoiceId,
        'error' => $e->getMessage()
      ]);

      return response()->json([
        'success' => false,
        'message' => 'Error checking payment status: ' . $e->getMessage()
      ], 500);
    }
  }

  public function syncPayment(Request $request, $invoiceId)
  {
    $invoice = Invoice::with('customer', 'paket')->find($invoiceId);

    if (!$invoice) {
      return redirect()->back()->with('error', 'Merchant Ref atau Reference tidak match!!!');
    }

    $apiKey = config('tripay.api_key');
    $url = "https://tripay.co.id/api/transaction/detail?reference={$invoice->reference}";

    $client = new \GuzzleHttp\Client();

    try {
      $response = $client->get($url, [
        'headers' => [
          'Authorization' => "Bearer {$apiKey}",
          'Accept' => 'application/json',
        ],
      ]);

      $data = json_decode($response->getBody(), true);
      $trx = $data['data'] ?? null;
    } catch (\Exception $e) {
      return redirect()->back()->with('error', 'Gagal menghubungi Tripay: ' . $e->getMessage());
    }

    if (!$trx || empty($trx['status'])) {
      return redirect()->back()->with('error', 'Tidak bisa mendapatkan status transaksi dari Tripay');
    }
    // dd($trx);
    // Update reference jika berbeda
    if (
      $invoice->merchant_ref !== ($trx['merchant_ref'] ?? $invoice->merchant_ref) ||
      $invoice->reference !== ($trx['reference'] ?? $invoice->reference)
    ) {

      $invoice->merchant_ref = $trx['merchant_ref'] ?? $invoice->merchant_ref;
      $invoice->reference = $trx['reference'] ?? $invoice->reference;
      $invoice->save();

      Log::info('Invoice reference/merchant_ref diperbarui dari Tripay', [
        'invoice_id' => $invoice->id,
        'merchant_ref' => $invoice->merchant_ref,
        'reference' => $invoice->reference,
      ]);
    }

    $status = strtoupper($trx['status']);

    // Hanya proses jika pembayaran PAID
    if ($status === 'PAID' && $invoice->status_id != 8) {
      $invoice->update([
        'status_id' => 8,
        'metode_bayar' => $trx['payment_method'] ?? 'Tripay',
      ]);

      // Buat pembayaran
      $pembayaran = Pembayaran::create([
        'invoice_id' => $invoice->id,
        'status_id' => 8,
        'jumlah_bayar' => $trx['amount_received'] ?? 0,
        'metode_bayar' => $trx['payment_method'] ?? 'Tripay',
        'keterangan' => 'Pembayaran dari pelanggan: ' . $invoice->customer->nama_customer . ' Via ' . $trx['payment_method'],
        'tanggal_bayar' => !empty($trx['paid_at']) ? Carbon::createFromTimestamp($trx['paid_at']) : now(),
      ]);

      // Catat kas
      Kas::create([
        'debit' => $trx['amount_received'] ?? 0,
        'kas_id' => 1,
        'tanggal_kas' => !empty($trx['paid_at']) ? Carbon::createFromTimestamp($trx['paid_at']) : now(),
        'keterangan' => 'Pembayaran dari pelanggan: ' . $invoice->customer->nama_customer . ' Via ' . $trx['payment_method'],
        'status_id' => 3,
      ]);

      // Generate invoice bulan depan
      $jatuhTempo = $invoice->jatuh_tempo;
      if ($jatuhTempo) {
        $bulanDepan = Carbon::parse($jatuhTempo)->addMonthNoOverflow();

        $sudahAda = Invoice::where('customer_id', $invoice->customer_id)
          ->whereMonth('jatuh_tempo', $bulanDepan->month)
          ->whereYear('jatuh_tempo', $bulanDepan->year)
          ->exists();

        if (!$sudahAda) {
          $nextTagihanPokok = (float) ($invoice->paket->harga ?? 0);
          $nextInvoice = Invoice::create(array_merge([
            'customer_id' => $invoice->customer_id,
            'tagihan' => $nextTagihanPokok,
            'paket_id' => $invoice->customer->paket_id,
            'tambahan' => 0,
            'status_id' => 7, // Belum bayar
            'jatuh_tempo' => $bulanDepan->endOfMonth()->setTime(23, 59, 59),
            'tanggal_blokir' => $invoice->tanggal_blokir,
            'metode_bayar' => $invoice->metode_bayar,
          ], Invoice::buildDiscountAttributes($invoice->customer, $nextTagihanPokok)));

          Log::info('Invoice bulan depan dibuat', [
            'invoice_id' => $nextInvoice->id,
            'customer_id' => $invoice->customer_id,
          ]);
        }
      }

      // Unblock user jika masih terblokir
      if ($invoice->customer->status_id == 9) {
        try {
          $mikrotik = new MikrotikServices();
          $client = MikrotikServices::connect($invoice->customer->router);

          $mikrotik->removeActiveConnections($client, $invoice->customer->usersecret);
          $mikrotik->unblokUser($client, $invoice->customer->usersecret, $invoice->customer->paket->paket_name);

          $invoice->customer->update(['status_id' => 3]);

          Log::info('Customer berhasil di-unblock', ['customer_id' => $invoice->customer->id]);
        } catch (\Exception $e) {
          Log::error('Gagal unblock customer', [
            'customer_id' => $invoice->customer->id,
            'error' => $e->getMessage()
          ]);
        }
      }

      // Kirim WA notif
      try {
        $chat = new ChatServices();
        $chat->pembayaranBerhasil($invoice->customer->no_hp, $pembayaran);
      } catch (\Exception $e) {
        Log::error('Gagal kirim notifikasi WhatsApp', [
          'customer_id' => $invoice->customer->id,
          'error' => $e->getMessage()
        ]);
      }

      activity('payment')
        ->performedOn($invoice)
        ->log('Pembayaran berhasil disinkronisasi via button IPN Tripay oleh: ' . auth()->user()->name);

      return redirect()->back()->with('success', 'Invoice berhasil disinkronisasi dari Tripay');
    }

    return redirect()->back()->with('info', 'Status invoice sudah sesuai atau belum dibayar di Tripay');
  }
}
