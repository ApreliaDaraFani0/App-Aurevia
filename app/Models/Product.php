<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Pesanan;

class Product extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'nama_produk',
        'kategori',
        'harga',
        'stok',
        'status',
    ];

    public function pesanans(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'product_id', 'id');
    }
}