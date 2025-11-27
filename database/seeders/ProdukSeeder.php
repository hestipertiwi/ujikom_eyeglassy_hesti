<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('produks')->insert ([
            'gambar' => 'kacamata bulat.jpg',
            'nama_produk' => 'kacamata',
            'jenis_frame' => 'cat eye',
            'jenis_lensa' => 'minus',
            'harga' => 150000,
            'stok' => 5
        ]);
    }
}
