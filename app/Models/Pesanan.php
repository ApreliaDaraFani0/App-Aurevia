<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $fillable = [
        'no_pesanan',
        'tanggal',
        'pelanggan',
        'telepon',
        'product_id',
        'jumlah',
        'total',
        'status',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class,'product_id', 'id');
    }
}