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
    Schema::table('orders', function (Blueprint $table) {
        // Menghapus aturan unik agar satu ID bisa dipakai banyak item
        $table->dropUnique(['order_id']); 
    });
}

public function down(): void
{
    Schema::table('orders', function (Blueprint $table) {
        $table->unique('order_id');
    });
}
};
