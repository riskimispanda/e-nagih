<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class InvoiceBundle extends Model
{
    protected $table = 'invoice_bundles';

    protected $fillable = [
        'token',
        'customer_id',
        'merchant_ref',
        'reference',
        'metode_bayar',
        'total_amount',
        'status',
        'created_by',
        'paid_at',
    ];

    protected $casts = [
        'total_amount' => 'float',
        'paid_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id')->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(InvoiceBundleItem::class, 'invoice_bundle_id');
    }

    public function invoices()
    {
        return $this->belongsToMany(
            Invoice::class,
            'invoice_bundle_items',
            'invoice_bundle_id',
            'invoice_id'
        )
            ->withPivot('amount_snapshot')
            ->withTimestamps()
            ->orderBy('jatuh_tempo', 'asc');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Mencari bundle unpaid dengan himpunan invoice identik atau membuat bundle baru secara atomik.
     *
     * @param  array<int, int|string>  $invoiceIds
     */
    public static function findOrCreateForInvoices(int $customerId, array $invoiceIds, ?int $createdBy = null): self
    {
        $normalizedIds = collect($invoiceIds)
            ->map(fn ($id) => (int) $id)
            ->filter(fn (int $id) => $id > 0)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (count($normalizedIds) < 2) {
            throw new InvalidArgumentException('Minimal pilih 2 invoice yang belum dibayar untuk digabungkan.');
        }

        $unpaidInvoices = Invoice::where('customer_id', $customerId)
            ->whereIn('id', $normalizedIds)
            ->where('status_id', '!=', 8)
            ->orderBy('jatuh_tempo', 'asc')
            ->get();

        if ($unpaidInvoices->count() !== count($normalizedIds) || $unpaidInvoices->count() < 2) {
            throw new InvalidArgumentException('Sebagian invoice tidak ditemukan, bukan milik pelanggan ini, atau sudah dibayar.');
        }

        $liveTotal = (int) round($unpaidInvoices->sum(fn (Invoice $inv) => $inv->net_tagihan));

        // Cek apakah sudah ada bundle unpaid milik customer dengan himpunan invoice identik
        $existingBundles = self::with('items')
            ->where('customer_id', $customerId)
            ->where('status', 'unpaid')
            ->orderByDesc('id')
            ->get();

        foreach ($existingBundles as $existing) {
            $existingIds = $existing->items
                ->pluck('invoice_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            if ($existingIds === $normalizedIds) {
                $oldRef = trim((string) ($existing->reference ?? ''));
                $amountChanged = abs((float) $existing->total_amount - $liveTotal) > 0.01;

                if ($amountChanged) {
                    $existing->total_amount = $liveTotal;
                    if ($oldRef !== '') {
                        $existing->reference = null;
                    }
                    $existing->save();
                    if ($oldRef !== '') {
                        Cache::forget('tripay_active_tx_' . md5($oldRef));
                    }
                }

                return $existing->fresh(['items.invoice', 'customer']);
            }
        }

        return DB::transaction(function () use ($customerId, $unpaidInvoices, $liveTotal, $createdBy) {
            $bundle = self::create([
                'token' => Str::random(32),
                'customer_id' => $customerId,
                'total_amount' => $liveTotal,
                'status' => 'unpaid',
                'created_by' => $createdBy,
            ]);

            $bundle->merchant_ref = 'BND-' . $bundle->id . '-' . $customerId;
            $bundle->save();

            foreach ($unpaidInvoices as $inv) {
                InvoiceBundleItem::create([
                    'invoice_bundle_id' => $bundle->id,
                    'invoice_id' => $inv->id,
                    'amount_snapshot' => (int) round($inv->net_tagihan),
                ]);
            }

            return $bundle->fresh(['items.invoice', 'customer']);
        });
    }
}
