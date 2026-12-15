<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invoice extends Model
{
    protected $table = 'invoice';
    protected $fillable = [
        'customer_id',
        'status_id',
        'paket_id',
        'tagihan',
        'diskon_persen',
        'diskon_nominal',
        'catatan_diskon',
        'diskon_updated_by',
        'jatuh_tempo',
        'reference',
        'merchant_ref',
        'metode_bayar',
        'tambahan',
        'tanggal_blokir',
        'saldo',
        'tunggakan',
        'cek'
    ];

    protected $casts = [
        'diskon_persen' => 'float',
        'diskon_nominal' => 'float',
    ];

    public static function calculateDiscountNominal(float $tagihanPokok, float $persen): int
    {
        $clampedPercent = max(0.0, min(100.0, $persen));
        $basis = max($tagihanPokok, 0.0);

        return (int) round($basis * ($clampedPercent / 100));
    }

    public static function buildDiscountAttributes(?Customer $customer, float $tagihanPokok): array
    {
        $persen = $customer ? (float) ($customer->diskon_persen ?? 0) : 0.0;
        if ($persen <= 0) {
            return [
                'diskon_persen' => 0,
                'diskon_nominal' => 0,
                'catatan_diskon' => null,
            ];
        }

        $roundedPercent = round(min(100.0, $persen), 2);

        return [
            'diskon_persen' => $roundedPercent,
            'diskon_nominal' => self::calculateDiscountNominal($tagihanPokok, $roundedPercent),
            'catatan_diskon' => $customer->catatan_diskon ?: null,
        ];
    }

    public function getTagihanSetelahDiskonAttribute(): float
    {
        return max((float) ($this->tagihan ?? 0) - (float) ($this->diskon_nominal ?? 0), 0.0);
    }

    public function getNetTagihanAttribute(): float
    {
        return max(
            $this->tagihan_setelah_diskon
            + (float) ($this->tambahan ?? 0)
            + (float) ($this->tunggakan ?? 0)
            - (float) ($this->saldo ?? 0),
            0.0
        );
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    public function status()
    {
        return $this->belongsTo(Status::class, 'status_id');
    }
    public function paket()
    {
        return $this->belongsTo(Paket::class, 'paket_id');
    }

    public function lokasi()
    {
        return $this->belongsTo(Lokasi::class, 'lokasi_id');
    }
}
