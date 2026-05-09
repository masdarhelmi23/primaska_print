<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Setting;
use App\Models\User; 
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    /**
     * --- PENGATURAN OPERASIONAL (Bisa diakses Admin & Owner) ---
     */

    /**
     * Menampilkan halaman pengaturan harga (Price List)
     */
    public function index()
    {
        // Owner dan Admin diizinkan akses
        if (!in_array(Auth::user()->role, ['owner', 'admin'])) {
            abort(403, 'Akses ditolak.');
        }

        $categories = Category::all();
        return view('admin.settings', compact('categories'));
    }

    /**
     * Update Harga Normal & Reseller sekaligus
     */
    public function updatePrices(Request $request)
    {
        // Owner dan Admin diizinkan akses
        if (!in_array(Auth::user()->role, ['owner', 'admin'])) {
            abort(403);
        }

        $request->validate([
            'prices' => 'required|array',
        ]);

        try {
            foreach ($request->prices as $id => $values) {
                $category = Category::findOrFail($id);
                
                $category->update([
                    'price'          => $values['normal'],
                    'price_reseller' => $values['reseller'] ?? $category->price_reseller,
                ]);
            }

            return redirect()->back()->with('success', 'Daftar harga berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal memperbarui harga: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan halaman pengaturan template WhatsApp
     */
    public function waSettings()
    {
        // Owner dan Admin diizinkan akses
        if (!in_array(Auth::user()->role, ['owner', 'admin'])) {
            abort(403);
        }

        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.wa_template', compact('settings'));
    }

    /**
     * Menyimpan/Update semua perubahan template WhatsApp sekaligus
     */
    public function updateWaTemplate(Request $request)
    {
        // Owner dan Admin diizinkan akses
        if (!in_array(Auth::user()->role, ['owner', 'admin'])) {
            abort(403);
        }

        $inputs = $request->except('_token');

        try {
            foreach ($inputs as $key => $value) {
                Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
            }

            return redirect()->back()->with('success', 'Semua template WhatsApp berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan template: ' . $e->getMessage());
        }
    }

    /**
     * --- AKSES KHUSUS OWNER (Admin Dilarang Masuk) ---
     */

    /**
     * Management User (Hanya Owner)
     */
    public function users()
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Hanya Owner yang memiliki otoritas manajemen akun user.');
        }

        $users = User::all();
        return view('admin.users', compact('users'));
    }

    /**
     * Halaman Laporan Keuangan (Hanya Owner)
     */
    public function reports()
    {
        if (Auth::user()->role !== 'owner') {
            abort(403, 'Halaman laporan hanya dapat diakses oleh Owner.');
        }

        // Di sini tempat index laporan keuangan kamu
        return view('admin.reports'); 
    }
}