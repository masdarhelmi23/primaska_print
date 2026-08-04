<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order; 
use App\Models\Category;
use App\Models\User;
use App\Models\Banner; 
use App\Models\Setting;
use App\Models\Expense; // --- TETAP ADA: Import Model Expense ---
use Carbon\Carbon;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File; 
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Dashboard Utama (Dinamis berdasarkan Role)
     */
    public function index(Request $request) 
    {
        // Mendukung input 'year' atau 'year_filter' agar sinkron dengan Blade
        $yearFilter = $request->query('year') ?? $request->query('year_filter') ?? date('Y');
        
        // PERBAIKAN LOGIKA FILTER BULAN
        if ($request->has('month_filter')) {
            $monthFilter = $request->query('month_filter');
            // Jika user memilih "Semua Bulan" yang valuenya 'all' atau string kosong, ubah ke null
            if ($monthFilter === 'all' || $monthFilter === '') {
                $monthFilter = null;
            }
        } else {
            // Jika pertama kali buka halaman (belum ada request filter), otomatis set bulan ini
            $monthFilter = date('n');
        }

        $search = $request->query('search');

        $query = Order::query();
        
        // Filter bulan hanya dijalankan jika $monthFilter tidak null
        if ($monthFilter) {
            $query->whereMonth('created_at', $monthFilter);
        }
        $query->whereYear('created_at', $yearFilter);

        // --- LOGIKA KHUSUS OWNER (FOKUS KEUANGAN & LAPORAN) ---
        if (Auth::user()->role == 'owner') {
            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('customer_name', 'like', "%{$search}%")
                      ->orWhere('order_id', 'like', "%{$search}%");
                });
            }
            $orders = $query->orderBy('created_at', 'desc')->get();

            // --- HITUNG PENGELUARAN & MODAL (KHUSUS OWNER) ---
            $totalPengeluaran = Expense::whereYear('expense_date', $yearFilter)
                ->when($monthFilter, function ($q) use ($monthFilter) {
                    // Hanya terapkan whereMonth jika $monthFilter ada isinya
                    return $q->whereMonth('expense_date', $monthFilter);
                })
                ->sum('amount');

            $totalOmzet = $orders->sum('price') + $orders->sum('design_fee');
            $labaBersih = $totalOmzet - $totalPengeluaran;

            $finansial = [
                'total_omzet'       => $totalOmzet,
                'jumlah_order'      => $orders->count(),
                'sisa_tagihan'      => $totalOmzet - $orders->sum('dp_amount'),
                'total_pengeluaran' => $totalPengeluaran, 
                'laba_bersih'       => $labaBersih,       
            ];

            // Owner biasanya tidak butuh statistik produksi detail di halaman laporan, 
            // tapi kita biarkan array ini agar tidak error di view
            $stats = ['total' => 0, 'proses' => 0, 'siap' => 0, 'selesai' => 0];

            return view('admin.index', compact('finansial', 'orders', 'stats', 'monthFilter', 'yearFilter'));
        }

        // --- LOGIKA KHUSUS ADMIN (FOKUS OPERASIONAL PRODUKSI) ---
        $statusFilter = $request->query('status_filter');
        $query->when($search, function ($q, $search) {
            return $q->where('customer_name', 'like', "%{$search}%")
                     ->orWhere('order_id', 'like', "%{$search}%");
        });

        $query->when($statusFilter, function ($q, $statusFilter) {
            return $q->where('status', $statusFilter);
        });

        $orders = $query->orderBy('created_at', 'desc')->get(); 

        $stats = [
            'total'   => $query->count(),
            'proses'  => (clone $query)->whereIn('status', ['Proses Desain', 'Sedang Dicetak', 'Menunggu Konfirmasi'])->count(),
            'siap'    => (clone $query)->where('status', 'Bisa Diambil')->count(),
            'selesai' => (clone $query)->where('status', 'Selesai')->count(), 
        ];
        $deadlineToday = Order::whereDate('target_time', today())->count();

        $todayOrders = Order::whereDate('created_at', today())->count();

        $todayIncome = Order::whereDate('created_at', today())->sum('price');

        $statusChart = [
            Order::where('status', 'Menunggu Konfirmasi')->count(),
            Order::where('status', 'Pesanan Masuk')->count(),
            Order::where('status', 'Proses Desain')->count(),
            Order::where('status', 'Sedang Dicetak')->count(),
            Order::where('status', 'Bisa Diambil')->count(),
            Order::where('status', 'Selesai')->count(),
        ];

        return view('admin.index', compact(
            'orders',
            'stats',
            'monthFilter',
            'yearFilter',
            'deadlineToday',
            'todayOrders',
            'todayIncome',
            'statusChart'
        )); 
    }

    /**
     * Halaman Input Order Manual (Kasir)
     */
    public function create() 
    { 
        if (Auth::user()->role !== 'admin') { abort(403, 'Akses ditolak.'); }
        $categories = Category::where('is_active', true)->get();
        return view('input', compact('categories')); 
    }

    /**
     * Simpan Order Manual (Kasir)
     */
    public function store(Request $request) 
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        
        $orderId = date('dm') . rand(1000, 9999);
        $order = null;

        foreach ($request->items as $item) {
            $itemPrice = isset($item['subtotal_raw']) ? $item['subtotal_raw'] : 0;

            $order = Order::create([
                'order_id'      => $orderId,
                'customer_name' => $request->name,
                'wa_number'     => $request->whatsapp,
                'customer_type' => $request->customer_type,
                'service_type'  => $item['service_type'],
                'material'      => $item['material'],
                'finishing'     => $item['finishing'] ?? 'Tanpa Finishing',
                'description'   => $item['description'] ?? null,
                'width'         => $item['width'] ?? 0,
                'height'        => $item['height'] ?? 0,
                'quantity'      => $item['quantity'],
                'product'       => $item['material'] ?? 'Custom Order', 
                'target_time'   => $request->target_date . ' ' . $request->target_time,
                'status'        => 'Pesanan Masuk',
                'price'         => $itemPrice, 
                'design_fee'    => $request->design_fee ?? 0,
                'dp_amount'     => $request->dp_amount ?? 0, 
            ]);
        }

        $estimasi = \Carbon\Carbon::parse($request->target_date)->translatedFormat('d F Y');

        if ($order) {
            $template = Setting::where('key', 'wa_template_baru')->first();
            $msg = $template->value ?? "📢 *Pesanan Baru*\nHalo *{nama}*, pesanan ID *{id_pesanan}* masuk tahap *{status}*.\nEstimasi: *{estimasi}*";
            
            $isiPesan = str_replace(
                ['{nama}', '{id_pesanan}', '{status}', '{estimasi}'],
                [$order->customer_name, $order->order_id, $order->status, $estimasi],
                $msg
            );
            
            $this->sendWA($request->whatsapp, $isiPesan);
        }

        return redirect()->back()->with('success', 'Pesanan dicatat!')->with('id_copy', $orderId);
    }

    public function showOnlineOrder() 
    {
        $categories = Category::where('is_active', true)->get(); 
        return view('order_online', compact('categories')); 
    }

    public function storeOnline(Request $request) 
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'whatsapp' => 'required|string|max:20',
            'bahan' => 'required|array',
        ]);

        $baseOrderId = date('dm') . rand(100, 999);
        $itemsSaved = []; 

        foreach ($request->bahan as $index => $bahan_val) {
            $unit = $request->unit[$index] ?? 'lbr';
            $qty_val = $request->qty[$index];
            $finishing = $request->finishing[$index] ?? 'Tanpa Finishing';

            $categoryInfo = Category::where('price', $bahan_val)->first();
            $productName = $categoryInfo ? $categoryInfo->name : "Custom Cetak";

            $filename = null;
            if ($request->hasFile('files') && isset($request->file('files')[$index])) {
                $file = $request->file('files')[$index];
                $filename = time() . '_' . $index . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/designs'), $filename);
            }

            if (in_array(strtolower($unit), ['m2', 'meter', 'm', 'cm'])) {
                $p = (float)($request->p[$index] ?? 0);
                $l = (float)($request->l[$index] ?? 0);
                $area = ($p * $l) / 10000;
                if ($area > 0 && $area < 1) $area = 1;
                $itemPrice = $area * $bahan_val * $qty_val;
            } else {
                $itemPrice = (float)$bahan_val * $qty_val;
            }

            Order::create([
                'order_id'      => $baseOrderId . '-' . ($index + 1),
                'customer_name' => $request->name,
                'wa_number'     => $request->whatsapp,
                'customer_type' => 'Biasa',
                'service_type'  => 'Reguler',
                'material'      => $productName,
                'finishing'     => $finishing,
                'description'   => $request->description[$index] ?? null,
                'width'         => $request->p[$index] ?? 0,
                'height'        => $request->l[$index] ?? 0,
                'quantity'      => $qty_val,
                'product'       => $productName,
                'status'        => 'Menunggu Konfirmasi',
                'pay_type'      => $request->pay_type, 
                'price'         => round($itemPrice),
                'file_desain'   => $filename,
                'target_time'   => null,
                'dp_amount'     => 0, 
            ]);

            $itemsSaved[] = [
                'desc' => $productName . " ($finishing)",
                'qty' => $qty_val,
                'sub' => round($itemPrice)
            ];
        }

        $snapToken = null;
        if ($request->pay_type !== 'cod') {
            Config::$serverKey = 'SB-Mid-server-yE6WWVnrRAiU42QZD0QkNmcg'; 
            Config::$isProduction = false; 
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $params = [
                'transaction_details' => [
                    'order_id' => $baseOrderId . '-' . time(),
                    'gross_amount' => (int)$request->final_bill_price,
                ],
                'callbacks' => [
                    'finish' => route('order.check'), 
                ],
                'customer_details' => [
                    'first_name' => $request->name,
                    'phone' => $request->whatsapp,
                ],
            ];
            
            try { $snapToken = Snap::getSnapToken($params); } catch (\Exception $e) {}
        }

        $rincianTeks = "";
        foreach ($itemsSaved as $item) {
            $rincianTeks .= "- " . $item['desc'] . " (x" . $item['qty'] . ")\n";
        }

        $template = Setting::where('key', 'wa_template_online')->first();
        $msg = $template->value ?? "*Pesanan Online!*\nHalo *{nama}*,\nID: _{$baseOrderId}_\n\n*Rincian:*\n{rincian}";

        $isiPesan = str_replace(
            ['{nama}', '{id_pesanan}', '{rincian}'],
            [$request->name, $baseOrderId, $rincianTeks],
            $msg
        );

        $this->sendWA($request->whatsapp, $isiPesan);

        return redirect()->back()->with([
            'success' => 'Pesanan berhasil!',
            'order_id' => $baseOrderId,
            'name' => $request->name,
            'items' => $itemsSaved,
            'total' => $request->final_total_price,
            'bill' => $request->final_bill_price,
            'pay_type' => $request->pay_type,
            'snap_token' => $snapToken
        ]);
    }

    public function handleNotification(Request $request)
    {
        $payload = $request->getContent();
        $notification = json_decode($payload);
        if (!$notification) return response()->json(['status' => 'Error Payload'], 400);

        $transactionStatus = $notification->transaction_status;
        $grossAmount = (int)$notification->gross_amount; 
        $fullOrderId = $notification->order_id;
        $baseOrderId = explode('-', $fullOrderId)[0];

        $orders = Order::where('order_id', 'like', "$baseOrderId%")->get();

        if ($orders->count() > 0) {
            $totalHargaInvoice = $orders->sum('price');
            foreach ($orders as $order) {
                if ($transactionStatus == 'settlement' || $transactionStatus == 'capture') {
                    $porsi = ($order->price / $totalHargaInvoice) * $grossAmount;
                    $order->update([
                        'status' => 'Pesanan Masuk',
                        'dp_amount' => $order->dp_amount + round($porsi), 
                    ]);
                }
            }
        }
        return response()->json(['status' => 'OK']);
    }

    public function updateStatus(Request $request, $id) 
    {
        if (Auth::user()->role !== 'admin') { abort(403); }

        $order = Order::findOrFail($id);
        $order->status = $request->status; 

        // --- INI BAGIAN YANG DIPERBAIKI ---
        if ($request->filled('target_time')) {
            $order->target_time = \Carbon\Carbon::parse($request->target_time)->format('Y-m-d H:i:s');
        }
        // ----------------------------------

        if ($order->status == 'Selesai') {
            $order->dp_amount = $order->price + ($order->design_fee ?? 0);
        }

        $order->save();

        $estimasi = $order->target_time 
            ? \Carbon\Carbon::parse($order->target_time)->translatedFormat('d F Y, H:i') . ' WIB' 
            : 'Segera';

        $totalTagihan = $order->price + ($order->design_fee ?? 0);
        $sisaTagihan = $totalTagihan - ($order->dp_amount ?? 0);
        
        if ($sisaTagihan <= 0) {
            $infoPembayaran = "✨ *Status Pembayaran:* LUNAS\nTerima kasih sudah melakukan pembayaran penuh. Sampai jumpa di toko! 👋";
        } else {
            $formatSisa = number_format($sisaTagihan, 0, ',', '.');
            $infoPembayaran = "⚠️ *Informasi Pembayaran:*\nMasih ada sisa tagihan sebesar: *Rp {$formatSisa}*";
        }
        
        if($order->status == 'Selesai') {
            $template = DB::table('settings')->where('key', 'wa_template_selesai')->first();
            $msgTemplate = $template->value ?? "✅ *Pesanan Selesai & Diambil!* ✅\n\nTerima kasih banyak *{nama}*.\nID: *#{id_pesanan}*";
        } elseif($order->status == 'Bisa Diambil') {
            $template = DB::table('settings')->where('key', 'wa_template_siap')->first();
            $msgTemplate = $template->value ?? "✅ *Pesanan Siap Diambil!* ✅\n\nHalo *{nama}*,\nKabar baik! Pesanan Anda dengan ID *{id_pesanan}* telah selesai diproduksi dan sudah bisa diambil di lokasi.\n\n{info_pembayaran}";
        } else {
            $template = DB::table('settings')->where('key', 'wa_template_update')->first();
            $msgTemplate = $template->value ?? "📢 *Update Progres Pesanan* 📢\n\nHalo *{nama}*, ID *{id_pesanan}* tahap: *{status}*";
        }

        $isiPesan = str_replace(
            ['{nama}', '{id_pesanan}', '{status}', '{estimasi}', '{info_pembayaran}'],
            [$order->customer_name, $order->order_id, $order->status, $estimasi, $infoPembayaran],
            $msgTemplate
        );

        $this->sendWA($order->wa_number, $isiPesan);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'new_status' => $order->status,
                'dp_amount' => number_format($order->dp_amount, 0, ',', '.'),
            ]);
        }
        return redirect()->back()->with('success', 'Status diperbarui!');
    }

    public function show($id) { return response()->json(Order::findOrFail($id)); }

    public function edit($id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $order = Order::findOrFail($id);
        $categories = Category::where('is_active', true)->get();
        return view('admin.edit', compact('order', 'categories'));
    }

    public function updateAll(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $order = Order::findOrFail($id);
        $order->update([
            'customer_name' => $request->customer_name,
            'wa_number'     => $request->wa_number,
            'product'       => $request->product,
            'material'      => $request->material,
            'finishing'     => $request->finishing,
            'width'         => $request->width,
            'height'        => $request->height,
            'quantity'      => $request->quantity,
            'target_time'   => $request->target_time,
            'price'         => $request->price,
            'dp_amount'     => $request->dp_amount,
            'description'   => $request->description,
        ]);
        return redirect()->route('admin.index')->with('success', 'Berhasil diperbarui!');
    }

    public function destroy($id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $order = Order::findOrFail($id);
        $order->delete();
        return response()->json(['success' => true]);
    }

    public function banners() 
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $banners = Banner::latest()->get(); 
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.banners', compact('banners', 'settings'));
    }

    public function updateSettings(Request $request)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $inputs = $request->except('_token');
        foreach ($inputs as $key => $value) {
            Setting::updateOrCreate(['key' => $key], ['value' => $value]);
        }
        return redirect()->back()->with('success', 'Pengaturan Berhasil Diperbarui!');
    }

    public function storeBanner(Request $request)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $request->validate(['image' => 'required|image|mimes:jpeg,png,jpg|max:2048']);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('/uploads/banners'), $name);
            Banner::create(['image_path' => $name]);
        }
        return redirect()->back()->with('success', 'Banner diunggah!');
    }

    public function destroyBanner($id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $banner = Banner::findOrFail($id);
        if(file_exists(public_path('uploads/banners/'.$banner->image_path))){
            unlink(public_path('uploads/banners/'.$banner->image_path));
        }
        $banner->delete();
        return redirect()->back()->with('success', 'Banner dihapus!');
    }

    public function checkStatus(Request $request) 
    {
        $orderId = $request->query('order_id');
        $orders = Order::where('order_id', 'like', "$orderId%")->get();
        if ($orders->isEmpty()) return redirect()->back()->with('error', 'ID tidak ditemukan.');

        $firstOrder = $orders->first();
        $snapToken = null;
        $settings = Setting::pluck('value', 'key')->toArray();

        if ($firstOrder->status == 'Menunggu Konfirmasi' && $firstOrder->dp_amount == 0 && $firstOrder->pay_type != 'cod') {
            Config::$serverKey = 'SB-Mid-server-yE6WWVnrRAiU42QZD0QkNmcg';
            Config::$isProduction = false;
            Config::$isSanitized = true;
            Config::$is3ds = true;

            $grandTotal = $orders->sum('price');
            $billToPay = ($firstOrder->pay_type == 'dp') ? ($grandTotal * 0.4) : $grandTotal;

            $params = [
                'transaction_details' => ['order_id' => $firstOrder->order_id . '-' . time(), 'gross_amount' => (int)$billToPay],
                'customer_details' => ['first_name' => $firstOrder->customer_name, 'phone' => $firstOrder->wa_number],
                'callbacks' => ['finish' => route('order.check', ['order_id' => $orderId])]
            ];
            try { $snapToken = Snap::getSnapToken($params); } catch (\Exception $e) {}
        }
        return view('hasil_status', compact('orders', 'orderId', 'snapToken', 'settings'));
    }

    public function sendWA($target, $pesan) 
    {
        $target = preg_replace('/^0/', '62', $target);
        $url = 'http://localhost:3000/send-message'; 
        $curl = curl_init();
        $data = ['target' => $target, 'message' => $pesan];
        curl_setopt_array($curl, array(
            CURLOPT_URL => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query($data),
            CURLOPT_HTTPHEADER => array('Content-Type: application/x-www-form-urlencoded'),
        ));
        curl_exec($curl);
        curl_close($curl);
    }
    
    public function produksi(Request $request) 
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $query = Order::query();
        $statusFilter = $request->query('status_filter', 'Sedang Dicetak');
        $query->where('status', $statusFilter);
        if ($request->filled('filter_ukuran')) {
            $ukuran = $request->filter_ukuran;
            $query->where(function($q) use ($ukuran) { $q->where('width', $ukuran)->orWhere('height', $ukuran); });
        }
        $orders = $query->orderBy('target_time', 'asc')->get();
        $stats = [
            'total'   => Order::count(),
            'proses'  => Order::whereIn('status', ['Proses Desain', 'Sedang Dicetak', 'Menunggu Konfirmasi'])->count(),
            'siap'    => Order::where('status', 'Bisa Diambil')->count(),
            'selesai' => Order::where('status', 'Selesai')->count(),
        ];
        return view('admin.produksi', compact('orders', 'stats'));
    }

    public function togglePrinted(Request $request, $id)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        try {
            $order = Order::findOrFail($id);
            $order->is_printed = $request->is_printed;
            $order->save();
            return response()->json(['success' => true]);
        } catch (\Exception $e) { return response()->json(['success' => false], 500); }
    }

    public function users() 
    { 
        if (Auth::user()->role !== 'owner') { abort(403, 'Hanya Owner yang bisa akses.'); }
        return view('admin.users', ['users' => User::all()]); 
    }

    public function settings() 
    { 
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { abort(403); }
        return view('admin.settings', ['categories' => Category::all()]); 
    }

    public function editCategory($id)
    {
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { 
            abort(403, 'Akses Terbatas untuk Pengurus.'); 
        }
        $category = Category::findOrFail($id);
        return view('admin.settings.category_edit', compact('category'));
    }

    public function storeCategory(Request $request) {
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { abort(403); }
        $request->validate(['name' => 'required', 'unit' => 'required', 'price' => 'required|numeric']);
        Category::create(['name' => $request->name, 'unit' => $request->unit, 'price' => $request->price, 'is_active' => true]);
        return redirect()->back()->with('success', 'Kategori ditambahkan!');
    }

    public function updateCategory(Request $request, $id) {
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { abort(403); }
        $category = Category::findOrFail($id);
        $category->update($request->all());
        return redirect()->route('settings.index')->with('success', 'Kategori diperbarui!');
    }

    public function destroyCategory($id) {
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { abort(403); }
        Category::destroy($id);
        return redirect()->back()->with('success', 'Kategori dihapus!');
    }

    public function updatePrices(Request $request) 
    {
        if (!in_array(Auth::user()->role, ['admin', 'owner'])) { abort(403); }
        foreach ($request->prices as $id => $values) {
            $category = Category::find($id);
            if ($category) {
                $category->update([
                    'price'          => $values['normal'],
                    'price_reseller' => $values['reseller'] ?? $category->price_reseller,
                ]);
            }
        }
        return redirect()->back()->with('success', 'Harga berhasil diperbarui!');
    }

    public function fileManager()
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        $bannerFiles = File::files(public_path('uploads/banners'));
        $designFiles = File::files(public_path('uploads/designs'));
        $activeBanners = Banner::pluck('image_path')->toArray();
        $activeDesigns = Order::pluck('file_desain')->toArray();
        return view('admin.file_manager', compact('bannerFiles', 'designFiles', 'activeBanners', 'activeDesigns'));
    }

    public function bulkDeleteFiles(Request $request)
    {
        if (Auth::user()->role !== 'admin') { abort(403); }
        if (!$request->files_to_delete) return redirect()->back()->with('error', 'Pilih file dulu');
        foreach ($request->files_to_delete as $filePath) {
            if (File::exists(public_path($filePath))) File::delete(public_path($filePath));
        }
        return redirect()->back()->with('success', count($request->files_to_delete) . ' file dibersihkan!');
    }
    
    public function bulkDelete(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        Order::whereIn('id', $request->ids)->delete();

        return response()->json([
            'success' => true
        ]);
    }
}