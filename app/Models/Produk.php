<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class produk extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'kode_Produk',
        'nama_Produk',
        'kategori_Produk',
        'harga',
        'stok',
        'gambar',
        'deskripsi_Produk'
    ];
}
