@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold m-0 text-dark">Pusat Kendali Konten Web</h3>
            <p class="text-muted small mb-0">Kelola informasi promo, layanan unggulan, dan galeri foto.</p>
        </div>
        
        <div class="d-flex gap-2">
            @php
                // Logika deteksi file sampah untuk Badge Notifikasi
                $allFiles = \File::exists(public_path('uploads/banners')) ? \File::files(public_path('uploads/banners')) : [];
                $dbFiles = $banners->pluck('image_path')->toArray();
                $junkCount = 0;
                foreach($allFiles as $file) {
                    if(!in_array($file->getFilename(), $dbFiles)) {
                        $junkCount++;
                    }
                }
            @endphp

            <a href="{{ route('settings.wa') }}" class="btn btn-outline-primary rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-whatsapp me-2"></i> Atur Pesan WhatsApp
            </a>
            
            <a href="{{ route('admin.file_manager') }}" class="btn btn-outline-danger rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-folder2-open me-2"></i> Bersihkan File Sampah 
                @if($junkCount > 0)
                    <span class="badge bg-danger ms-1">{{ $junkCount }}</span>
                @endif
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold text-primary"><i class="bi bi-gear-fill me-2"></i> Pengaturan Promo & Kontak</h5>
        </div>
        <div class="card-body p-4">
            <form action="{{ route('admin.settings.update') }}" method="POST">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="small fw-bold">Judul Promo Utama</label>
                        <input type="text" name="promo_title" class="form-control shadow-none border-primary-subtle rounded-3" value="{{ $settings['promo_title'] ?? 'Cetak MMT & Stiker Berkualitas' }}">
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold">Nomor WhatsApp Admin (Format: 6281xxx)</label>
                        <input type="text" name="wa_number" class="form-control shadow-none border-primary-subtle rounded-3" value="{{ $settings['wa_number'] ?? '628123456789' }}">
                    </div>
                    <div class="col-md-12">
                        <label class="small fw-bold">Sub-judul / Deskripsi Promo</label>
                        <textarea name="promo_subtitle" class="form-control shadow-none border-primary-subtle rounded-3" rows="2">{{ $settings['promo_subtitle'] ?? 'Solusi percetakan digital profesional untuk segala kebutuhan promosi Anda.' }}</textarea>
                    </div>
                </div>
                
                <hr class="my-4 opacity-25">

                <h6 class="fw-bold mb-3 text-uppercase text-muted" style="font-size: 12px;">Edit 3 Kotak Layanan Unggulan</h6>
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 border border-primary-subtle border-opacity-50">
                            <label class="small fw-bold d-block mb-2">Layanan 1 (Contoh: Cetak MMT)</label>
                            <input type="text" name="service_1_title" class="form-control form-control-sm mb-2" value="{{ $settings['service_1_title'] ?? 'Cetak MMT' }}" placeholder="Judul">
                            <textarea name="service_1_desc" class="form-control form-control-sm" rows="2" placeholder="Deskripsi Singkat">{{ $settings['service_1_desc'] ?? 'Sehari jadi dan harga bersahabat mulai Rp 20.000/m².' }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 border border-success-subtle border-opacity-50">
                            <label class="small fw-bold d-block mb-2">Layanan 2 (Contoh: Aneka Stiker)</label>
                            <input type="text" name="service_2_title" class="form-control form-control-sm mb-2" value="{{ $settings['service_2_title'] ?? 'Aneka Stiker' }}" placeholder="Judul">
                            <textarea name="service_2_desc" class="form-control form-control-sm" rows="2" placeholder="Deskripsi Singkat">{{ $settings['service_2_desc'] ?? 'Tersedia bahan Vinyl, Transparan, hingga Hologram mulai Rp 8.000.' }}</textarea>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="p-3 bg-light rounded-4 border border-info-subtle border-opacity-50">
                            <label class="small fw-bold d-block mb-2">Layanan 3 (Contoh: Ivory A3+)</label>
                            <input type="text" name="service_3_title" class="form-control form-control-sm mb-2" value="{{ $settings['service_3_title'] ?? 'Ivory A3+' }}" placeholder="Judul">
                            <textarea name="service_3_desc" class="form-control form-control-sm" rows="2" placeholder="Deskripsi Singkat">{{ $settings['service_3_desc'] ?? 'Print Kertas Ivory A3+ tebal harga Rp 5.000/lbr.' }}</textarea>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-dark mt-4 px-5 rounded-pill fw-bold shadow-sm">
                    <i class="bi bi-arrow-repeat me-2"></i> UPDATE SEMUA PENGATURAN
                </button>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-header bg-white border-0 pt-4 px-4">
            <h5 class="fw-bold text-success"><i class="bi bi-images me-2"></i> Galeri Foto & Hasil Cetak</h5>
        </div>
        <div class="card-body p-4">
            <h6 class="fw-bold mb-3 small text-muted text-uppercase">Tambah Foto Baru</h6>
            <form action="{{ route('admin.banner.store') }}" method="POST" enctype="multipart/form-data" class="mb-4">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Pilih File Gambar</label>
                        <input type="file" name="image" class="form-control shadow-none border-success-subtle rounded-3" required>
                    </div>
                    <div class="col-md-5">
                        <label class="form-label small fw-bold">Keterangan / Judul Foto</label>
                        <input type="text" name="title" class="form-control shadow-none border-success-subtle rounded-3" placeholder="Contoh: Hasil Cetak Stiker Vinyl">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-success w-100 fw-bold rounded-3">
                            <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload
                        </button>
                    </div>
                </div>
                <div class="form-text mt-2" style="font-size: 10px;">Format: JPG, PNG, JPEG (Maks. 2MB).</div>
            </form>

            <hr class="my-4 opacity-25">

            <div class="row g-3">
                @forelse($banners as $banner)
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                        <div class="position-relative">
                            <img src="{{ asset('uploads/banners/' . $banner->image_path) }}" class="card-img-top" style="height: 160px; object-fit: cover;">
                            <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-dark bg-opacity-50 text-white">
                                <small class="fw-bold d-block text-truncate" style="font-size: 11px;">{{ $banner->title ?? 'Tanpa Judul' }}</small>
                            </div>
                        </div>
                        <div class="card-body p-2 d-flex justify-content-between align-items-center bg-white">
                            <div class="text-muted" style="font-size: 9px;">
                                <i class="bi bi-calendar-event me-1"></i>{{ $banner->created_at->format('d/m/Y') }}
                            </div>
                            <form action="{{ route('admin.banner.destroy', $banner->id) }}" method="POST" onsubmit="return confirm('Hapus foto ini dari galeri?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-light text-danger border shadow-sm rounded-circle" style="width: 28px; height: 28px; padding: 0;">
                                    <i class="bi bi-trash" style="font-size: 12px;"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-4">
                    <div class="text-muted">
                        <i class="bi bi-image opacity-25 mb-2 d-inline-block" style="font-size: 2rem;"></i>
                        <p class="small">Belum ada foto galeri.</p>
                    </div>
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success'))
<script>
    Swal.fire({ 
        icon: 'success', 
        title: 'Berhasil!', 
        text: "{{ session('success') }}", 
        timer: 2000, 
        showConfirmButton: false,
        border: 'none',
        borderRadius: '15px'
    });
</script>
@endif
@endsection