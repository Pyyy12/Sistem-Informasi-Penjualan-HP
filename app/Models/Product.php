<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'nama_hp',
        'merk',
        'harga',
        'stok',
        'deskripsi',
        'gambar'
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
}