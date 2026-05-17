<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'product_id',
        'nama_pembeli',
        'jumlah',
        'total_harga'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}