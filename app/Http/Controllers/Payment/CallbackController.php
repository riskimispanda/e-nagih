<?php

namespace App\Http\Controllers\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\InvoiceBundle;
use Illuminate\Support\Facades\Response;
use App\Models\Pembayaran;
use App\Models\Kas;
use App\Models\Customer;
use App\Services\MikrotikServices;
use App\Services\ChatServices;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Exception;

class CallbackController extends Controller
{
  protected $privateKey;

  public function __construct()
  {
    $this->privateKey = config('tripay.private_key');
  }

  public function handle(Request $request)
  {
    Log::info('Callback Tripay diterima', [
      'payload' => $request->all(),
      'headers' => $request->headers->all()
    ]);

    try {
      $json = $request->getContent();
      $callbackSignature = $request->server('HTTP_X_CALLBACK_SIGNATURE');
      $event = $request->server('HTTP_X_CALLBACK_EVENT');

      // Validasi input
      if (empty($json) || empty($callbackSignature) || empty($event)) {
        return $this->jsonError('Missing required callback data');
      }

      // Validasi Signature
      $signature = hash_hmac('sha256', $json, $this->privateKey);

      if (!hash_equals($signature, (string) $callbackSignature)) {
        Log::warning('Invalid callback signature', [
          'expected' => $signature,
          'received' => $callbackSignature
        ]);
        return $this->jsonError('Invalid signature');
      }

      // Validasi Event
      if ($event !== 'payment_status') {
        return $this->jsonError('Unrecognized callback event, no action was taken');
      }

      // Decode JSON ke array
      $data = json_decode($json, true);
      if (json_last_error() !== JSON_ERROR_NONE) {
        Log::error('Invalid JSON from Tripay', [
          'json_error' => json_last_error_msg(),
          'raw_data' => $json
        ]);
        return $this->jsonError('Invalid JSON data sent by Tripay');
      }

      // Validasi field penting
      $payload = $data;

      if (!isset($payload['reference']) || !isset($payload['status'])) {
        Log::info('Missing required fields in callback data', ['payload' => $payload]);
        return $this->jsonError('Missing required fields in callback data');
      }

      $reference = (string) ($payload['reference'] ?? '');     // ID unik dari Tripay
      $merchantRef = (string) ($payload['merchant_ref'] ?? '');  // ID invoice lokal
      $status = strtoupper((string) $payload['status']);

      // Cek terlebih dahulu apakah callback ini milik transaksi gabungan (InvoiceBundle)
      $bundle = $this->findBundleForCallback($reference, $merchantRef);
      if ($bundle) {
        return $this->handleBundleCallback($bundle, $reference, $status, $data);
      }

      // Ambil invoice berdasarkan reference, merchant_ref, atau fallback pola INV-{id}-{customer_id}
      $invoice = null;
      if ($reference !== '') {
        $invoice = Invoice::where('reference', $reference)->first();
      }
      if (!$invoice && $merchantRef !== '') {
        $invoice = Invoice::where('merchant_ref', $merchantRef)->first();
      }
      if (!$invoice && $merchantRef !== '' && preg_match('/^INV-(\d+)-(\d+)$/i', $merchantRef, $matches)) {
        $invoice = Invoice::where('id', (int) $matches[1])
          ->where('customer_id', (int) $matches[2])
          ->first();
      }

      if (!$invoice) {
        Log::warning('Invoice not found', [
          'merchant_ref' => $merchantRef,
          'reference' => $reference,
          'Nama Customer' => $payload['customer_name'] ?? null,
        ]);
        return $this->jsonError('No invoice found: ' . $merchantRef);
      }

      // Cek cepat apakah sudah lunas sebelum memproses
      if ((int) $invoice->status_id === 8) {
        Log::info('Invoice already processed', ['reference' => $reference, 'invoice_id' => $invoice->id]);
        return Response::json(['success' => true, 'message' => 'Already processed']);
      }

      // Proses status pembayaran
      switch ($status) {
        case 'PAID':
          $processed = $this->handlePaid($invoice, (object) $data);
          if ($processed) {
            Log::info('Invoice marked as paid', ['reference' => $reference, 'Nama Customer' => $invoice->customer->nama_customer ?? null]);
          } else {
            Log::info('Invoice already processed under lock', ['reference' => $reference, 'invoice_id' => $invoice->id]);
          }
          break;

        case 'EXPIRED':
          if (empty($invoice->reference) || $invoice->reference === $reference) {
            $invoice->update(['status_id' => 7]);
            if ($reference !== '') {
              Cache::forget('tripay_active_tx_' . md5($reference));
            }
          }
          Log::info('Invoice expired', ['reference' => $reference, 'invoice_id' => $invoice->id]);
          break;

        case 'FAILED':
          if (empty($invoice->reference) || $invoice->reference === $reference) {
            $invoice->update(['status_id' => 10]);
            if ($reference !== '') {
              Cache::forget('tripay_active_tx_' . md5($reference));
            }
          }
          Log::info('Payment failed', ['reference' => $reference, 'invoice_id' => $invoice->id]);
          break;

        default:
          Log::warning('Unrecognized payment status', [
            'status' => $status,
            'reference' => $reference
          ]);
          return $this->jsonError('Unrecognized payment status');
      }

      Log::info('Tripay Callback Success', [
        'reference' => $reference,
        'status' => $status
      ]);

      return Response::json([
        'success' => true,
        'reference' => $reference
      ]);

    } catch (Exception $e) {
      Log::error('Callback processing error', [
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);
      return $this->jsonError('Internal server error');
    }
  }

  protected function jsonError(string $message)
  {
    return Response::json([
      'success' => false,
      'message' => $message,
    ], 400);
  }

  protected function handlePaid($invoice, $data): bool
  {
    try {
      DB::beginTransaction();

      // Kunci baris invoice agar callback paralel tidak mencatat pembayaran/kas ganda
      $lockedInvoice = Invoice::with('customer')->whereKey($invoice->id)->lockForUpdate()->first();
      if (!$lockedInvoice || (int) $lockedInvoice->status_id === 8 || Pembayaran::where('invoice_id', $lockedInvoice->id)->exists()) {
        DB::commit();
        return false;
      }

      $invoice = $lockedInvoice;
      $totalBayar = $invoice->net_tagihan;

      // Metode Bayar
      $metodeBayar = $data->payment_method
        ?? $data->payment_name
        ?? $invoice->metode_bayar
        ?? 'By Tripay';

      // Update status invoice menjadi lunas
      $oldReference = (string) ($invoice->reference ?? '');
      $newReference = (string) ($data->reference ?? $oldReference);
      $invoice->update([
        'status_id' => 8,
        'reference' => $newReference !== '' ? $newReference : $invoice->reference,
        'metode_bayar' => $metodeBayar
      ]);

      // Ambil data customer dengan eager loading
      $customer = Customer::with('paket')->find($invoice->customer_id);
      if (!$customer) {
        throw new Exception('Customer not found');
      }

      // Jika customer diblokir, buka blokir
      if ($customer->status_id == 9) {
        try {
          $mikrotik = new MikrotikServices();
          $client = MikrotikServices::connect($customer->router);
          $mikrotik->removeActiveConnections($client, $customer->usersecret);
          $mikrotik->unblokUser($client, $customer->usersecret, $customer->paket->paket_name);

          $customer->update(['status_id' => 3]);

          Log::info('Customer unblocked', ['customer_id' => $customer->id]);
        } catch (Exception $e) {
          Log::error('Failed to unblock customer', [
            'customer_id' => $customer->id,
            'error' => $e->getMessage()
          ]);
        }
      }

      // Simpan pembayaran
      $pembayaran = Pembayaran::create([
        'invoice_id' => $invoice->id,
        'jumlah_bayar' => $totalBayar,
        'tanggal_bayar' => now(),
        'metode_bayar' => $metodeBayar,
        'keterangan' => 'Pembayaran Paket Langganan Via ' . $metodeBayar . ' dari: ' . $customer->nama_customer,
        'status_id' => 8,
        'tipe_pembayaran' => 'reguler',
        'saldo' => $invoice->saldo
      ]);

      // Simpan ke kas
      Kas::create([
        'tanggal_kas' => now(),
        'debit' => $totalBayar,
        'kas_id' => 1,
        'status_id' => 3,
        'keterangan' => 'Pembayaran langganan dari ' . $customer->nama_customer . ' via ' . $metodeBayar,
        'pengeluaran_id' => null,
      ]);

      // Buat invoice bulan depan
      $this->generateNextMonthInvoice($invoice, $customer);

      activity('payment')
        ->performedOn($invoice)
        ->log('Pembayaran berhasil diproses untuk ' . $customer->nama_customer . ' sebesar Rp ' . number_format($totalBayar, 0, ',', '.') . ' via ' . $metodeBayar);

      DB::commit();

      if ($oldReference !== '') {
        Cache::forget('tripay_active_tx_' . md5($oldReference));
      }
      if ($newReference !== '' && $newReference !== $oldReference) {
        Cache::forget('tripay_active_tx_' . md5($newReference));
      }

      // Kirim notifikasi WhatsApp
      try {
        $pembayaran->load('invoice.customer');
        $chat = new ChatServices();
        $chat->pembayaranBerhasil($customer->no_hp, $pembayaran);
      } catch (Exception $e) {
        Log::error('Failed to send WhatsApp notification', [
          'customer_id' => $customer->id,
          'error' => $e->getMessage()
        ]);
      }

      Log::info('Payment processed successfully', [
        'invoice_id' => $invoice->id,
        'customer_id' => $customer->id,
        'amount' => $totalBayar
      ]);

      return true;

    } catch (Exception $e) {
      DB::rollback();
      Log::error('Payment processing failed', [
        'invoice_id' => $invoice->id,
        'error' => $e->getMessage(),
        'trace' => $e->getTraceAsString()
      ]);
      throw $e;
    }
  }

  protected function generateNextMonthInvoice($invoice, $customer)
  {
    $jatuhTempo = $invoice->jatuh_tempo;
    if (!$jatuhTempo) {
      Log::warning('No due date found in invoice', ['invoice_id' => $invoice->id]);
      return;
    }

    $bulanDepan = \Carbon\Carbon::parse($jatuhTempo)->addMonthsNoOverflow(1);

    $sudahAda = Invoice::where('customer_id', $invoice->customer_id)
      ->whereMonth('jatuh_tempo', $bulanDepan->month)
      ->whereYear('jatuh_tempo', $bulanDepan->year)
      ->exists();

    // Generate Merchant Reference
    $merchant = 'INV-' . $invoice->customer_id . '-' . time();

    if (!$sudahAda) {
      $nextTagihanPokok = (float) ($customer->paket->harga ?? 0);
      $nextInvoice = Invoice::create(array_merge([
        'customer_id' => $invoice->customer_id,
        'tagihan' => $nextTagihanPokok,
        'paket_id' => $customer->paket_id,
        'tambahan' => 0,
        'merchant_ref' => $merchant,
        'status_id' => 7, // Belum bayar
        'jatuh_tempo' => $bulanDepan->copy()->endOfMonth()->setTime(23, 59, 59),
        'tanggal_blokir' => $invoice->tanggal_blokir,
        'metode_bayar' => $invoice->metode_bayar,
      ], Invoice::buildDiscountAttributes($customer, $nextTagihanPokok)));

      Log::info('Next month invoice created', [
        'invoice_id' => $nextInvoice->id,
        'customer_id' => $customer->id,
        'due_date' => $bulanDepan->copy()->endOfMonth()
      ]);
    }
  }

  protected function findBundleForCallback(string $reference, string $merchantRef): ?InvoiceBundle
  {
    $bundle = null;
    if ($reference !== '') {
      $bundle = InvoiceBundle::where('reference', $reference)->first();
    }
    if (!$bundle && $merchantRef !== '') {
      $bundle = InvoiceBundle::where('merchant_ref', $merchantRef)->first();
    }
    if (!$bundle && $merchantRef !== '' && preg_match('/^BND-(\d+)-(\d+)$/i', $merchantRef, $matches)) {
      $bundle = InvoiceBundle::where('id', (int) $matches[1])
        ->where('customer_id', (int) $matches[2])
        ->first();
    }

    return $bundle;
  }

  protected function handleBundleCallback(InvoiceBundle $bundle, string $reference, string $status, array $data)
  {
    if ($bundle->status === 'paid') {
      Log::info('InvoiceBundle already processed', ['reference' => $reference, 'bundle_id' => $bundle->id]);
      return Response::json(['success' => true, 'message' => 'Already processed']);
    }

    switch ($status) {
      case 'PAID':
        $processed = $this->handleBundlePaid($bundle, (object) $data);
        Log::info(
          $processed ? 'InvoiceBundle marked as paid' : 'InvoiceBundle already processed under lock',
          ['reference' => $reference, 'bundle_id' => $bundle->id]
        );
        break;

      case 'EXPIRED':
        if (empty($bundle->reference) || $bundle->reference === $reference) {
          $bundle->update(['status' => 'expired']);
          if ($reference !== '') {
            Cache::forget('tripay_active_tx_' . md5($reference));
          }
        }
        break;

      case 'FAILED':
        if (empty($bundle->reference) || $bundle->reference === $reference) {
          $bundle->update(['status' => 'failed']);
          if ($reference !== '') {
            Cache::forget('tripay_active_tx_' . md5($reference));
          }
        }
        break;

      default:
        return $this->jsonError('Unrecognized payment status');
    }

    return Response::json([
      'success' => true,
      'reference' => $reference,
    ]);
  }

  protected function handleBundlePaid(InvoiceBundle $bundle, object $data): bool
  {
    try {
      DB::beginTransaction();

      $lockedBundle = InvoiceBundle::whereKey($bundle->id)->lockForUpdate()->first();
      if (!$lockedBundle || $lockedBundle->status === 'paid') {
        DB::commit();
        return false;
      }

      $memberIds = $lockedBundle->items()->pluck('invoice_id')->all();
      $memberInvoices = Invoice::with(['customer', 'paket'])
        ->whereIn('id', $memberIds)
        ->orderBy('jatuh_tempo', 'asc')
        ->lockForUpdate()
        ->get();

      $paidInvoiceIds = Pembayaran::whereIn('invoice_id', $memberIds)
        ->pluck('invoice_id')
        ->map(fn ($id) => (int) $id)
        ->all();

      $unpaidInvoices = $memberInvoices
        ->filter(fn (Invoice $inv) => (int) $inv->status_id !== 8 && !in_array((int) $inv->id, $paidInvoiceIds, true))
        ->values();

      $oldReference = (string) ($lockedBundle->reference ?? '');
      $newReference = (string) ($data->reference ?? $oldReference);
      $metodeBayar = $data->payment_method
        ?? $data->payment_name
        ?? $lockedBundle->metode_bayar
        ?? 'By Tripay';

      if ($unpaidInvoices->isEmpty()) {
        $lockedBundle->update([
          'status' => 'paid',
          'reference' => $newReference !== '' ? $newReference : $lockedBundle->reference,
          'metode_bayar' => $metodeBayar,
          'paid_at' => $lockedBundle->paid_at ?? now(),
        ]);
        DB::commit();
        return false;
      }

      $customer = Customer::with('paket')->find($lockedBundle->customer_id);
      if (!$customer) {
        throw new Exception('Customer not found');
      }

      $totalPaid = 0.0;
      $periodLabels = [];
      $settledIds = [];
      $lastPembayaran = null;

      foreach ($unpaidInvoices as $inv) {
        $invAmount = (float) $inv->net_tagihan;
        $invPeriode = $inv->jatuh_tempo
          ? Carbon::parse($inv->jatuh_tempo)->locale('id')->isoFormat('MMMM YYYY')
          : ('#' . $inv->id);

        $inv->update([
          'status_id' => 8,
          'reference' => $newReference !== '' ? $newReference : $inv->reference,
          'metode_bayar' => $metodeBayar,
        ]);

        $lastPembayaran = Pembayaran::create([
          'invoice_id' => $inv->id,
          'jumlah_bayar' => $invAmount,
          'tanggal_bayar' => now(),
          'metode_bayar' => $metodeBayar,
          'keterangan' => 'Pembayaran Gabungan (' . $lockedBundle->merchant_ref . ') Periode ' . $invPeriode . ' Via ' . $metodeBayar . ' dari: ' . $customer->nama_customer,
          'status_id' => 8,
          'tipe_pembayaran' => ((float) ($inv->diskon_nominal ?? 0) > 0) ? Pembayaran::TIPE_DISKON : Pembayaran::TIPE_REGULER,
          'saldo' => $inv->saldo ?? 0,
        ]);

        $totalPaid += $invAmount;
        $periodLabels[] = $invPeriode . ' (#' . $inv->id . ')';
        $settledIds[] = $inv->id;
      }

      Kas::create([
        'tanggal_kas' => now(),
        'debit' => $totalPaid,
        'kas_id' => 1,
        'status_id' => 3,
        'keterangan' => 'Pembayaran gabungan dari ' . $customer->nama_customer . ' via ' . $metodeBayar . ' [' . implode(', ', $periodLabels) . '] (' . $newReference . ')',
        'pengeluaran_id' => null,
      ]);

      if ((int) $customer->status_id === 9) {
        try {
          $mikrotik = new MikrotikServices();
          $client = MikrotikServices::connect($customer->router);
          $mikrotik->removeActiveConnections($client, $customer->usersecret);
          $mikrotik->unblokUser($client, $customer->usersecret, $customer->paket->paket_name);
          $customer->update(['status_id' => 3]);
        } catch (Exception $e) {
          Log::error('Failed to unblock customer on bundle paid', [
            'customer_id' => $customer->id,
            'error' => $e->getMessage(),
          ]);
        }
      }

      // Hanya buat invoice bulan depan berdasarkan invoice dengan jatuh_tempo paling terbaru
      $latestInvoice = $memberInvoices->sortByDesc('jatuh_tempo')->first();
      if ($latestInvoice) {
        $this->generateNextMonthInvoice($latestInvoice, $customer);
      }

      $lockedBundle->update([
        'status' => 'paid',
        'reference' => $newReference !== '' ? $newReference : $lockedBundle->reference,
        'metode_bayar' => $metodeBayar,
        'paid_at' => now(),
      ]);

      activity('payment')
        ->performedOn($lockedBundle)
        ->log('Pembayaran gabungan berhasil diproses untuk ' . $customer->nama_customer . ' sebesar Rp ' . number_format($totalPaid, 0, ',', '.') . ' via ' . $metodeBayar . ' (' . implode(', ', $periodLabels) . ')');

      DB::commit();

      if ($oldReference !== '') {
        Cache::forget('tripay_active_tx_' . md5($oldReference));
      }
      if ($newReference !== '' && $newReference !== $oldReference) {
        Cache::forget('tripay_active_tx_' . md5($newReference));
      }

      if ($lastPembayaran) {
        try {
          $lastPembayaran->load('invoice.customer');
          $chat = new ChatServices();
          $chat->pembayaranBerhasil($customer->no_hp, $lastPembayaran);
        } catch (Exception $e) {
          Log::error('Failed to send WhatsApp notification for bundle payment', [
            'customer_id' => $customer->id,
            'bundle_id' => $lockedBundle->id,
            'error' => $e->getMessage(),
          ]);
        }
      }

      Log::info('Bundle payment processed successfully', [
        'bundle_id' => $lockedBundle->id,
        'customer_id' => $customer->id,
        'settled_invoice_ids' => $settledIds,
        'amount' => $totalPaid,
      ]);

      return true;
    } catch (Exception $e) {
      DB::rollback();
      Log::error('Bundle payment processing failed', [
        'bundle_id' => $bundle->id,
        'error' => $e->getMessage(),
      ]);
      throw $e;
    }
  }
}
