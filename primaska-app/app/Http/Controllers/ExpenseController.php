<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil data dari filter dropdown (Blade)
        // Kita pakai request('month_filter') tanpa default dulu untuk cek apakah user pilih "Semua Bulan"
        $monthFilter = $request->query('month_filter');
        $yearFilter = $request->query('year_filter', date('Y'));

        $query = Expense::query();

        // 2. Logika Filter Bulan
        // Jika user pilih bulan tertentu (bukan "Semua Bulan")
        if ($monthFilter !== null && $monthFilter !== '') {
            $query->whereMonth('expense_date', $monthFilter);
        } 
        // Jika baru pertama buka halaman (filter masih kosong), 
        // kita set default ke bulan sekarang biar nggak numpuk semua data
        elseif (!$request->has('month_filter')) {
            $monthFilter = date('n');
            $query->whereMonth('expense_date', $monthFilter);
        }

        // 3. Logika Filter Tahun
        $query->whereYear('expense_date', $yearFilter);

        $expenses = $query->orderBy('expense_date', 'desc')->get();

        // 4. Kirim variabel ke view agar dropdown tetap di posisi yang dipilih
        return view('admin.expenses.index', compact('expenses', 'monthFilter', 'yearFilter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'expense_date' => 'required|date',
            'amount'       => 'required|numeric',
            'description'  => 'required|string|max:255',
        ]);

        Expense::create($request->all());

        return redirect()->back()->with('success', 'Pengeluaran berhasil dicatat!');
    }

    public function destroy($id)
    {
        Expense::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Data dihapus!');
    }
}