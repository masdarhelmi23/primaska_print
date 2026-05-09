<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi untuk memperbarui struktur tabel orders.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Tambah kolom material jika belum ada
            if (!Schema::hasColumn('orders', 'material')) {
                $table->string('material')->nullable()->after('product');
            }

            // Tambah kolom finishing jika belum ada
            if (!Schema::hasColumn('orders', 'finishing')) {
                $table->string('finishing')->nullable()->after('material');
            }

            // Tambah kolom width (P) jika belum ada
            if (!Schema::hasColumn('orders', 'width')) {
                $table->integer('width')->default(0)->after('finishing');
            }

            // Tambah kolom height (L) jika belum ada
            if (!Schema::hasColumn('orders', 'height')) {
                $table->integer('height')->default(0)->after('width');
            }

            // Tambah kolom quantity jika belum ada
            if (!Schema::hasColumn('orders', 'quantity')) {
                $table->integer('quantity')->default(1)->after('height');
            }

            // Tambah kolom file_desain jika belum ada
            if (!Schema::hasColumn('orders', 'file_desain')) {
                $table->string('file_desain')->nullable()->after('price');
            }

            // REVISI: Tambah kolom pay_type untuk melacak DP/Lunas/COD
            if (!Schema::hasColumn('orders', 'pay_type')) {
                $table->string('pay_type')->nullable()->after('status');
            }
        });

        // Hapus proteksi UNIQUE pada order_id agar 1 ID bisa menampung banyak item
        try {
            // Perintah SQL mentah untuk menghapus index unik
            DB::statement('ALTER TABLE orders DROP INDEX orders_order_id_unique');
        } catch (\Exception $e) {
            // Jika index sudah tidak ada atau namanya berbeda, sistem akan mengabaikannya
        }
    }

    /**
     * Batalkan migrasi (Opsional).
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Biasanya bagian ini dibiarkan kosong untuk migrasi penambahan kolom
        });
    }
};