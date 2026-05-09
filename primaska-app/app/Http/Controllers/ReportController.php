<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Dashboard Laporan: Grafik, Statistik, dan Tabel Detail
     */
    public function index(Request $request)
    {
        $year = $request->query('year', date('Y'));
        $month = $request->query('month_filter');

        // 1. Base query untuk sinkronisasi filter
        $query = Order::whereYear('created_at', $year);
        if ($month) {
            $query->whereMonth('created_at', $month);
        }

        // 2. STATISTIK UTAMA (KARTU)
        $totalOmzet = (clone $query)->sum('price');
        $totalOrder = (clone $query)->distinct('order_id')->count();
        $totalSisaTagihan = (clone $query)->sum(DB::raw('price - COALESCE(dp_amount, 0)'));

        // 3. AMBIL DATA UNTUK TABEL DETAIL [INI YANG TADI KURANG]
        $orders = (clone $query)->orderBy('created_at', 'desc')->get();

        // 4. DATA GRAFIK BULANAN
        $monthlyRevenue = Order::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(price) as total')
        )
        ->whereYear('created_at', $year)
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')
        ->all();

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyRevenue[$i] ?? 0;
        }

        // 5. PRODUK TERLARIS
        $topProducts = Order::select('material', DB::raw('count(*) as total'))
            ->groupBy('material')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // 6. Kirim semua variabel ke view (Jangan lupa tambahkan 'orders')
        return view('admin.laporan', compact(
            'totalOmzet', 
            'totalOrder', 
            'totalSisaTagihan', 
            'chartData', 
            'topProducts', 
            'year',
            'orders' 
        ));
    }

    /**
     * Export ke Excel (CSV)
     */
    public function export(Request $request)
    {
        $year = $request->query('year', date('Y'));
        $month = $request->query('month_filter');

        $fileName = 'Laporan_Primaska_' . ($month ? "Bulan_{$month}_" : "") . "Tahun_{$year}.csv";
        
        $query = Order::whereYear('created_at', $year);
        if ($month) {
            $query->whereMonth('created_at', $month);
        }
        $orders = $query->orderBy('created_at', 'asc')->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID Order', 'Tanggal', 'Pelanggan', 'Bahan', 'Ukuran', 'Qty', 'Total Harga', 'Sudah Dibayar', 'Sisa Tagihan', 'Status'];

        $callback = function() use($orders, $columns) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($file, $columns, ';'); 

            foreach ($orders as $order) {
                $sisa = $order->price - ($order->dp_amount ?? 0);
                fputcsv($file, [
                    $order->order_id,
                    $order->created_at->format('d/m/Y H:i'),
                    $order->customer_name,
                    $order->material,
                    $order->width . 'x' . $order->height,
                    $order->quantity,
                    $order->price,
                    $order->dp_amount ?? 0,
                    $sisa,
                    $order->status,
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}