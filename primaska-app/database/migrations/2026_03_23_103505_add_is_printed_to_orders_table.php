<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan Perubahan (Tambah Kolom)
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Kita tambahkan kolom checklist (boolean: true/false)
            // Default 0 (false) karena pas pesanan baru masuk pasti belum dicetak
            $table->boolean('is_printed')->default(false)->after('status');
        });
    }

    /**
     * Batalkan Perubahan (Hapus Kolom)
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Jika migrasi di-rollback, kolom ini dihapus lagi
            $table->dropColumn('is_printed');
        });
    }
};