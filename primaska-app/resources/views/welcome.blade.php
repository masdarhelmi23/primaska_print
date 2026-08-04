<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primaska Digital Printing - Solusi Cetak MMT & Stiker</title>
    <link rel="icon" type="image/png" href="{{ asset('img/primaska.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #004bb5;
            --accent: #05abd4;
        }

        /* --- BACKGROUND SESUAI GAMBAR --- */
        body { 
            font-family: 'Inter', sans-serif; 
            /* Gradasi biru muda ke ungu/putih pucat seperti di gambar */
            background: linear-gradient(135deg, #d6efff 0%, #e8eaf6 100%);
            background-attachment: fixed;
            line-height: 1.5;
            color: #2b3440;
            min-height: 100vh;
        }
        
        /* --- HERO SECTION --- */
        .hero-section { 
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%); 
            color: white; 
            padding: 150px 0 90px 0; 
            border-radius: 0 0 50px 50px; 
            position: relative;
            box-shadow: 0 10px 30px rgba(13, 110, 253, 0.2);
            overflow: hidden;
        }

        .hero-section::before, .hero-section::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
        }
        .hero-section::before { width: 300px; height: 300px; top: -50px; left: -100px; }
        .hero-section::after { width: 400px; height: 400px; bottom: -150px; right: -100px; }

        /* --- LOGO TERPUSAT --- */
        .logo-container {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 40px;
            z-index: 1100;
            width: auto;
        }
        .logo-wrapper {
            background: rgba(255, 255, 255, 0.95); 
            backdrop-filter: blur(10px);
            padding: 12px 30px;
            border-radius: 100px; 
            display: flex;
            align-items: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15); 
            /* Outline diperjelas */
            border: 1px solid rgba(13, 110, 253, 0.3);
            white-space: nowrap;
            transition: all 0.3s ease;
        }
        .logo-wrapper:hover {
            transform: translateY(-3px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        .logo-box {
            border: 3px solid var(--accent); 
            padding: 6px;
            border-radius: 50%;
            margin-right: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }
        .logo-img { height: 50px; width: 50px; object-fit: contain; }
        
        .brand-text-group {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 1;
        }
        .brand-main {
            font-size: 2.2rem;
            font-weight: 900;
            color: #1e293b;
            letter-spacing: -1px;
            margin: 0;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 1rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: 2px;
            text-transform: uppercase;
            margin-top: 3px;
        }

        /* --- TRACKING BOX --- */
        .tracking-box { 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(15px);
            border-radius: 24px; 
            padding: 40px; 
            margin-top: -65px; 
            box-shadow: 0 15px 40px rgba(0,0,0,0.08); 
            position: relative;
            z-index: 10;
            /* Outline diperjelas agak biru terang */
            border: 2px solid rgba(13, 110, 253, 0.2);
        }

        .tracking-input {
            background: #ffffff !important;
            /* Garis input dipertebal dan diperjelas */
            border: 2px solid #a0aec0 !important;
            box-shadow: none !important;
            transition: all 0.3s ease;
        }
        .tracking-input:focus {
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15) !important;
        }

        /* --- SECTION TITLE --- */
        .section-title { 
            font-weight: 800; 
            color: #1e293b; 
            margin-bottom: 35px; 
            position: relative; 
            display: inline-block;
        }
        .section-title::after { 
            content: ''; 
            width: 60%; 
            height: 4px; 
            background: var(--primary); 
            position: absolute; 
            bottom: -10px; 
            left: 0; 
            border-radius: 50px;
        }

        /* --- KOTAK PROMO --- */
        .card-promo { 
            /* Outline kartu diperjelas agar tidak samar */
            border: 1px solid rgba(13, 110, 253, 0.2); 
            border-radius: 24px; 
            transition: all 0.4s ease; 
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
        }
        .card-promo:hover { 
            transform: translateY(-8px); 
            background: rgba(255, 255, 255, 1);
            border-color: var(--primary);
            box-shadow: 0 20px 40px rgba(13,110,253,0.1) !important; 
        }

        /* --- DAFTAR HARGA --- */
        .table-price-wrapper {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 24px;
            padding: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            /* Outline pembungkus tabel diperjelas */
            border: 1px solid rgba(13, 110, 253, 0.2);
        }
        .table-price { font-size: 15px; margin: 0; }
        .table-price th { background-color: #1e293b !important; color: white !important; font-weight: 700; border: none; }
        .table-price th:first-child { border-top-left-radius: 16px; }
        .table-price th:last-child { border-top-right-radius: 16px; }
        .table-price td { border-bottom: 1px solid #e2e8f0; border-top: none; border-left: none; border-right: none; vertical-align: middle; }
        .table-price tr:last-child td { border-bottom: none; }

        /* --- GALERI FOTO --- */
        .img-gallery {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 20px;
            transition: all 0.4s ease;
            cursor: pointer;
            /* Outline bingkai foto diperjelas */
            border: 3px solid rgba(255, 255, 255, 0.9);
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }
        .img-gallery:hover {
            transform: scale(1.03) translateY(-5px);
            border-color: var(--primary);
            box-shadow: 0 15px 30px rgba(13, 110, 253, 0.15);
        }

        /* Map Styling */
        .map-container { 
            border-radius: 24px; 
            overflow: hidden; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.06); 
            /* Border map diperjelas */
            border: 4px solid rgba(255, 255, 255, 0.9); 
        }

        /* Floating WA */
        .wa-container { position: fixed; bottom: 30px; right: 30px; z-index: 1000; display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .floating-wa { width: 65px; height: 65px; background-color: #25d366; color: #FFF; border-radius: 50px; display: flex; align-items: center; justify-content: center; font-size: 32px; box-shadow: 0 10px 25px rgba(37, 211, 102, 0.4); text-decoration: none; transition: all 0.3s ease; position: relative; }
        .floating-wa:hover { background-color: #128c7e; transform: scale(1.1) rotate(5deg); color: #FFF; }
        .wa-text { background: #ffffff; color: #128c7e; padding: 6px 14px; border-radius: 20px; font-size: 11px; font-weight: 800; box-shadow: 0 5px 15px rgba(0,0,0,0.1); white-space: nowrap; border: 1px solid rgba(37, 211, 102, 0.3); text-transform: uppercase; }
        .floating-wa::before { content: ''; position: absolute; width: 100%; height: 100%; background-color: #25d366; border-radius: 50px; z-index: -1; animation: pulse-wa 2s infinite; }
        @keyframes pulse-wa { 0% { transform: scale(1); opacity: 0.8; } 100% { transform: scale(1.5); opacity: 0; } }
    </style>
</head>
<body>

@php
    // Ambil Banner/Galeri dari database
    $banners = \App\Models\Banner::latest()->get();
@endphp

<!-- Modal Error -->
<div class="modal fade" id="idNotFoundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 28px; background: rgba(255,255,255,0.95); backdrop-filter: blur(10px); border: 2px solid rgba(220, 53, 69, 0.2);">
            <div class="modal-body text-center p-5">
                <div class="bg-danger bg-opacity-10 rounded-circle d-inline-flex p-4 mb-4">
                    <i class="bi bi-search text-danger" style="font-size: 3.5rem;"></i>
                </div>
                <h4 class="fw-bold mb-2 text-dark">ID TIDAK DITEMUKAN</h4>
                <p class="text-muted mb-4">Mohon maaf, ID Pesanan yang Anda masukkan salah atau belum terdaftar di sistem kami.</p>
                <button type="button" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold shadow-sm" data-bs-dismiss="modal">OKE, SAYA CEK LAGI</button>
            </div>
        </div>
    </div>
</div>

<section class="hero-section text-center">
    <div class="logo-container">
        <a href="/" class="text-decoration-none">
            <div class="logo-wrapper">
                <div class="logo-box">
                    <img src="{{ asset('img/primaska.png') }}" alt="Logo Primaska" class="logo-img">
                </div>
                <div class="brand-text-group">
                    <span class="brand-main">PRIMASKA</span>
                    <span class="brand-sub">DIGITAL PRINTING</span>
                </div>
            </div>
        </a>
    </div>

    <div class="container py-5 mt-5 position-relative" style="z-index: 5;">
        <h1 class="display-4 fw-black mt-4" style="font-weight: 900; text-shadow: 0 2px 10px rgba(0,0,0,0.1);">{{ $settings['promo_title'] ?? 'Cetak MMT & Stiker Berkualitas' }}</h1>
        <p class="lead opacity-100 fw-medium mt-3 px-md-5" style="color: #e0f2fe;">{{ $settings['promo_subtitle'] ?? 'Solusi percetakan digital profesional untuk segala kebutuhan promosi Anda.' }}</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-7 tracking-box">
            <h5 class="fw-bold mb-4 text-center text-dark"><i class="bi bi-box-seam text-primary me-2"></i> Cek Status Pesanan Anda</h5>
            <form action="{{ route('order.check') }}" method="GET" class="row g-3">
                <div class="col-sm-8">
                    <input type="text" name="order_id" class="form-control form-control-lg tracking-input rounded-pill px-4" placeholder="Masukkan ID Pesanan..." required>
                </div>
                <div class="col-sm-4">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm rounded-pill d-flex align-items-center justify-content-center gap-2">
                        <i class="bi bi-search"></i> Lacak
                    </button>
                </div>
            </form>
            <small class="text-muted d-block mt-3 text-center fw-medium">*Gunakan ID yang Anda terima melalui WhatsApp admin kami.</small>
        </div>
    </div>
</div>

<div class="container my-5 pt-3">
    <h3 class="section-title">Promo & Layanan Unggulan</h3>
    <div class="row g-4 text-center mt-2">
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 p-2">
                <div class="card-body py-4">
                    <div class="mb-3"><i class="bi bi-image text-primary" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold text-dark">{{ $settings['service_1_title'] ?? 'Cetak MMT' }}</h5>
                    <p class="text-muted small px-2 mb-0">{{ $settings['service_1_desc'] ?? 'Sehari jadi dan harga bersahabat mulai Rp 20.000/m².' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 p-2" style="border: 2px solid var(--primary);">
                <div class="position-absolute top-0 start-50 translate-middle badge rounded-pill bg-primary px-3 py-2 fw-bold shadow-sm">TERLARIS</div>
                <div class="card-body py-4">
                    <div class="mb-3"><i class="bi bi-sticky text-primary" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold text-primary">{{ $settings['service_2_title'] ?? 'Aneka Stiker' }}</h5>
                    <p class="text-muted small px-2 mb-0">{{ $settings['service_2_desc'] ?? 'Tersedia bahan Vinyl, Transparan, hingga Hologram mulai Rp 8.000.' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 p-2">
                <div class="card-body py-4">
                    <div class="mb-3"><i class="bi bi-printer text-primary" style="font-size: 2.5rem;"></i></div>
                    <h5 class="fw-bold text-dark">{{ $settings['service_3_title'] ?? 'Ivory A3+' }}</h5>
                    <p class="text-muted small px-2 mb-0">{{ $settings['service_3_desc'] ?? 'Print Kertas Ivory A3+ tebal hanya Rp 5.000/lbr.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 py-4">
    <div class="row align-items-center g-5">
        <div class="col-lg-7">
            <h3 class="section-title">Daftar Harga Terbaru</h3>
            <div class="table-price-wrapper mt-4">
                <div class="table-responsive">
                    <table class="table table-hover table-price mb-0 text-center">
                        <thead>
                            <tr>
                                <th class="py-3 px-4 text-start">Produk / Layanan</th>
                                <th class="py-3">Satuan</th>
                                <th class="py-3 px-4">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categories as $category)
                            <tr class="{{ str_contains(strtolower($category->name), 'ivory') ? 'bg-light' : '' }}">
                                <td class="py-3 fw-bold text-start ps-4 text-dark">{{ $category->name }}</td>
                                <td class="py-3 text-muted fw-medium">{{ $category->unit }}</td>
                                <td class="py-3 fw-bold {{ str_contains(strtolower($category->name), 'ivory') ? 'text-primary' : 'text-dark' }} pe-4">
                                    Rp {{ number_format($category->price, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-5 text-center">
            <div class="card border-0 p-5 shadow-lg rounded-4 text-white" style="background: linear-gradient(135deg, var(--primary) 0%, #05abd4 100%);">
                <div class="bg-white rounded-circle d-inline-flex p-3 mx-auto mb-4 text-primary shadow">
                    <i class="bi bi-cart-check-fill fs-1"></i>
                </div>
                <h4 class="fw-bold mb-3 text-white">Siap Untuk Cetak?</h4>
                <p class="mb-4 small opacity-75 fw-medium">Pesan dari rumah melalui sistem online kami. Upload desain, bayar, dan ambil saat barang sudah jadi. Lebih praktis dan hemat waktu!</p>
                <a href="{{ route('order.online_page') }}" class="btn btn-light text-primary btn-lg w-100 fw-bold shadow py-3 rounded-pill">
                    PESAN ONLINE SEKARANG
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 pt-3">
    <h3 class="section-title">Galeri Hasil Cetak</h3>
    <div class="row g-4 mt-2">
        @forelse($banners as $banner)
            <div class="col-md-4 col-6">
                <img src="{{ asset('uploads/banners/' . $banner->image_path) }}" 
                     class="img-gallery" 
                     alt="{{ $banner->title }}"
                     title="{{ $banner->title }}">
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <div class="bg-white p-4 rounded-4 shadow-sm d-inline-block border">
                    <i class="bi bi-images text-muted fs-1 mb-2"></i>
                    <p class="text-muted small fw-medium mb-0">Belum ada foto galeri untuk saat ini.</p>
                </div>
            </div>
        @endforelse
    </div>
</div>

<div class="container my-5 py-4">
    <h3 class="section-title text-center d-block mx-auto mb-5">Lokasi Workshop Kami</h3>
    <div class="map-container">
        <iframe 
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.531468917495!2d110.51322207500108!3d-7.406274992603848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a7b1f78a6e119%3A0x5dd9cd1da642548e!2sPrimaska%20Digital%20Printing!5e0!3m2!1sid!2sid!4v1771593279319!5m2!1sid!2sid" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<!-- Tombol WhatsApp Mengambang -->
<div class="wa-container">
    <a href="https://wa.me/{{ $settings['wa_number'] ?? '628123456789' }}?text=halo%20kak,%20saya%20mau%20konsultasi%20desain%0A" class="floating-wa" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>
    <div class="wa-text">Konsultasi & Pesan</div>
</div>

<footer class="bg-dark text-white py-5 mt-5" style="border-top: 5px solid var(--primary);">
    <div class="container text-center">
        <div class="mb-3">
            <img src="{{ asset('img/primaska.png') }}" alt="Primaska" height="40" class="opacity-75" style="filter: grayscale(1) brightness(2);">
        </div>
        <a href="{{ route('admin.index') }}" class="text-secondary text-decoration-none">
            <p class="mb-0 small fw-medium">© 2026 Primaska Digital Printing. Terpercaya & Berkualitas.</p>
        </a>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        @if(session('error'))
            var errorModal = new bootstrap.Modal(document.getElementById('idNotFoundModal'));
            errorModal.show();
        @endif
    });
</script>

</body>
</html>