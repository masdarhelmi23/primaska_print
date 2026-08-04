<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan #{{ $orderId }} - Primaska Digital Printing</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-XXXXXXXXXXXX"></script>

    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
        }

        /* Background Modern dengan Soft Mesh Gradient */
        body { 
            background-color: #e0f2fe;
            background-image: 
                radial-gradient(at 0% 0%, rgba(56, 189, 248, 0.4) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(129, 140, 248, 0.4) 0px, transparent 50%),
                radial-gradient(at 100% 100%, rgba(56, 189, 248, 0.4) 0px, transparent 50%),
                radial-gradient(at 0% 100%, rgba(129, 140, 248, 0.4) 0px, transparent 50%);
            background-attachment: fixed;
            font-family: 'Inter', sans-serif; 
            color: #333;
            padding-top: 40px; 
            padding-bottom: 60px;
            min-height: 100vh;
        }

        /* Glassmorphism Effect pada Card */
        .card { 
            border-radius: 24px; 
            border: 1px solid rgba(255, 255, 255, 0.6); 
            box-shadow: 0 15px 35px rgba(0,0,0,0.05); 
            margin-bottom: 25px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .card-header {
            background-color: rgba(255, 255, 255, 0.6);
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 25px;
        }

        .fw-800 { font-weight: 800; }
        .fw-700 { font-weight: 700; }
        .fw-600 { font-weight: 600; }
        .fw-500 { font-weight: 500; }

        .progress-container {
            padding: 30px;
            text-align: center;
        }

        .progress { 
            background-color: #eef2f7; 
            height: 14px !important;
            border-radius: 50px;
            box-shadow: inset 0 2px 4px rgba(0,0,0,0.05);
            margin-bottom: 15px;
        }

        .progress-bar { 
            font-weight: 700; 
            font-size: 0.9rem; 
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }

        .billing-stat {
            padding: 15px;
            border-radius: 18px;
            background: #fff;
            transition: 0.3s;
            text-align: center;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .billing-stat:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.04) !important;
        }

        .label-muted {
            font-size: 0.75rem;
            color: #888;
            text-transform: uppercase;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
            letter-spacing: 0.5px;
        }

        .status-pill { 
            padding: 8px 20px; 
            border-radius: 50px; 
            font-weight: 800; 
            font-size: 0.75rem; 
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        /* Tombol Back Disesuaikan dengan Background Baru */
        .btn-back {
            color: #555;
            font-weight: 700;
            font-size: 0.9rem;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.8);
            padding: 10px 18px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.04);
            border: 1px solid rgba(255,255,255,0.9);
        }
        .btn-back:hover { 
            color: var(--primary-color);
            background: #fff;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(13, 110, 253, 0.15);
        }

        .wa-footer {
            background: #e9f7ef;
            border: 1px dashed #25d366;
            border-radius: 15px;
            padding: 15px;
            color: #198754;
            transition: 0.3s;
        }
        .wa-footer:hover {
            background: #d4f0df;
        }

        /* Animasi berkedip lembut untuk tombol bayar */
        .btn-pay-now {
            animation: pulse-blue 2s infinite;
            transition: all 0.3s ease;
        }
        .btn-pay-now:hover {
            animation: none;
            transform: scale(1.02);
        }
        
        @keyframes pulse-blue {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
            70% { transform: scale(1.02); box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
        }

        /* Penyesuaian teks judul di atas agar lebih kontras dengan background */
        .page-title {
            color: #1e293b;
            text-shadow: 0 2px 10px rgba(255,255,255,0.7);
        }
    </style>
</head>
<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex justify-content-between align-items-center mb-4 px-2">
                <a href="/" class="btn-back">
                    <i class="bi bi-arrow-left-circle-fill fs-5"></i> Kembali ke Beranda
                </a>
                <span class="badge bg-white text-primary border shadow-sm px-3 py-2 rounded-pill fw-700">
                    Primaska Digital Tracking
                </span>
            </div>

            <div class="text-center mb-5">
                <h1 class="fw-800 display-6 mb-2 page-title">Tracking Pesanan</h1>
                <p class="fw-500" style="color: #475569;">ID Transaksi <span class="text-primary fw-bold bg-white px-3 py-1 ms-1 rounded-pill shadow-sm border">#{{ $orderId }}</span></p>
            </div>

            @php 
                $firstOrder = $orders->first();
                $currentStatus = $firstOrder->status; 
                $payType = $firstOrder->pay_type; 
                
                $grandTotal = $orders->sum('price');
                $amountPaid = $orders->sum('dp_amount'); 
                $remainingBill = $grandTotal - $amountPaid;

                // Hitung Tagihan yang Harus Dibayar Sekarang (Khusus Invoice Belum Lunas)
                // DP 40% (0.4) atau Full 100% (1)
                $billToPay = ($payType == 'dp') ? ($grandTotal * 0.4) : $grandTotal;

                $percent = 0;
                $color = 'bg-primary';
                if($currentStatus == 'Menunggu Konfirmasi') { $percent = 20; $color = 'bg-warning text-dark'; }
                elseif($currentStatus == 'Pesanan Masuk') { $percent = 35; $color = 'bg-info text-white'; }
                elseif($currentStatus == 'Proses Desain') { $percent = 55; $color = 'bg-primary'; }
                elseif($currentStatus == 'Sedang Dicetak') { $percent = 75; $color = 'bg-primary'; }
                elseif($currentStatus == 'Bisa Diambil') { $percent = 90; $color = 'bg-primary'; }
                elseif($currentStatus == 'Selesai') { $percent = 100; $color = 'bg-success'; }
            @endphp

            <div class="card">
                <div class="progress-container">
                    <div class="d-flex justify-content-between align-items-end mb-3">
                        <div class="text-start">
                            <span class="label-muted">Status Produksi</span>
                            <h4 class="fw-800 mb-0 text-dark">{{ $currentStatus }}</h4>
                        </div>
                        <div class="text-end">
                            <span class="fw-800 fs-4 text-primary">{{ $percent }}%</span>
                        </div>
                    </div>
                    <div class="progress shadow-sm">
                        <div class="progress-bar progress-bar-striped progress-bar-animated {{ $color }}" role="progressbar" style="width: {{ $percent }}%"></div>
                    </div>
                    <p class="text-muted small mt-3 mb-0 fw-500"><i class="bi bi-clock-history me-1"></i> Update terakhir: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill text-primary fs-5"></i>
                    <h6 class="mb-0 fw-700">Rincian Item Cetak</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0" style="background: transparent;">
                            <thead>
                                <tr style="background-color: rgba(0,0,0,0.02);">
                                    <th class="ps-4 py-3 border-0">Deskripsi Produk</th>
                                    <th class="text-center pe-4 py-3 border-0">Ukuran / Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $item)
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-700 text-dark mb-1">{{ $item->material }}</div>
                                        <div class="badge bg-light text-primary border rounded-pill fw-600" style="font-size: 0.7rem;">
                                            <i class="bi bi-stars me-1"></i>{{ $item->finishing ?? 'Tanpa Finishing' }}
                                        </div>
                                    </td>
                                    <td class="text-center pe-4 py-3">
                                        <div class="fw-700 text-dark">
                                            @if($item->width > 0)
                                                {{ $item->width }}×{{ $item->height }} <small class="text-muted fw-600">cm</small>
                                            @else
                                                Pcs
                                            @endif
                                        </div>
                                        <small class="text-muted fw-600">Jumlah: {{ $item->quantity }}x</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-dark text-white d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-credit-card-2-back-fill text-info fs-5"></i>
                    <h6 class="mb-0 fw-700">Informasi Keuangan</h6>
                </div>
                <div class="card-body p-4">
                    
                    @if($currentStatus == 'Menunggu Konfirmasi' && $amountPaid == 0 && $payType != 'cod')
                        <div class="text-center p-4 rounded-4" style="background: #fff8eb; border: 1px solid #ffeeba;">
                            <div class="text-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill" style="font-size: 3rem;"></i>
                                <h5 class="fw-800 mt-3">Menunggu Pembayaran {{ strtoupper($payType) }}</h5>
                                <p class="text-muted small px-3">Anda belum menyelesaikan pembayaran. Silakan klik tombol di bawah untuk melanjutkan pembayaran invoice.</p>
                            </div>

                            <div class="card border-0 shadow-sm mx-auto mb-4 bg-white" style="max-width: 320px;">
                                <div class="card-body p-4">
                                    <span class="label-muted text-primary">Tagihan Invoice</span>
                                    <h2 class="fw-800 text-dark mb-1">Rp {{ number_format($billToPay, 0, ',', '.') }}</h2>
                                    @if($payType == 'dp')
                                        <span class="badge bg-light text-dark border mt-2">Metode: Down Payment (40%)</span>
                                    @else
                                        <span class="badge bg-light text-dark border mt-2">Metode: Lunas (Full Payment)</span>
                                    @endif
                                </div>
                            </div>

                            @if(isset($snapToken) && $snapToken)
                                <button class="btn btn-primary btn-lg w-100 fw-800 rounded-pill shadow btn-pay-now py-3" onclick="window.snap.pay('{{ $snapToken }}')">
                                    <i class="bi bi-wallet2 me-2"></i> LANJUTKAN PEMBAYARAN
                                </button>
                                <p class="mt-3 mb-0 small text-muted fw-600"><i class="bi bi-shield-lock-fill text-success me-1"></i> Pembayaran Aman via Midtrans Payment Gateway</p>
                            @else
                                <div class="alert alert-danger rounded-pill fw-bold small mb-0 shadow-sm">TOKEN PEMBAYARAN TIDAK DITEMUKAN. HUBUNGI ADMIN.</div>
                            @endif
                        </div>

                    @else
                        <div class="row g-3 mb-4 text-center">
                            <div class="col-md-4">
                                <div class="billing-stat">
                                    <span class="label-muted">Total Tagihan</span>
                                    <span class="fw-800 fs-5 text-dark">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="billing-stat" style="background: #f8fff9; border-color: #d1e7dd;">
                                    <span class="label-muted text-success">Sudah Dibayar</span>
                                    <span class="fw-800 fs-5 text-success">Rp {{ number_format($amountPaid, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="billing-stat" style="background: #fffdf7; border: 2px dashed #ffc107 !important;">
                                    <span class="label-muted text-danger">Sisa Tagihan</span>
                                    <span class="fw-800 fs-5 text-danger">Rp {{ number_format($remainingBill > 0 ? $remainingBill : 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-center p-4 rounded-4" style="background: #f8f9fa; border: 1px solid rgba(0,0,0,0.05);">
                            @if($currentStatus == 'Menunggu Konfirmasi' && $payType == 'cod')
                                <div class="text-info">
                                    <i class="bi bi-cash-stack" style="font-size: 3rem;"></i>
                                    <h5 class="fw-800 mt-3 text-dark">Metode Bayar di Toko (COD)</h5>
                                    <p class="mb-0 text-muted">Siapkan pembayaran sebesar <strong class="text-dark">Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong> saat pengambilan barang.</p>
                                </div>
                            @elseif($amountPaid > 0 && $remainingBill > 0)
                                <div class="text-primary">
                                    <i class="bi bi-patch-check-fill" style="font-size: 3rem;"></i>
                                    <h5 class="fw-800 mt-3 text-dark">Uang Muka (DP) Diterima</h5>
                                    <p class="mb-0 text-muted">Pesanan Anda sedang kami kerjakan. Sisa pembayaran dilakukan saat barang diambil.</p>
                                </div>
                            @elseif($amountPaid >= $grandTotal && $grandTotal > 0)
                                <div class="text-success">
                                    <i class="bi bi-check-circle-fill" style="font-size: 3rem;"></i>
                                    <h4 class="fw-800 mt-3">Pembayaran Lunas!</h4>
                                    <p class="mb-0 text-muted">Terima kasih, pesanan Anda sudah dibayar penuh.</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-transparent border-0 p-4 pt-0">
                    <div class="wa-footer d-flex align-items-center justify-content-center gap-3 shadow-sm">
                        <i class="bi bi-whatsapp fs-3"></i>
                        <div>
                            <span class="d-block fw-700 text-dark mb-1" style="font-size: 0.9rem;">Butuh bantuan atau konfirmasi manual?</span>
                            <a href="https://wa.me/{{ $settings['wa_number'] ?? '628123456789' }}?text=Halo%20Admin%20Primaska,%20saya%20butuh%20bantuan%20terkait%20pembayaran%20saya" 
                               class="text-success fw-800 text-decoration-none" style="font-size: 0.85rem;">
                                HUBUNGI ADMIN PRIMASKA <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>