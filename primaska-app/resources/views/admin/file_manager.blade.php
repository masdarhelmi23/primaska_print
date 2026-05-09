@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Pembersih File Sampah</h3>
            <p class="text-muted small">Menampilkan file yang tidak terikat dengan data pesanan atau banner aktif.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="selectAll()" class="btn btn-outline-primary rounded-pill px-3 shadow-sm btn-sm">
                <i class="bi bi-check2-all"></i> Pilih Semua
            </button>
            <button type="button" onclick="confirmDelete()" class="btn btn-danger rounded-pill px-4 shadow-sm fw-bold">
                <i class="bi bi-trash"></i> Hapus Terpilih
            </button>
        </div>
    </div>

    <form id="deleteForm" action="{{ route('admin.file_delete') }}" method="POST">
        @csrf
        <ul class="nav nav-pills mb-4 bg-white p-2 rounded-4 shadow-sm" id="pills-tab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active rounded-pill px-4" id="pills-banners-tab" data-bs-toggle="pill" data-bs-target="#pills-banners" type="button" role="tab">
                    <i class="bi bi-image me-2"></i>Folder Banners
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link rounded-pill px-4" id="pills-designs-tab" data-bs-toggle="pill" data-bs-target="#pills-designs" type="button" role="tab">
                    <i class="bi bi-file-earmark-pdf me-2"></i>Folder Designs (Order)
                </button>
            </li>
        </ul>

        <div class="tab-content" id="pills-tabContent">
            <div class="tab-pane fade show active" id="pills-banners" role="tabpanel">
                <div class="row g-3">
                    @php $junkBannerCount = 0; @endphp
                    @foreach($bannerFiles as $file)
                        @php 
                            $name = $file->getFilename(); 
                            $isUsed = in_array($name, $activeBanners); 
                        @endphp
                        
                        @if(!$isUsed)
                        @php $junkBannerCount++; @endphp
                        <div class="col-md-3 col-6">
                            <div class="card border-danger shadow-sm rounded-4 overflow-hidden position-relative h-100">
                                <div class="position-absolute top-0 start-0 m-2 z-3">
                                    <input type="checkbox" name="files_to_delete[]" value="uploads/banners/{{ $name }}" class="form-check-input file-checkbox shadow-none border-danger" style="width: 24px; height: 24px; cursor: pointer;">
                                </div>
                                <img src="{{ asset('uploads/banners/'.$name) }}" class="card-img-top" style="height: 120px; object-fit: cover; filter: brightness(0.8);">
                                <div class="card-body p-2 text-center bg-light">
                                    <small class="d-block text-truncate fw-bold text-danger">{{ $name }}</small>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger" style="font-size: 9px;">File Tidak Terpakai</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach

                    @if($junkBannerCount == 0)
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-shield-check text-success display-1"></i>
                            <p class="mt-3 fw-bold text-muted">Folder Banner sudah bersih!</p>
                        </div>
                    @endif
                </div>
            </div>

            <div class="tab-pane fade" id="pills-designs" role="tabpanel">
                <div class="row g-3">
                    @php $junkDesignCount = 0; @endphp
                    @foreach($designFiles as $file)
                        @php 
                            $name = $file->getFilename(); 
                            $isUsed = in_array($name, $activeDesigns); 
                        @endphp

                        @if(!$isUsed)
                        @php $junkDesignCount++; @endphp
                        <div class="col-md-3 col-6">
                            <div class="card border-danger shadow-sm rounded-4 overflow-hidden position-relative h-100">
                                <div class="position-absolute top-0 start-0 m-2 z-3">
                                    <input type="checkbox" name="files_to_delete[]" value="uploads/designs/{{ $name }}" class="form-check-input file-checkbox shadow-none border-danger" style="width: 24px; height: 24px; cursor: pointer;">
                                </div>
                                <img src="{{ asset('uploads/designs/'.$name) }}" class="card-img-top" style="height: 120px; object-fit: cover; filter: brightness(0.8);" onerror="this.src='https://placehold.co/400x300?text=Bukan+Gambar'">
                                <div class="card-body p-2 text-center bg-light">
                                    <small class="d-block text-truncate fw-bold text-danger">{{ $name }}</small>
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger" style="font-size: 9px;">Order Sudah Dihapus</span>
                                </div>
                            </div>
                        </div>
                        @endif
                    @endforeach

                    @if($junkDesignCount == 0)
                        <div class="col-12 text-center py-5">
                            <i class="bi bi-shield-check text-success display-1"></i>
                            <p class="mt-3 fw-bold text-muted">Folder Desain sudah bersih!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- FITUR MEMORI TAB (YANG KAMU MINTA) ---
    document.addEventListener("DOMContentLoaded", function() {
        // Ambil ID tab terakhir dari localStorage
        const lastActiveTab = localStorage.getItem('lastFileManagerTab');
        
        if (lastActiveTab) {
            // Cari elemen tombol tab-nya
            const tabTrigger = document.querySelector(`#${lastActiveTab}`);
            if (tabTrigger) {
                // Aktifkan tab secara otomatis
                const bsTab = new bootstrap.Tab(tabTrigger);
                bsTab.show();
            }
        }

        // Simpan ke localStorage setiap kali user klik tab baru
        const tabButtons = document.querySelectorAll('button[data-bs-toggle="pill"]');
        tabButtons.forEach(button => {
            button.addEventListener('shown.bs.tab', function (event) {
                localStorage.setItem('lastFileManagerTab', event.target.id);
            });
        });
    });

    function selectAll() {
        const activeTabId = document.querySelector('.tab-pane.active').id;
        const checkboxes = document.querySelectorAll('#' + activeTabId + ' .file-checkbox');
        const allChecked = Array.from(checkboxes).every(c => c.checked);
        checkboxes.forEach(cb => cb.checked = !allChecked);
    }

    function confirmDelete() {
        const checked = document.querySelectorAll('input[name="files_to_delete[]"]:checked').length;
        if (checked === 0) {
            Swal.fire({ title: 'Ops!', text: 'Pilih filenya dulu Helmi.', icon: 'info' });
            return;
        }

        Swal.fire({
            title: 'Hapus ' + checked + ' File Sampah?',
            text: "Data akan hilang permanen!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            confirmButtonText: 'Ya, Sikat!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({ title: 'Membersihkan...', allowOutsideClick: false, didOpen: () => { Swal.showLoading() } });
                document.getElementById('deleteForm').submit();
            }
        });
    }
</script>

<style>
    .tab-pane { transition: opacity 0.15s linear; }
    .nav-pills .nav-link.active { box-shadow: 0 4px 12px rgba(13, 110, 253, 0.3); }
    .card:hover { transform: scale(1.02); transition: 0.2s; }
</style>
@endsection