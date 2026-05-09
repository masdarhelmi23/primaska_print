@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">

    @if(Auth::user()->role == 'owner')
        {{-- ========================================================== --}}
        {{-- 1. TAMPILAN KHUSUS OWNER (ANALISIS BISNIS & FINANSIAL)      --}}
        {{-- ========================================================== --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-dark mb-0">Analisis Bisnis Primaska</h3>
                <p class="text-muted small">Pantau performa pendapatan, pengeluaran, dan laba secara real-time</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm btn-sm">
                    <i class="bi bi-cash-stack me-2"></i> Kelola Pengeluaran
                </a>
                <a href="{{ route('laporan.export', request()->all()) }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm btn-sm">
                    <i class="bi bi-file-earmark-excel me-2"></i> Download Excel
                </a>
                <form action="{{ route('admin.index') }}" method="GET" class="d-flex gap-2">
                    <select name="month_filter" class="form-select form-select-sm border-0 shadow-sm rounded-pill px-3" onchange="this.form.submit()">
                        @foreach([1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $k => $v)
                            <option value="{{ $k }}" {{ ($monthFilter ?? date('n')) == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-primary border-4">
                    <small class="text-muted d-block">Total Omzet</small>
                    <h3 class="fw-bold m-0">Rp {{ number_format($finansial['total_omzet'] ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-danger border-4">
                    <small class="text-muted d-block text-danger">Total Pengeluaran (Modal)</small>
                    <h3 class="fw-bold m-0 text-danger">Rp {{ number_format($finansial['total_pengeluaran'] ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-success border-4 bg-success bg-opacity-10">
                    <small class="text-success d-block fw-bold">Laba Bersih</small>
                    <h3 class="fw-bold m-0 text-success">Rp {{ number_format($finansial['laba_bersih'] ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm rounded-4 p-3 border-start border-warning border-4">
                    <small class="text-muted d-block">Sisa Piutang</small>
                    <h3 class="fw-bold m-0">Rp {{ number_format($finansial['sisa_tagihan'] ?? 0, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase" style="font-size: 10px;">
                            <tr>
                                <th class="ps-4 py-3">Tgl</th>
                                <th>ID Order</th>
                                <th>Pelanggan</th>
                                <th class="text-end">Total Biaya</th>
                                <th class="text-end">Terbayar</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 12px;">
                            @foreach($orders as $order)
                            @php $sisa_order = ($order->price + ($order->design_fee ?? 0)) - ($order->dp_amount ?? 0); @endphp
                            <tr onclick="loadOrderDetail('{{ $order->id }}')" style="cursor: pointer;">
                                <td class="ps-4 text-muted">{{ $order->created_at->format('d/m/y') }}</td>
                                <td class="fw-bold text-primary">#{{ $order->order_id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td class="text-end">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                <td class="text-end text-success">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge {{ $sisa_order <= 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $sisa_order <= 0 ? 'text-success' : 'text-danger' }} rounded-pill px-3">
                                        {{ $sisa_order <= 0 ? 'LUNAS' : 'SISA Rp '.number_format($sisa_order,0,',','.') }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    @else
        {{-- ========================================================== --}}
        {{-- 2. TAMPILAN KHUSUS ADMIN (MANAJEMEN PRODUKSI ASLI - SUCI)   --}}
        {{-- ========================================================== --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark mb-0">Manajemen Produksi Primaska</h3>
            <div class="d-flex gap-2">
                <button id="btn-bulk-delete" class="btn btn-danger rounded-pill px-3 shadow-sm d-none" onclick="bulkDelete()">
                    <i class="bi bi-trash3 me-1"></i> Hapus Terpilih (<span id="selected-count">0</span>)
                </button>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-calendar3 me-1"></i> {{ date('l, d F Y') }}
                </span>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-dark text-white rounded-4 h-100">
                    <small class="opacity-75">Total Pesanan</small>
                    <h2 class="fw-bold m-0" id="stats-total">{{ $stats['total'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-primary text-white rounded-4 h-100">
                    <small class="opacity-75">Dalam Produksi</small>
                    <h2 class="fw-bold m-0" id="stats-proses">{{ $stats['proses'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-success text-white rounded-4 h-100">
                    <small class="opacity-75">Siap Diambil</small>
                    <h2 class="fw-bold m-0" id="stats-siap">{{ $stats['siap'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-0 shadow-sm p-3 bg-info text-white rounded-4 h-100" style="background-color: #05b171 !important;">
                    <small class="opacity-75">Selesai/Diambil</small>
                    <h2 class="fw-bold m-0" id="stats-selesai">{{ $stats['selesai'] }}</h2>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-3">
                <form action="{{ route('admin.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control form-control-sm border-0 bg-light" placeholder="Nama / ID..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2">
                        <select name="status_filter" class="form-select form-select-sm border-0 bg-light">
                            <option value="">Semua Status</option>
                            <option value="Menunggu Konfirmasi" {{ request('status_filter') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                            <option value="Pesanan Masuk" {{ request('status_filter') == 'Pesanan Masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="Proses Desain" {{ request('status_filter') == 'Proses Desain' ? 'selected' : '' }}>Desain</option>
                            <option value="Sedang Dicetak" {{ request('status_filter') == 'Sedang Dicetak' ? 'selected' : '' }}>Cetak</option>
                            <option value="Bisa Diambil" {{ request('status_filter') == 'Bisa Diambil' ? 'selected' : '' }}>Siap</option>
                            <option value="Selesai" {{ request('status_filter') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="month_filter" class="form-select form-select-sm border-0 bg-light">
                            <option value="">Semua Bulan</option>
                            @foreach([1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $k => $v)
                                <option value="{{ $k }}" {{ (request('month_filter') ?? date('n')) == $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="year_filter" class="form-select form-select-sm border-0 bg-light">
                            @for($y = date('Y'); $y >= 2024; $y--)
                                <option value="{{ $y }}" {{ (request('year_filter') ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-1">
                        <button type="submit" class="btn btn-sm btn-primary flex-fill rounded-pill">Filter</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-sm btn-outline-secondary flex-fill rounded-pill">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-uppercase" style="font-size: 10px;">
                            <tr>
                                <th class="ps-4 py-3" style="width: 40px;"><input type="checkbox" class="form-check-input" id="select-all"></th>
                                <th>ID & Preview</th>
                                <th>Pelanggan</th>
                                <th>Produk</th>
                                <th class="text-end">Tagihan</th>
                                <th class="text-center">Status</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 12px;">
                            @foreach($orders as $order)
                            @php
                                $color = 'secondary';
                                if($order->status == 'Proses Desain') $color = 'primary';
                                elseif($order->status == 'Sedang Dicetak') $color = 'warning';
                                elseif($order->status == 'Bisa Diambil') $color = 'info';
                                elseif($order->status == 'Menunggu Konfirmasi') $color = 'danger';
                                elseif($order->status == 'Selesai') $color = 'success';
                                $sisa = $order->price - ($order->dp_amount ?? 0);
                            @endphp
                            <tr id="row-{{ $order->id }}" class="order-row" data-id="{{ $order->id }}" style="cursor: pointer;">
                                <td class="ps-4" onclick="event.stopPropagation();">
                                    <input type="checkbox" class="form-check-input order-checkbox" value="{{ $order->id }}">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="preview-box rounded border shadow-sm">
                                            @if($order->file_desain)<img src="/uploads/designs/{{ $order->file_desain }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else<i class="bi bi-image text-muted opacity-25" style="font-size: 10px;"></i>@endif
                                        </div>
                                        <span class="fw-bold text-primary">#{{ $order->order_id }}</span>
                                    </div>
                                </td>
                                <td><div class="fw-bold">{{ $order->customer_name }}</div></td>
                                <td><div class="fw-bold text-dark">{{ $order->product }}</div><small>{{ $order->width }}x{{ $order->height }} cm</small></td>
                                <td class="text-end"><div class="fw-bold">Rp {{ number_format($order->price, 0, ',', '.') }}</div><div class="text-danger small">Sisa: Rp {{ number_format($sisa, 0, ',', '.') }}</div></td>
                                <td class="text-center">
                                    <span id="badge-{{ $order->id }}" class="badge rounded-pill bg-{{ $color }} bg-opacity-10 text-{{ $color }} px-3 border border-{{ $color }}">{{ $order->status }}</span>
                                    @if($order->target_time)<div class="mt-1 text-muted" style="font-size: 9px;"><i class="bi bi-clock"></i> {{ date('H:i', strtotime($order->target_time)) }}</div>@endif
                                </td>
                                <td class="text-center pe-4" onclick="event.stopPropagation();">
                                    <div class="d-flex gap-1 justify-content-center">
                                        <select class="form-select form-select-sm status-select" style="width: 85px; font-size: 9px;" id="select-{{ $order->id }}" data-existing-target="{{ $order->target_time }}">
                                            <option value="Menunggu Konfirmasi" {{ $order->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="Pesanan Masuk" {{ $order->status == 'Pesanan Masuk' ? 'selected' : '' }}>Masuk</option>
                                            <option value="Proses Desain" {{ $order->status == 'Proses Desain' ? 'selected' : '' }}>Desain</option>
                                            <option value="Sedang Dicetak" {{ $order->status == 'Sedang Dicetak' ? 'selected' : '' }}>Cetak</option>
                                            <option value="Bisa Diambil" {{ $order->status == 'Bisa Diambil' ? 'selected' : '' }}>Siap</option>
                                            <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                        <button class="btn btn-sm btn-dark px-2 py-1 btn-update-status" style="font-size: 9px;" onclick="confirmStatusUpdate('{{ $order->id }}')">UPDATE</button>
                                        <button class="btn btn-sm btn-outline-primary btn-detail" data-id="{{ $order->id }}"><i class="bi bi-eye"></i></button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteSingle('{{ $order->id }}')"><i class="bi bi-trash"></i></button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold">Rincian Transaksi <span id="det-order-id" class="text-primary"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-4">
                    <div class="col-md-5 border-end text-center">
                        <div class="rounded-4 overflow-hidden border bg-light d-flex align-items-center justify-content-center mb-3" style="height: 350px;">
                            <img id="det-preview" src="" style="max-width: 100%; max-height: 100%; object-fit: contain;">
                            <div id="no-preview" class="text-center text-muted" style="display: none;"><i class="bi bi-image fs-1 d-block mb-2"></i>Tanpa Desain</div>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="small text-muted">Pelanggan</label>
                                <p id="det-name" class="fw-bold fs-5"></p>
                            </div>
                            <div class="col-md-6 text-end">
                                <label class="small text-muted">Target</label>
                                <p id="det-target" class="fw-bold"></p>
                            </div>
                        </div>
                        <hr>
                        <div class="card bg-primary bg-opacity-10 border-0 p-3">
                            <div class="d-flex justify-content-between"><span>Total Biaya</span><span id="det-price" class="fw-bold"></span></div>
                            <div class="d-flex justify-content-between"><span>Sisa Tagihan</span><span id="det-sisa" class="text-danger fw-bold fs-5"></span></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0">
                <button type="button" onclick="printNota()" class="btn btn-dark px-4 rounded-pill fw-bold">Print Nota</button>
                <button type="button" class="btn btn-secondary px-4 rounded-pill" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
// --- LOGIKA BULK DELETE ---
const selectAll = document.getElementById('select-all');
const checkboxes = document.querySelectorAll('.order-checkbox');
const bulkDeleteBtn = document.getElementById('btn-bulk-delete');
const selectedCountLabel = document.getElementById('selected-count');

if(selectAll) {
    selectAll.addEventListener('change', function() {
        checkboxes.forEach(cb => cb.checked = this.checked);
        toggleBulkButton();
    });
}
checkboxes.forEach(cb => cb.addEventListener('change', toggleBulkButton));

function toggleBulkButton() {
    const checkedCount = document.querySelectorAll('.order-checkbox:checked').length;
    if(selectedCountLabel) selectedCountLabel.innerText = checkedCount;
    checkedCount > 0 ? bulkDeleteBtn.classList.remove('d-none') : bulkDeleteBtn.classList.add('d-none');
}

// --- LOGIKA DETAIL ---
function loadOrderDetail(id) {
    fetch(`/admin/order/show/${id}`).then(res => res.json()).then(data => {
        document.getElementById('det-order-id').innerText = '#' + data.order_id;
        document.getElementById('det-name').innerText = data.customer_name;
        document.getElementById('det-target').innerText = data.target_time ?? '-';
        const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        document.getElementById('det-price').innerText = formatRupiah(data.price);
        document.getElementById('det-sisa').innerText = formatRupiah(data.price - (data.dp_amount ?? 0));
        
        const img = document.getElementById('det-preview');
        const no = document.getElementById('no-preview');
        if(data.file_desain) { img.src=`/uploads/designs/${data.file_desain}`; img.style.display='block'; no.style.display='none'; }
        else { img.style.display='none'; no.style.display='block'; }
        
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    });
}
document.querySelectorAll('.btn-detail').forEach(btn => btn.addEventListener('click', (e) => { e.stopPropagation(); loadOrderDetail(btn.dataset.id); }));
document.querySelectorAll('.order-row').forEach(row => row.addEventListener('dblclick', () => loadOrderDetail(row.dataset.id)));

// --- LOGIKA UPDATE STATUS AJAX ---
function confirmStatusUpdate(id) {
    const s = document.getElementById('select-'+id);
    const stat = s.value;
    fetch(`/admin/order/update-status/${id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ status: stat })
    }).then(res => res.json()).then(data => {
        if(data.success) {
            const b = document.getElementById('badge-'+id);
            b.innerText = data.new_status;
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Updated', showConfirmButton: false, timer: 1500 });
        }
    });
}

function deleteSingle(id) {
    Swal.fire({ title: 'Hapus?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc3545' }).then(res => {
        if(res.isConfirmed) fetch(`/admin/order/delete/${id}`, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' } }).then(() => location.reload());
    });
}

function printNota() { window.print(); }
</script>

<style>
    .preview-box { width: 45px; height: 45px; overflow: hidden; background: #eee; display: flex; align-items: center; justify-content: center; }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
</style>
@endsection