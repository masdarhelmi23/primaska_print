<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    // Tampilkan Halaman Daftar User
    public function index()
    {
        $users = User::all();
        return view('admin.users', compact('users')); // Pastikan file blade kamu namanya admin/users.blade.php
    }

    // Simpan User Baru (Create)
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,owner'
        ], [
            // Custom pesan error bahasa Indonesia
            'username.unique' => 'Username ini sudah dipakai, coba yang lain.',
            'password.min' => 'Password minimal harus 6 karakter.',
        ]);

        // 2. Simpan ke Database
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            // KUNCINYA: Paksa isi email otomatis agar database tidak Error 1364
            'email' => $request->username . '@primaska.com', 
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->back()->with('success', 'User ' . $request->name . ' berhasil ditambahkan!');
    }

    // Update Data User (Update)
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // 1. Validasi Update
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|unique:users,username,' . $user->id,
            'role' => 'required|in:admin,owner'
        ]);

        // 2. Update Data Dasar
        $user->name = $request->name;
        $user->username = $request->username;
        $user->role = $request->role;
        
        // Opsional: Jika username berubah, email dummy juga bisa diupdate (pilihan)
        $user->email = $request->username . '@primaska.com';

        // 3. Update password hanya jika diisi oleh admin
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->back()->with('success', 'Data ' . $user->name . ' berhasil diperbarui!');
    }

    // Hapus User (Delete)
    public function destroy($id)
    {
        $user = User::findOrFail($id);

        // Jangan biarkan hapus diri sendiri (Sangat Penting!)
        if ($user->id === Auth::id()) {
            return redirect()->back()->with('error', 'Waduh, masa mau hapus akun sendiri?');
        }

        $user->delete();
        return redirect()->back()->with('success', 'User berhasil dihapus dari sistem.');
    }
}