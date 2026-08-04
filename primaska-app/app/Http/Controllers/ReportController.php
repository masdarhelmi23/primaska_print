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
        // 1. Ambil parameter tahun (default tahun ini)
        $year = $request->query('year', date('Y'));
        
        // Cek jika form filter bulan diklik. Jika belum ada parameter di URL (pertama buka), set ke bulan ini (date('n')).
        if ($request->has('month_filter')) {
            $month = $request->query('month_filter');
        } else {
            $month = date('n'); 
        }

        // Ambil parameter status (dari dropdown filter Blade)
        $status = $request->query('status_filter');

        // 2. Base query untuk sinkronisasi filter
        $query = Order::whereYear('created_at', $year);
        
        // Jalankan filter bulan jika $month tidak kosong string ("")
        if ($month != '') {
            $query->whereMonth('created_at', $month);
        }

        // Jalankan filter status jika dipilih
        if ($status != '') {
            $query->where('status', $status);
        }

        // 3. STATISTIK UTAMA (Dikemas dalam array $finansial agar sesuai dengan Blade)
        $finansial = [
            'total_omzet'  => (clone $query)->sum('price'),
            'jumlah_order' => (clone $query)->distinct('order_id')->count(),
            'sisa_tagihan' => (clone $query)->sum(DB::raw('price - COALESCE(dp_amount, 0)'))
        ];

        // 4. AMBIL DATA UNTUK TABEL DETAIL
        $orders = (clone $query)->orderBy('created_at', 'desc')->get();

        // 5. DATA GRAFIK BULANAN (Grafik biasanya menampilkan tren 12 bulan penuh di tahun tersebut)
        $chartQuery = Order::whereYear('created_at', $year);
        if ($status != '') {
            $chartQuery->where('status', $status);
        }

        $monthlyRevenue = (clone $chartQuery)->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(price) as total')
        )
        ->groupBy('month')
        ->orderBy('month')
        ->pluck('total', 'month')
        ->all();

        $chartData = [];
        for ($i = 1; $i <= 12; $i++) {
            $chartData[] = $monthlyRevenue[$i] ?? 0;
        }

        // 6. PRODUK TERLARIS (Mengikuti filter bulan & status yang sedang aktif)
        $topProducts = (clone $query)->select('material', DB::raw('count(*) as total'))
            ->groupBy('material')
            ->orderBy('total', 'desc')
            ->take(5)
            ->get();

        // 7. Kirim semua variabel ke view
        return view('admin.laporan', compact(
            'finansial', 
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
        
        // Logika yang sama untuk export
        if ($request->has('month_filter')) {
            $month = $request->query('month_filter');
        } else {
            $month = date('n');
        }

        $status = $request->query('status_filter');

        $fileName = 'Laporan_Primaska_' . ($month != '' ? "Bulan_{$month}_" : "Semua_Bulan_") . "Tahun_{$year}.csv";
        
        $query = Order::whereYear('created_at', $year);
        
        if ($month != '') {
            $query->whereMonth('created_at', $month);
        }

        if ($status != '') {
            $query->where('status', $status);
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
            // Tambahkan BOM agar bisa dibaca Excel dengan baik (UTF-8)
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