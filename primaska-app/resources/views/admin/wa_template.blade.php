@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="mb-4">
        <h3 class="fw-bold text-dark">Pengaturan Template WhatsApp</h3>
        <p class="text-muted small">Edit isi pesan otomatis untuk setiap kondisi pesanan.</p>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('settings.wa_update') }}" method="POST">
        @csrf
        <div class="row g-4">
            <div class="col-md-8">
                
                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-plus-circle me-2"></i>1. Template Pesanan Baru (Input Manual Admin)</h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <textarea name="wa_template_baru" class="form-control bg-light border-0 rounded-3 text-dark" rows="5" style="font-family: monospace;">{{ $settings['wa_template_baru'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-globe me-2"></i>2. Template Pesanan Online (Pelanggan)</h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <textarea name="wa_template_online" class="form-control bg-light border-0 rounded-3 text-dark" rows="5" style="font-family: monospace;">{{ $settings['wa_template_online'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-arrow-repeat me-2"></i>3. Template Update Status (Desain/Cetak)</h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <textarea name="wa_template_update" class="form-control bg-light border-0 rounded-3 text-dark" rows="5" style="font-family: monospace;">{{ $settings['wa_template_update'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-box-seam me-2"></i>4. Template Pesanan Siap Diambil</h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <textarea name="wa_template_siap" class="form-control bg-light border-0 rounded-3 text-dark" rows="5" style="font-family: monospace;">{{ $settings['wa_template_siap'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mb-4">
                    <div class="card-header bg-white border-0 pt-4 px-4">
                        <h6 class="fw-bold text-dark m-0"><i class="bi bi-check2-all me-2"></i>5. Template Pesanan Selesai / Diambil</h6>
                    </div>
                    <div class="card-body px-4 pb-4">
                        <textarea name="wa_template_selesai" class="form-control bg-light border-0 rounded-3 text-dark" rows="5" style="font-family: monospace;">{{ $settings['wa_template_selesai'] ?? '' }}</textarea>
                    </div>
                </div>

                <div class="mb-5">
                    <button type="submit" class="btn btn-dark btn-lg px-5 rounded-pill fw-bold shadow">
                        <i class="bi bi-save2 me-2"></i> SIMPAN SEMUA PERUBAHAN
                    </button>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 sticky-top" style="top: 20px;">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle-fill me-2 text-dark"></i>Panduan Kode Otomatis</h6>
                    <p class="small text-muted mb-3">Masukkan kode ini di dalam pesan agar data terisi otomatis:</p>
                    <div class="list-group list-group-flush small">
                        <div class="list-group-item px-0 py-2 border-bottom-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{nama}</code> 
                            <span class="ms-2 text-dark">: Nama Pelanggan</span>
                        </div>
                        <div class="list-group-item px-0 py-2 border-bottom-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{id_pesanan}</code> 
                            <span class="ms-2 text-dark">: ID Order</span>
                        </div>
                        <div class="list-group-item px-0 py-2 border-bottom-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{status}</code> 
                            <span class="ms-2 text-dark">: Status Pesanan</span>
                        </div>
                        <div class="list-group-item px-0 py-2 border-bottom-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{estimasi}</code> 
                            <span class="ms-2 text-dark">: Target Selesai</span>
                        </div>
                        <div class="list-group-item px-0 py-2 border-bottom-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{sisa_tagihan}</code> 
                            <span class="ms-2 text-dark">: Sisa Bayar</span>
                        </div>
                        <div class="list-group-item px-0 py-2 border-0">
                            <code class="fw-bold text-dark" style="background: #e9ecef; padding: 2px 6px; border-radius: 4px;">{rincian}</code> 
                            <span class="ms-2 text-dark">: List Barang (Online)</span>
                        </div>
                    </div>
                    <div class="alert alert-light border rounded-3 mt-3 small text-dark">
                        <i class="bi bi-lightning-fill"></i> Pastikan memakai kurung kurawal <b>{ }</b> agar sistem tidak error.
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection