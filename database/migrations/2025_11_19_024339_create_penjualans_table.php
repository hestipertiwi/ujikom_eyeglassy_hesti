<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('penjualans', function (Blueprint $table) {
            $table->id();
            $table->timestamp('tanggal_penjualan')->useCurrent();
            $table->foreignId('id_pelanggan');
            $table->foreignId('id_user');
            $table->foreignId('id_produk');
            $table->integer('total_sebelum_diskon');
            $table->integer('diskon');
            $table->integer('total_setelah_diskon');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penjualans');
    }
};
