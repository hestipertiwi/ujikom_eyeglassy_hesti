<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PenjualanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('penjualans')->insert([
            'tanggal_penjualan' => now(),
            'id_pelanggan' => 1,
            'id_user' => 1,
            'id_produk' => 1,
            'total_sebelum_diskon' => 150000,
            'diskon' => 25,
            'total_setelah_diskon' => 100000,
        
        ]);
    }
}
