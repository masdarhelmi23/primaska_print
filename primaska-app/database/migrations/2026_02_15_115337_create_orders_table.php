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
        Schema::create('orders', function (Blueprint $table) {
        $table->id(); 
        $table->string('order_id')->unique(); // ID Pesanan buat cek status 
        $table->string('customer_name');     // Nama pelanggan [cite: 41]
        $table->string('wa_number');        // Nomor WA buat notifikasi [cite: 51]
        $table->string('product')->default('Banner MMT'); // Produk utama [cite: 40]
        $table->string('status')->default('Pesanan Masuk'); // Status pengerjaan [cite: 26]
        $table->integer('price');           // Harga total
        $table->timestamps();               // Catatan waktu otomatis
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
