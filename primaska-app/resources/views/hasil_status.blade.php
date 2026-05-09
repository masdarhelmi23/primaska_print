<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pesanan #{{ $orderId }} - Primaska Digital Printing</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-XXXXXXXXXXXX"></script>

    <style>
        :root {
            --primary-color: #0d6efd;
            --success-color: #198754;
            --danger-color: #dc3545;
            --bg-light: #f8f9fa;
        }

        body { 
            background-color: var(--bg-light); 
            font-family: 'Inter', sans-serif; 
            color: #333;
            padding-top: 40px; 
            padding-bottom: 60px; 
        }

        .card { 
            border-radius: 24px; 
            border: none; 
            box-shadow: 0 10px 40px rgba(0,0,0,0.04); 
            margin-bottom: 25px;
            overflow: hidden;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 20px 25px;
        }

        .fw-800 { font-weight: 800; }
        .fw-700 { font-weight: 700; }

        .progress-container {
            background: #fff;
            padding: 30px;
            text-align: center;
        }

        .progress { 
            background-color: #eef2f7; 
            height: 12px !important;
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
            border: 1px solid #eee;
        }

        .label-muted {
            font-size: 0.75rem;
            color: #999;
            text-transform: uppercase;
            font-weight: 700;
            display: block;
            margin-bottom: 5px;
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

        .btn-back {
            color: #666;
            font-weight: 700;
            font-size: 0.85rem;
            text-decoration: none;
            transition: 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .btn-back:hover { color: var(--primary-color); }

        .wa-footer {
            background: #e9f7ef;
            border: 1px dashed #25d366;
            border-radius: 15px;
            padding: 15px;
            color: #198754;
        }

        /* Animasi berkedip lembut untuk tombol bayar */
        .btn-pay-now {
            animation: pulse-blue 2s infinite;
        }
        @keyframes pulse-blue {
            0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0.4); }
            70% { transform: scale(1.02); box-shadow: 0 0 0 10px rgba(13, 110, 253, 0); }
            100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(13, 110, 253, 0); }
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
                <h1 class="fw-800 display-6 mb-2">Tracking Pesanan</h1>
                <p class="text-muted">ID Transaksi <span class="text-primary fw-bold">#{{ $orderId }}</span></p>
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
                    <p class="text-muted small mt-2 mb-0">Update terakhir: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</p>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header d-flex align-items-center gap-2">
                    <i class="bi bi-box-seam-fill text-primary"></i>
                    <h6 class="mb-0 fw-700">Rincian Item Cetak</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr class="bg-light">
                                    <th class="ps-4">Deskripsi Produk</th>
                                    <th class="text-center pe-4">Ukuran / Qty</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($orders as $item)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-700 text-dark mb-1">{{ $item->material }}</div>
                                        <div class="badge bg-light text-primary border-0 rounded-pill fw-600" style="font-size: 0.65rem;">
                                            <i class="bi bi-stars me-1"></i>{{ $item->finishing ?? 'Tanpa Finishing' }}
                                        </div>
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="fw-700 text-dark">
                                            @if($item->width > 0)
                                                {{ $item->width }}×{{ $item->height }} <small class="text-muted">cm</small>
                                            @else
                                                Pcs
                                            @endif
                                        </div>
                                        <small class="text-muted">Jumlah: {{ $item->quantity }}x</small>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-dark text-white d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-credit-card-2-back-fill text-info"></i>
                    <h6 class="mb-0 fw-700">Informasi Keuangan</h6>
                </div>
                <div class="card-body p-4">
                    
                    @if($currentStatus == 'Menunggu Konfirmasi' && $amountPaid == 0 && $payType != 'cod')
                        <div class="text-center p-4 rounded-4" style="background: #fff8eb; border: 1px solid #ffeeba;">
                            <div class="text-warning mb-3">
                                <i class="bi bi-exclamation-triangle-fill fs-1"></i>
                                <h5 class="fw-800 mt-2">Menunggu Pembayaran {{ strtoupper($payType) }}</h5>
                                <p class="text-muted small">Anda belum menyelesaikan pembayaran. Silakan klik tombol di bawah untuk melanjutkan pembayaran invoice.</p>
                            </div>

                            <div class="card border-0 shadow-sm mx-auto mb-4" style="max-width: 320px;">
                                <div class="card-body p-3">
                                    <span class="label-muted text-primary">Tagihan Invoice</span>
                                    <h2 class="fw-800 text-dark mb-1">Rp {{ number_format($billToPay, 0, ',', '.') }}</h2>
                                    @if($payType == 'dp')
                                        <small class="text-muted">Metode: Down Payment (40%)</small>
                                    @else
                                        <small class="text-muted">Metode: Lunas (Full Payment)</small>
                                    @endif
                                </div>
                            </div>

                            @if(isset($snapToken) && $snapToken)
                                <button class="btn btn-primary btn-lg w-100 fw-800 rounded-pill shadow btn-pay-now py-3" onclick="window.snap.pay('{{ $snapToken }}')">
                                    <i class="bi bi-wallet2 me-2"></i> LANJUTKAN PEMBAYARAN
                                </button>
                                <p class="mt-3 x-small text-muted"><i class="bi bi-shield-lock-fill"></i> Pembayaran Aman via Midtrans Payment Gateway</p>
                            @else
                                <div class="alert alert-danger rounded-pill fw-bold small">TOKEN PEMBAYARAN TIDAK DITEMUKAN. HUBUNGI ADMIN.</div>
                            @endif
                        </div>

                    @else
                        <div class="row g-3 mb-4 text-center">
                            <div class="col-md-4">
                                <div class="billing-stat border shadow-sm">
                                    <span class="label-muted">Total Tagihan</span>
                                    <span class="fw-800 fs-5">Rp {{ number_format($grandTotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="billing-stat border shadow-sm">
                                    <span class="label-muted text-success">Sudah Dibayar</span>
                                    <span class="fw-800 fs-5 text-success">Rp {{ number_format($amountPaid, 0, ',', '.') }}</span>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="billing-stat border bg-light shadow-sm" style="border: 2px dashed #ffc107 !important;">
                                    <span class="label-muted text-danger">Sisa Tagihan</span>
                                    <span class="fw-800 fs-5 text-danger">Rp {{ number_format($remainingBill > 0 ? $remainingBill : 0, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="text-center p-4 rounded-4" style="background: #f8f9fa; border: 1px solid #eee;">
                            @if($currentStatus == 'Menunggu Konfirmasi' && $payType == 'cod')
                                <div class="text-info">
                                    <i class="bi bi-cash-stack fs-2"></i>
                                    <h5 class="fw-800 mt-2">Metode Bayar di Toko (COD)</h5>
                                    <p class="mb-0 small">Siapkan pembayaran sebesar <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong> saat pengambilan barang.</p>
                                </div>
                            @elseif($amountPaid > 0 && $remainingBill > 0)
                                <div class="text-primary">
                                    <i class="bi bi-patch-check-fill fs-2"></i>
                                    <h5 class="fw-800 mt-2">Uang Muka (DP) Diterima</h5>
                                    <p class="mb-0 small">Pesanan Anda sedang kami kerjakan. Sisa pembayaran dilakukan saat barang diambil.</p>
                                </div>
                            @elseif($amountPaid >= $grandTotal && $grandTotal > 0)
                                <div class="text-success">
                                    <i class="bi bi-check-circle-fill fs-2"></i>
                                    <h4 class="fw-800 mt-2">Pembayaran Lunas!</h4>
                                    <p class="mb-0 small">Terima kasih, pesanan Anda sudah dibayar penuh.</p>
                                </div>
                            @endif
                        </div>
                    @endif
                </div>

                <div class="card-footer bg-white border-0 p-4 pt-0">
                    <div class="wa-footer d-flex align-items-center justify-content-center gap-3">
                        <i class="bi bi-whatsapp fs-4"></i>
                        <<div>
    <span class="d-block fw-700 mb-0">Butuh bantuan atau konfirmasi manual?</span>
    <a href="https://wa.me/{{ $settings['wa_number'] ?? '628123456789' }}?text=Halo%20Admin%20Primaska,%20saya%20butuh%20bantuan%20terkait%20pembayaran%20saya" 
       class="text-success fw-800 text-decoration-none small">
        HUBUNGI ADMIN PRIMASKA &rarr;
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