<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primaska Digital Printing - Solusi Cetak MMT & Stiker</title>
    <link rel="icon" type="image/png" href="{{ asset('img/primaska.png') }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; line-height: 1.2; }
        
        /* --- HERO SECTION --- */
        .hero-section { 
            background: linear-gradient(135deg, #0d6efd 0%, #003d99 100%); 
            color: white; 
            padding: 140px 0 70px 0; 
            border-radius: 0 0 40px 40px; 
            position: relative;
        }

        /* --- LOGO TERPUSAT --- */
        .logo-container {
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 30px;
            z-index: 1100;
            width: auto;
        }
        .logo-wrapper {
            background: #ffffff; 
            padding: 15px 35px;
            border-radius: 25px; 
            display: flex;
            align-items: center;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2); 
            border: 1px solid rgba(0,0,0,0.05);
            white-space: nowrap;
        }
        .logo-box {
            border: 4px solid #05abd4; 
            padding: 8px;
            border-radius: 18px;
            margin-right: 22px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #fff;
        }
        .logo-img { height: 65px; width: auto; }
        
        .brand-text-group {
            display: flex;
            flex-direction: column;
            text-align: left;
            line-height: 0.85;
        }
        .brand-main {
            font-size: 2.8rem;
            font-weight: 900;
            color: #000000;
            letter-spacing: -1.5px;
            margin: 0;
            text-transform: uppercase;
        }
        .brand-sub {
            font-size: 1.3rem;
            font-weight: 700;
            color: #333;
            letter-spacing: 2.5px;
            text-transform: uppercase;
            margin-top: 5px;
        }

        /* --- TRACKING BOX --- */
        .tracking-box { 
            background: white; 
            border-radius: 20px; 
            padding: 35px; 
            margin-top: -55px; 
            box-shadow: 0 12px 35px rgba(0,0,0,0.12); 
            position: relative;
            z-index: 10;
        }

        /* --- KOTAK PROMO (Dibuat Rounded-4 agar tidak lancip) --- */
        .card-promo { border: none; border-radius: 25px; transition: 0.3s; overflow: hidden; }
        .card-promo:hover { transform: translateY(-5px); }
        .section-title { font-weight: 800; color: #212529; margin-bottom: 30px; position: relative; }
        .section-title::after { content: ''; width: 50px; height: 4px; background: #0d6efd; position: absolute; bottom: -10px; left: 0; }
        .table-price { font-size: 14px; line-height: 1.5; vertical-align: middle; }

        /* --- GALERI FOTO --- */
        .img-gallery {
            width: 100%;
            height: 250px;
            object-fit: cover;
            border-radius: 20px;
            transition: 0.4s;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }
        .img-gallery:hover {
            transform: scale(1.03);
            filter: brightness(0.9);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        /* Map Styling */
        .map-container { border-radius: 25px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.1); border: 5px solid white; }

        /* Floating WA */
        .wa-container { position: fixed; bottom: 30px; right: 30px; z-index: 1000; display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .floating-wa { width: 60px; height: 60px; background-color: #25d366; color: #FFF; border-radius: 50px; display: flex; align-items: center; justify-content: center; font-size: 32px; box-shadow: 2px 2px 15px rgba(0,0,0,0.3); text-decoration: none; transition: all 0.3s ease; position: relative; }
        .floating-wa:hover { background-color: #128c7e; transform: scale(1.1); color: #FFF; }
        .wa-text { background: #ffffff; color: #25d366; padding: 4px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; box-shadow: 0 4px 10px rgba(0,0,0,0.1); white-space: nowrap; border: 1px solid #25d366; text-transform: uppercase; }
        .floating-wa::before { content: ''; position: absolute; width: 100%; height: 100%; background-color: #25d366; border-radius: 50px; z-index: -1; animation: pulse-wa 2s infinite; }
        @keyframes pulse-wa { 0% { transform: scale(1); opacity: 0.7; } 100% { transform: scale(1.6); opacity: 0; } }
    </style>
</head>
<body>

@php
    // Ambil Banner/Galeri dari database
    $banners = \App\Models\Banner::latest()->get();
@endphp

<div class="modal fade" id="idNotFoundModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-body text-center p-5">
                <i class="bi bi-search text-danger mb-3" style="font-size: 3.5rem;"></i>
                <h4 class="fw-bold mb-2">ID TIDAK DITEMUKAN</h4>
                <p class="text-muted mb-4">Mohon maaf, ID Pesanan yang Anda masukkan salah atau belum terdaftar di sistem kami.</p>
                <button type="button" class="btn btn-danger btn-lg w-100 rounded-pill fw-bold" data-bs-dismiss="modal">OKE, SAYA CEK LAGI</button>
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

    <div class="container py-5 mt-5">
        <h1 class="display-4 fw-bold mt-4">{{ $settings['promo_title'] ?? 'Cetak MMT & Stiker Berkualitas' }}</h1>
        <p class="lead opacity-75">{{ $settings['promo_subtitle'] ?? 'Solusi percetakan digital profesional untuk segala kebutuhan promosi Anda.' }}</p>
    </div>
</section>

<div class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 tracking-box">
            <h5 class="fw-bold mb-3 text-center">🔍 Cek Status Pesanan dan Pembayaran</h5>
            <form action="{{ route('order.check') }}" method="GET" class="row g-2">
                <div class="col-8 col-md-9">
                    <input type="text" name="order_id" class="form-control form-control-lg border-2 rounded-pill px-4" placeholder="Masukkan ID Pesanan..." required>
                </div>
                <div class="col-4 col-md-3">
                    <button type="submit" class="btn btn-primary btn-lg w-100 fw-bold shadow-sm rounded-pill">Lacak</button>
                </div>
            </form>
            <small class="text-muted d-block mt-2 text-center">*Gunakan ID yang Anda terima melalui WhatsApp.</small>
        </div>
    </div>
</div>

<div class="container my-5">
    <h3 class="section-title">Promo & Layanan Unggulan</h3>
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 border-0 bg-white">
                <div class="card-body py-4">
                    
                    <h5 class="fw-bold">{{ $settings['service_1_title'] ?? 'Cetak MMT' }}</h5>
                    <p class="text-muted small px-2">{{ $settings['service_1_desc'] ?? 'Sehari jadi dan harga bersahabat mulai Rp 20.000/m².' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 border-0 bg-white border-primary border-top border-4">
                <div class="card-body py-4">
                    
                    <h5 class="fw-bold text-primary">{{ $settings['service_2_title'] ?? 'Aneka Stiker' }}</h5>
                    <p class="text-muted small px-2">{{ $settings['service_2_desc'] ?? 'Tersedia bahan Vinyl, Transparan, hingga Hologram mulai Rp 8.000.' }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card card-promo shadow-sm h-100 border-0 bg-white">
                <div class="card-body py-4">
                    
                    <h5 class="fw-bold">{{ $settings['service_3_title'] ?? 'Ivory A3+' }}</h5>
                    <p class="text-muted small px-2">{{ $settings['service_3_desc'] ?? 'Print Kertas Ivory A3+ tebal hanya Rp 5.000/lbr.' }}</p>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container my-5 py-4">
    <div class="row">
        <div class="col-md-7 mb-4">
            <h3 class="section-title">Daftar Harga Terbaru</h3>
            <div class="table-responsive shadow-sm rounded-4 mb-4">
                <table class="table table-bordered table-price bg-white mb-0 text-center">
                    <thead class="table-dark">
                        <tr>
                            <th class="py-3">Produk / Layanan</th>
                            <th class="py-3">Satuan</th>
                            <th class="py-3">Harga</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                        <tr class="{{ str_contains(strtolower($category->name), 'ivory') ? 'bg-light' : '' }}">
                            <td class="py-3 fw-bold text-start ps-4">{{ $category->name }}</td>
                            <td class="py-3 text-muted">{{ $category->unit }}</td>
                            <td class="py-3 fw-bold {{ str_contains(strtolower($category->name), 'ivory') ? 'text-primary' : '' }}">
                                Rp {{ number_format($category->price, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="col-md-5 text-center d-flex flex-column justify-content-center">
            <div class="card border-0 bg-white p-5 shadow rounded-4">
                <h4 class="fw-bold mb-4">Siap Cetak?</h4>
                <p class="text-muted mb-4 small">Pesan dari rumah melalui sistem online kami. Ambil saat sudah jadi, lebih hemat waktu!</p>
                <a href="{{ route('order.online_page') }}" class="btn btn-primary btn-lg w-100 mb-3 fw-bold shadow-sm py-3 rounded-pill">
                    🛒 Pesan Online Sekarang
                </a>
            </div>
        </div>
    </div>
</div>

<div class="container my-5">
    <h3 class="section-title">Galeri Hasil Cetak</h3>
    <div class="row g-3 mt-4">
        @forelse($banners as $banner)
            <div class="col-md-4 col-6">
                <img src="{{ asset('uploads/banners/' . $banner->image_path) }}" 
                     class="img-gallery shadow-sm" 
                     alt="{{ $banner->title }}"
                     title="{{ $banner->title }}">
            </div>
        @empty
            <div class="col-12 text-center py-4 text-muted small">Belum ada foto galeri.</div>
        @endforelse
    </div>
</div>

<div class="container my-5">
    <h3 class="section-title">Lokasi Workshop</h3>
    <div class="map-container">
        <iframe 
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.531468917495!2d110.51322207500108!3d-7.406274992603848!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a7b1f78a6e119%3A0x5dd9cd1da642548e!2sPrimaska%20Digital%20Printing!5e0!3m2!1sid!2sid!4v1771593279319!5m2!1sid!2sid" 
            width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
</div>

<div class="wa-container">
    <a href="https://wa.me/{{ $settings['wa_number'] ?? '628123456789' }}?text=halo%20kak,%20saya%20mau%20konsultasi%20desain%0A" class="floating-wa" target="_blank">
        <i class="bi bi-whatsapp"></i>
    </a>
    <div class="wa-text">Konsultasi Desain dan Pesan</div>
</div>

<footer class="bg-dark text-white py-5 mt-5 border-top border-primary border-4">
    <div class="container text-center">
        <a href="{{ route('admin.index') }}" class="text-secondary text-decoration-none">
            <p class="mb-0 small">© 2026 Primaska Digital Printing. Terpercaya & Berkualitas.</p>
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