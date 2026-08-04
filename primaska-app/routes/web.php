<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ExpenseController; // Tambahan: Import ExpenseController

/*
|--------------------------------------------------------------------------
| 1. HALAMAN PUBLIK (PELANGGAN)
|--------------------------------------------------------------------------
*/

// Home & Katalog Dinamis
Route::get('/', function () {
    $categories = \App\Models\Category::where('is_active', true)->get();
    $settings = \App\Models\Setting::pluck('value', 'key')->toArray();
    return view('welcome', compact('categories', 'settings'));
})->name('home');

// Fitur Pesan Online
Route::get('/pesan-online', [OrderController::class, 'showOnlineOrder'])->name('order.online_page');
Route::post('/order-online', [OrderController::class, 'storeOnline'])->name('order.store_online');

// Cek Status Pesanan (Tracking)
Route::get('/cek-status', [OrderController::class, 'checkStatus'])->name('order.check');

// Webhook Midtrans
Route::post('/midtrans-callback', [OrderController::class, 'handleNotification']);
Route::post('/midtrans/callback', [OrderController::class, 'handleNotification']);


/*
|--------------------------------------------------------------------------
| 2. SISTEM OTENTIKASI (LOGIN & LOGOUT)
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| 3. HALAMAN ADMIN & OWNER (DIKUNCI LOGIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->group(function () {
    
    // --- DASHBOARD UTAMA (Otomatis deteksi Owner/Admin di Controller) ---
    Route::get('/', [OrderController::class, 'index'])->name('admin.index');

    // --- PENGATURAN HARGA & WA (Bisa diakses Admin & Owner) ---
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/update-prices', [SettingController::class, 'updatePrices'])->name('settings.update_prices');
    // Route update umum ditambahkan jika dibutuhkan (disesuaikan dengan Controller kamu)
    Route::post('/settings/update', [OrderController::class, 'updateSettings'])->name('admin.settings.update');

    // WhatsApp Settings
    Route::get('/settings/wa', [SettingController::class, 'waSettings'])->name('settings.wa');
    Route::post('/settings/wa', [SettingController::class, 'updateWaTemplate'])->name('settings.wa_update');

    // --- MANAJEMEN BANNER & PROMO ---
    Route::get('/banners', [OrderController::class, 'banners'])->name('banners.index');
    Route::post('/banners/store', [OrderController::class, 'storeBanner'])->name('admin.banner.store');
    Route::post('/banners/cleanup', [OrderController::class, 'cleanupBanners'])->name('banners.cleanup'); 
    Route::delete('/banners/{id}', [OrderController::class, 'destroyBanner'])->name('admin.banner.destroy');

    // --- PENGELOLA FILE STORAGE ---
    Route::get('/file-manager', [OrderController::class, 'fileManager'])->name('admin.file_manager');
    Route::post('/file-manager/delete', [OrderController::class, 'bulkDeleteFiles'])->name('admin.file_delete');
    
    // --- MANAJEMEN PESANAN ---
    Route::get('/order/show/{id}', [OrderController::class, 'show'])->name('order.show');
    Route::get('/order/edit/{id}', [OrderController::class, 'edit'])->name('order.edit');
    Route::put('/order/update-all/{id}', [OrderController::class, 'updateAll'])->name('order.updateAll');
    Route::delete('/order/delete/{id}', [OrderController::class, 'destroy'])->name('order.destroy');
    
    // --- PRODUKSI & OPERASIONAL ---
    Route::get('/produksi', [OrderController::class, 'produksi'])->name('admin.produksi');
    Route::post('/order/toggle-printed/{id}', [OrderController::class, 'togglePrinted'])->name('order.toggle_printed');
    Route::match(['post', 'patch'], '/order/update-status/{id}', [OrderController::class, 'updateStatus'])->name('order.updateStatus');
    // Route update status cadangan
    Route::post('/order/update/{id}', [OrderController::class, 'updateStatus'])->name('order.update');

    // Input Order Manual
    Route::get('/order', [OrderController::class, 'create'])->name('order.create'); 
    Route::post('/order', [OrderController::class, 'store'])->name('order.store');

    // Monitor WA
    Route::get('/koneksi-wa', function() { return view('admin.wa_koneksi'); })->name('admin.wa_koneksi');


    /* --------------------------------------------------------------------------
    | 4. KHUSUS OWNER (Data Paling Sensitif)
    | -------------------------------------------------------------------------- */
    
    // Laporan Keuangan
    Route::get('/laporan', [ReportController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/export', [ReportController::class, 'export'])->name('laporan.export');

    // Manajemen User (Admin & Staf)
    Route::resource('users', UserController::class);

    // Manajemen Pengeluaran (Tambahan Baru)
    Route::resource('expenses', ExpenseController::class);

    // --- MANAJEMEN KATEGORI/BAHAN (Hanya Owner) ---
    // Route GET untuk menampilkan halaman edit (Memperbaiki error Forbidden/Not Found)
    Route::get('/settings/category/{id}', [OrderController::class, 'editCategory'])->name('categories.edit');
    
    Route::post('/settings/category', [OrderController::class, 'storeCategory'])->name('categories.store');
    Route::put('/settings/category/{id}', [OrderController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/settings/category/{id}', [OrderController::class, 'destroyCategory'])->name('categories.destroy');

});

Route::post('/admin/orders/bulk-delete', [OrderController::class, 'bulkDelete'])
    ->name('admin.bulk.delete');