<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'gambar',
        'nama_produk',
        'jenis_frame',
        'jenis_lensa',
        'harga',
        'stok'
    ];

    public function penjualan()
    {
        return $this->hasMany(Penjualan::class, 'id_produk');
    }
}
