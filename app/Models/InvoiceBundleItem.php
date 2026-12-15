<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvoiceBundleItem extends Model
{
    protected $table = 'invoice_bundle_items';

    protected $fillable = [
        'invoice_bundle_id',
        'invoice_id',
        'amount_snapshot',
    ];

    protected $casts = [
        'amount_snapshot' => 'float',
    ];

    public function bundle()
    {
        return $this->belongsTo(InvoiceBundle::class, 'invoice_bundle_id');
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class, 'invoice_id');
    }
}
