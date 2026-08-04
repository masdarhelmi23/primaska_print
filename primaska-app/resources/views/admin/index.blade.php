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
                <a href="{{ route('expenses.index') }}" class="btn btn-outline-primary rounded-pill px-4 fw-bold shadow-sm btn-sm border-2">
                    <i class="bi bi-cash-stack me-2"></i> Kelola Pengeluaran
                </a>
                <a href="{{ route('laporan.export', request()->all()) }}" class="btn btn-success rounded-pill px-4 fw-bold shadow-sm btn-sm border-2">
                    <i class="bi bi-file-earmark-excel me-2"></i> Download Excel
                </a>
                <form action="{{ route('admin.index') }}" method="GET" class="d-flex gap-2">
                    <select name="month_filter" class="form-select form-select-sm border-2 shadow-sm rounded-pill px-3 fw-bold text-primary" onchange="this.form.submit()" style="border-color: #0d6efd;">
                        <option value="all" {{ request('month_filter') == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                        @foreach([1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $k => $v)
                            <option value="{{ $k }}" {{ request('month_filter', date('n')) == $k ? 'selected' : '' }}>{{ $v }}</option>
                        @endforeach
                    </select>
                </form>
            </div>
        </div>

        @php
            $omzet = $finansial['total_omzet'] ?? 0;
            $pengeluaran = $finansial['total_pengeluaran'] ?? 0;
            $piutang = $finansial['sisa_tagihan'] ?? 0;
            
            $kasMasuk = $omzet - $piutang; 
            $labaBersih = $kasMasuk - $pengeluaran; 
        @endphp

        <div class="row row-cols-1 row-cols-md-5 g-3 mb-4">
            <div class="col">
                <div class="card border-2 shadow-sm rounded-4 p-3 border-primary h-100 summary-card">
                    <small class="text-muted d-block fw-bold text-uppercase" style="font-size: 10px;">Total Omzet (Kotor)</small>
                    <h4 class="fw-bold m-0 text-dark">Rp {{ number_format($omzet, 0, ',', '.') }}</h4>
                </div>
            </div>
            <div class="col">
                <div class="card border-2 shadow-sm rounded-4 p-3 border-info h-100 summary-card bg-info bg-opacity-10">
                    <small class="text-info d-block fw-bold text-uppercase" style="font-size: 10px;">Kas Diterima (Tunai)</small>
                    <h4 class="fw-bold m-0 text-info">Rp {{ number_format($kasMasuk, 0, ',', '.') }}</h4>
                </div>
            </div>
            <div class="col">
                <div class="card border-2 shadow-sm rounded-4 p-3 border-danger h-100 summary-card">
                    <small class="text-danger d-block fw-bold text-uppercase" style="font-size: 10px;">Total Pengeluaran</small>
                    <h4 class="fw-bold m-0 text-danger">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</h4>
                </div>
            </div>
            <div class="col">
                <div class="card border-2 shadow-sm rounded-4 p-3 border-success h-100 summary-card bg-success bg-opacity-10">
                    <small class="text-success d-block fw-bold text-uppercase" style="font-size: 10px;">Laba Bersih (Tunai)</small>
                    <h4 class="fw-bold m-0 text-success">Rp {{ number_format($labaBersih, 0, ',', '.') }}</h4>
                </div>
            </div>
            <div class="col">
                <div class="card border-2 shadow-sm rounded-4 p-3 border-warning h-100 summary-card">
                    <small class="text-warning d-block fw-bold text-uppercase" style="font-size: 10px;">Sisa Piutang</small>
                    <h4 class="fw-bold m-0 text-dark">Rp {{ number_format($piutang, 0, ',', '.') }}</h4>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-8">
                <div class="card border-2 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <h6 class="fw-bold mb-3 text-dark border-bottom pb-2"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Tren Pendapatan Bulanan</h6>
                    <div id="revenueChart"></div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-2 shadow-sm rounded-4 p-4 h-100 bg-white">
                    <h6 class="fw-bold mb-3 text-dark border-bottom pb-2"><i class="bi bi-pie-chart-fill text-warning me-2"></i>Status Arus Kas</h6>
                    <div id="cashFlowChart"></div>
                </div>
            </div>
        </div>

        <div class="card border-2 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-header bg-light py-3 border-bottom border-2">
                <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-list-ul text-primary me-2"></i>Rincian Transaksi Terfilter</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase fw-bold border-bottom border-2" style="font-size: 10px; letter-spacing: 0.5px;">
                            <tr>
                                <th class="ps-4 py-3 border-0">Tgl</th>
                                <th class="border-0">ID Order</th>
                                <th class="border-0">Pelanggan</th>
                                <th class="text-end border-0">Total Biaya</th>
                                <th class="text-end border-0">Terbayar</th>
                                <th class="text-center border-0 pe-4">Status</th>
                            </tr>
                        </thead>
                        <tbody style="font-size: 12px;">
                            @foreach($orders as $order)
                            @php $sisa_order = ($order->price + ($order->design_fee ?? 0)) - ($order->dp_amount ?? 0); @endphp
                            <tr onclick="loadOrderDetail('{{ $order->id }}')" style="cursor: pointer;">
                                <td class="ps-4 text-muted fw-medium">{{ $order->created_at->format('d/m/y') }}</td>
                                <td class="fw-bold text-primary">#{{ $order->order_id }}</td>
                                <td class="fw-bold text-dark">{{ $order->customer_name }}</td>
                                <td class="text-end fw-bold text-dark">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                                <td class="text-end text-success fw-bold">Rp {{ number_format($order->dp_amount, 0, ',', '.') }}</td>
                                <td class="text-center pe-4">
                                    <span class="badge {{ $sisa_order <= 0 ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $sisa_order <= 0 ? 'text-success' : 'text-danger' }} rounded-pill px-3 border {{ $sisa_order <= 0 ? 'border-success' : 'border-danger' }} shadow-sm">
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
        {{-- 2. TAMPILAN KHUSUS ADMIN (MANAJEMEN PRODUKSI ASLI)          --}}
        {{-- ========================================================== --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="fw-bold text-dark mb-0">Manajemen Produksi Primaska</h3>
            <div class="d-flex gap-2">
                <button id="btn-bulk-delete" class="btn btn-danger rounded-pill px-3 shadow-sm border-2 border-danger d-none fw-bold" onclick="bulkDelete()">
                    <i class="bi bi-trash3 me-1"></i> Hapus Terpilih (<span id="selected-count">0</span>)
                </button>
                <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill shadow-sm border border-primary fw-bold">
                    <i class="bi bi-calendar3 me-1"></i> {{ date('l, d F Y') }}
                </span>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card border-2 shadow-sm p-3 bg-dark text-white rounded-4 h-100 border-secondary">
                    <small class="opacity-75 fw-bold text-uppercase" style="font-size: 11px;">Total Pesanan</small>
                    <h2 class="fw-bold m-0" id="stats-total">{{ $stats['total'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-2 shadow-sm p-3 bg-primary text-white rounded-4 h-100 border-primary">
                    <small class="opacity-75 fw-bold text-uppercase" style="font-size: 11px;">Dalam Produksi</small>
                    <h2 class="fw-bold m-0" id="stats-proses">{{ $stats['proses'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-2 shadow-sm p-3 bg-success text-white rounded-4 h-100 border-success">
                    <small class="opacity-75 fw-bold text-uppercase" style="font-size: 11px;">Siap Diambil</small>
                    <h2 class="fw-bold m-0" id="stats-siap">{{ $stats['siap'] }}</h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-2 shadow-sm p-3 text-white rounded-4 h-100" style="background-color: #05b171 !important; border-color: #04965f !important;">
                    <small class="opacity-75 fw-bold text-uppercase" style="font-size: 11px;">Selesai / Lunas</small>
                    <h2 class="fw-bold m-0" id="stats-selesai">{{ $stats['selesai'] }}</h2>
                </div>
            </div>
        </div>

        <div class="card border-2 shadow-sm rounded-4 mb-4 border-primary border-opacity-25">
            <div class="card-body p-3">
                <form action="{{ route('admin.index') }}" method="GET" class="row g-2 align-items-center">
                    <div class="col-md-3">
                        <input type="text" name="search" class="form-control form-control-sm border-2 fw-medium" placeholder="Nama / ID..." value="{{ request('search') }}" style="border-color: #cbd5e1;">
                    </div>
                    <div class="col-md-2">
                        <select name="status_filter" class="form-select form-select-sm border-2 fw-medium" style="border-color: #cbd5e1;">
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
                        <select name="month_filter" class="form-select form-select-sm border-2 fw-medium" style="border-color: #cbd5e1;">
                            <option value="all" {{ request('month_filter') == 'all' ? 'selected' : '' }}>Semua Bulan</option>
                            @foreach([1=>'Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $k => $v)
                                <option value="{{ $k }}" {{ request('month_filter', date('n')) == $k ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="year_filter" class="form-select form-select-sm border-2 fw-medium" style="border-color: #cbd5e1;">
                            @for($y = date('Y'); $y >= 2024; $y--)
                                <option value="{{ $y }}" {{ (request('year_filter') ?? date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-sm btn-primary flex-fill rounded-pill fw-bold border-2">Filter</button>
                        <a href="{{ route('admin.index') }}" class="btn btn-sm btn-outline-secondary flex-fill rounded-pill fw-bold border-2">Reset</a>
                    </div>
                </form>
            </div>
        </div>

        <div class="card border-2 shadow-sm rounded-4 overflow-hidden bg-white">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0 align-middle">
                        <thead class="bg-light text-uppercase fw-bold border-bottom border-2" style="font-size: 10px;">
                            <tr>
                                <th class="ps-4 py-3 border-0" style="width: 40px;"><input type="checkbox" class="form-check-input border-2" id="select-all"></th>
                                <th class="border-0">ID & Preview</th>
                                <th class="border-0">Pelanggan</th>
                                <th class="border-0">Produk</th>
                                <th class="text-end border-0">Tagihan</th>
                                <th class="text-center border-0">Status</th>
                                <th class="text-center pe-4 border-0">Aksi</th>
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
                            <tr id="row-{{ $order->id }}" class="order-row border-bottom" data-id="{{ $order->id }}" style="cursor: pointer;">
                                <td class="ps-4" onclick="event.stopPropagation();">
                                    <input type="checkbox" class="form-check-input order-checkbox border-secondary" value="{{ $order->id }}">
                                </td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="preview-box rounded border-2 shadow-sm bg-light">
                                            @if($order->file_desain)
                                                <img src="/uploads/designs/{{ $order->file_desain }}" style="width: 100%; height: 100%; object-fit: cover;">
                                            @else
                                                <i class="bi bi-image text-muted opacity-25" style="font-size: 14px;"></i>
                                            @endif
                                        </div>
                                        <span class="fw-bold text-primary">#{{ $order->order_id }}</span>
                                    </div>
                                </td>
                                <td><div class="fw-bold text-dark">{{ $order->customer_name }}</div></td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $order->product }}</div>
                                    <small class="text-muted fw-medium">{{ $order->width }}x{{ $order->height }} cm</small>
                                    <span class="badge bg-secondary ms-1" style="font-size: 9px;">{{ $order->quantity }} Pcs</span>
                                </td>
                                <td class="text-end"><div class="fw-bold text-dark">Rp {{ number_format($order->price, 0, ',', '.') }}</div><div class="text-danger fw-bold" style="font-size: 10px;">Sisa: Rp {{ number_format($sisa, 0, ',', '.') }}</div></td>
                                <td class="text-center">
                                    <span id="badge-{{ $order->id }}" class="badge rounded-pill bg-{{ $color }} bg-opacity-10 text-{{ $color }} px-3 border border-{{ $color }} shadow-sm">{{ $order->status }}</span>
                                    @if($order->target_time)<div class="mt-1 text-muted fw-bold" style="font-size: 9px;"><i class="bi bi-clock"></i> {{ date('H:i', strtotime($order->target_time)) }}</div>@endif
                                </td>
                                <td class="text-center pe-4" onclick="event.stopPropagation();">
                                    <div class="d-flex gap-1 justify-content-center align-items-center">
                                        <select class="form-select form-select-sm status-select border-2 fw-medium" style="width: 95px; font-size: 10px;" id="select-{{ $order->id }}" data-target="{{ $order->target_time }}">
                                            <option value="Menunggu Konfirmasi" {{ $order->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                                            <option value="Pesanan Masuk" {{ $order->status == 'Pesanan Masuk' ? 'selected' : '' }}>Masuk</option>
                                            <option value="Proses Desain" {{ $order->status == 'Proses Desain' ? 'selected' : '' }}>Desain</option>
                                            <option value="Sedang Dicetak" {{ $order->status == 'Sedang Dicetak' ? 'selected' : '' }}>Cetak</option>
                                            <option value="Bisa Diambil" {{ $order->status == 'Bisa Diambil' ? 'selected' : '' }}>Siap</option>
                                            <option value="Selesai" {{ $order->status == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                                        </select>
                                        <button class="btn btn-sm btn-dark px-2 py-1 btn-update-status fw-bold shadow-sm" style="font-size: 9px;" onclick="confirmStatusUpdate('{{ $order->id }}')">UPDATE</button>
                                        <button class="btn btn-sm btn-outline-primary btn-detail border-2" data-id="{{ $order->id }}"><i class="bi bi-eye fw-bold"></i></button>
                                        <button class="btn btn-sm btn-outline-danger border-2" onclick="deleteSingle('{{ $order->id }}')"><i class="bi bi-trash fw-bold"></i></button>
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

{{-- MODAL DETAIL (Diperbarui menyerupai Monitor Produksi) --}}
<div class="modal fade" id="modalDetail" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3 rounded-top-4">
                <h5 class="modal-title fw-bold" id="detailOrderTitle">Rincian Transaksi #000</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="small text-muted mb-2 d-block">Preview Desain:</label>
                        <div class="rounded-3 border overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                            <img id="det-preview" src="" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                            <div id="no-preview" class="text-center text-muted" style="display: none;"><i class="bi bi-image fs-1 d-block mb-2"></i>Tanpa Desain</div>
                        </div>
                        <div class="mt-3">
                            <a id="detailDownload" href="" class="btn btn-outline-dark btn-sm w-100 rounded-pill" target="_blank">
                                <i class="bi bi-download me-2"></i>Download File Desain
                            </a>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card border-0 bg-light rounded-3 p-3 mb-3">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Informasi Pesanan</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Pelanggan:</small>
                                    <span id="det-name" class="fw-bold text-dark">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Target Selesai:</small>
                                    <span id="det-target" class="fw-bold text-dark">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 bg-light rounded-3 p-3">
                            <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Rincian & Biaya</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Produk/Bahan:</small>
                                    <span id="det-product" class="fw-bold fs-6">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Ukuran & Qty:</small>
                                    <span id="det-size-qty" class="fw-bold fs-6 text-danger">-</span>
                                </div>
                                <div class="col-6 pt-2 border-top">
                                    <small class="text-muted d-block">Total Biaya:</small>
                                    <span id="det-price" class="fw-bold fs-5">-</span>
                                </div>
                                <div class="col-6 pt-2 border-top">
                                    <small class="text-muted d-block">Sisa Tagihan:</small>
                                    <span id="det-sisa" class="fw-bold fs-5 text-danger">-</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" onclick="printNota()" class="btn btn-dark px-4 rounded-pill fw-bold shadow-sm"><i class="bi bi-printer me-2"></i>Print Nota</button>
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
// Tambahkan variabel global untuk menyimpan data pesanan yang sedang dibuka
let currentOrderData = null;

// --- LOGIKA CHART OWNER ---
@if(Auth::user()->role == 'owner')
    var revenueData = {!! json_encode($chartData ?? [0,0,0,0,0,0,0,0,0,0,0,0]) !!};
    var optionsRevenue = {
        chart: { type: 'area', height: 280, toolbar: { show: false }, zoom: { enabled: false }, fontFamily: 'Inter, sans-serif' },
        colors: ['#0d6efd'],
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { enabled: false },
        series: [{ name: 'Omzet', data: revenueData }],
        xaxis: { categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] },
        yaxis: { labels: { formatter: function (val) { return "Rp " + val.toLocaleString('id-ID'); } } },
    };
    new ApexCharts(document.querySelector("#revenueChart"), optionsRevenue).render();

    var optionsCash = {
        chart: { type: 'pie', height: 280, fontFamily: 'Inter, sans-serif' },
        series: [{{ $kasMasuk }}, {{ $piutang }}],
        labels: ['Kas Diterima (Tunai)', 'Masih Piutang'],
        colors: ['#0dcaf0', '#ffc107'],
        legend: { position: 'bottom' },
        tooltip: { y: { formatter: function (val) { return "Rp " + val.toLocaleString('id-ID'); } } }
    };
    new ApexCharts(document.querySelector("#cashFlowChart"), optionsCash).render();
@endif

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

// --- LOGIKA DETAIL MODAL BARU ---
function loadOrderDetail(id) {
    fetch(`/admin/order/show/${id}`).then(res => res.json()).then(data => {
        // Simpan data untuk kebutuhan print nota
        currentOrderData = data;

        // Set Text Elements
        document.getElementById('detailOrderTitle').innerText = 'Rincian Transaksi #' + data.order_id;
        document.getElementById('det-name').innerText = data.customer_name;
        document.getElementById('det-target').innerText = data.target_time ?? '-';
        document.getElementById('det-product').innerText = data.product || data.material || '-';
        document.getElementById('det-size-qty').innerText = (data.width || 0) + ' x ' + (data.height || 0) + ' cm (' + (data.quantity || 1) + ' pcs)';
        
        const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
        document.getElementById('det-price').innerText = formatRupiah(data.price);
        document.getElementById('det-sisa').innerText = formatRupiah(data.price - (data.dp_amount ?? 0));
        
        // Handle Image and Download Link
        const img = document.getElementById('det-preview');
        const no = document.getElementById('no-preview');
        const downloadBtn = document.getElementById('detailDownload');
        
        if(data.file_desain) { 
            const imgPath = `/uploads/designs/${data.file_desain}`;
            img.src = imgPath; 
            img.style.display = 'block'; 
            no.style.display = 'none'; 
            downloadBtn.href = imgPath;
            downloadBtn.classList.remove('disabled');
        } else { 
            img.style.display = 'none'; 
            no.style.display = 'block'; 
            downloadBtn.href = '#';
            downloadBtn.classList.add('disabled');
        }
        
        new bootstrap.Modal(document.getElementById('modalDetail')).show();
    });
}
document.querySelectorAll('.btn-detail').forEach(btn => btn.addEventListener('click', (e) => { e.stopPropagation(); loadOrderDetail(btn.dataset.id); }));
document.querySelectorAll('.order-row').forEach(row => row.addEventListener('dblclick', () => loadOrderDetail(row.dataset.id)));

// --- LOGIKA PRINT NOTA A5 ---
function printNota() {
    if (!currentOrderData) {
        Swal.fire('Error', 'Data pesanan belum dimuat sempurna!', 'error');
        return;
    }

    const data = currentOrderData;
    const formatRupiah = (num) => 'Rp ' + new Intl.NumberFormat('id-ID').format(num);
    const sisa = data.price - (data.dp_amount ?? 0);
    const statusLunas = sisa <= 0 ? 'LUNAS' : 'BELUM LUNAS';
    
    // Tentukan tanggal format lokal
    const tglPesan = new Date(data.created_at).toLocaleDateString('id-ID', {
        day: '2-digit', month: 'long', year: 'numeric'
    });

    // Buka jendela sementara untuk print
    const printWindow = window.open('', '_blank', 'width=800,height=600');
    
    // Desain HTML & CSS Nota
    printWindow.document.write(`
        <html>
        <head>
            <title>Nota #${data.order_id}</title>
            <style>
                /* Setting ukuran kertas A5 (148mm x 210mm) */
                @page { size: A5 portrait; margin: 15mm; }
                
                body { 
                    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; 
                    font-size: 13px; 
                    color: #000; 
                    margin: 0; 
                }
                .header { 
                    text-align: center; 
                    border-bottom: 2px dashed #000; 
                    padding-bottom: 15px; 
                    margin-bottom: 15px; 
                }
                .header h2 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 2px; }
                .header p { margin: 5px 0 0 0; font-size: 12px; }
                
                .info-row { display: flex; justify-content: space-between; margin-bottom: 5px; }
                
                table.items { 
                    width: 100%; 
                    border-collapse: collapse; 
                    margin-top: 20px; 
                    margin-bottom: 10px;
                }
                table.items th, table.items td { 
                    border-bottom: 1px dashed #999; 
                    padding: 8px 4px; 
                    text-align: left; 
                }
                table.items th { font-weight: bold; }
                .text-right { text-align: right !important; }
                
                .summary { 
                    width: 100%; 
                    display: flex; 
                    justify-content: flex-end; 
                    margin-top: 10px;
                }
                .summary table { width: 60%; }
                .summary td { padding: 5px 4px; }
                
                .status-badge {
                    display: inline-block;
                    padding: 8px 15px;
                    border: 2px solid #000;
                    font-size: 16px;
                    font-weight: bold;
                    margin-top: 15px;
                    letter-spacing: 1px;
                }

                .footer { 
                    text-align: center; 
                    margin-top: 40px; 
                    padding-top: 15px; 
                    font-size: 11px; 
                    border-top: 1px solid #000;
                }
            </style>
        </head>
        <body>
            <div class="header">
                <h2>PRIMASKA</h2>
                <p>Percetakan & Desain Grafis</p>
                <p><strong>Nota Pesanan: #${data.order_id}</strong></p>
            </div>

            <div class="info-row">
                <span><strong>Tgl Pesanan:</strong> ${tglPesan}</span>
                <span><strong>Target Selesai:</strong> ${data.target_time ? data.target_time : '-'}</span>
            </div>
            <div class="info-row">
                <span><strong>Nama Pelanggan:</strong> ${data.customer_name}</span>
            </div>

            <table class="items">
                <thead>
                    <tr>
                        <th>Produk / Detail</th>
                        <th>Ukuran</th>
                        <th>Qty</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <strong>${data.product || '-'}</strong>
                        </td>
                        <td>${data.width || 0}x${data.height || 0} cm</td>
                        <td>${data.quantity || 1}</td>
                        <td class="text-right">${formatRupiah(data.price)}</td>
                    </tr>
                </tbody>
            </table>

            <div class="summary">
                <table>
                    <tr>
                        <td>Total Biaya</td>
                        <td class="text-right"><strong>${formatRupiah(data.price)}</strong></td>
                    </tr>
                    <tr>
                        <td>DP / Terbayar</td>
                        <td class="text-right">${formatRupiah(data.dp_amount ?? 0)}</td>
                    </tr>
                    <tr>
                        <td style="font-weight: bold; font-size: 15px;">Sisa Tagihan</td>
                        <td class="text-right" style="font-weight: bold; font-size: 15px;">${formatRupiah(sisa)}</td>
                    </tr>
                </table>
            </div>

            <div style="text-align: right;">
                <div class="status-badge">${statusLunas}</div>
            </div>

            <div class="footer">
                <p>Terima kasih telah mempercayakan cetakan Anda pada Primaska!</p>
                <p><em>Barang yang sudah diambil tidak dapat dikembalikan / ditukar.</em></p>
            </div>
        </body>
        </html>
    `);
    
    printWindow.document.close();
    printWindow.focus();
    
    // Beri waktu 0.5 detik agar browser me-render CSS sebelum memunculkan dialog print
    setTimeout(() => {
        printWindow.print();
        printWindow.close();
    }, 500);
}

// --- LOGIKA UPDATE STATUS AJAX BESERTA VALIDASI WAKTU TARGET ---
function confirmStatusUpdate(id) {
    const selectEl = document.getElementById('select-'+id);
    const stat = selectEl.value;
    const currentTarget = selectEl.getAttribute('data-target');

    if (stat === 'Sedang Dicetak' && (!currentTarget || currentTarget === '' || currentTarget === 'null')) {
        Swal.fire({
            title: 'Target Selesai Dibutuhkan!',
            text: 'Pesanan yang masuk proses cetak wajib memiliki tanggal dan jam estimasi selesai.',
            html: '<input type="datetime-local" id="target_time_input" class="swal2-input" required>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Simpan & Update Status',
            cancelButtonText: 'Batal',
            preConfirm: () => {
                const time = document.getElementById('target_time_input').value;
                if (!time) {
                    Swal.showValidationMessage('Target waktu (tanggal dan jam) tidak boleh kosong!');
                    return false;
                }
                return time;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                sendUpdateRequest(id, stat, result.value);
            }
        });
    } else {
        sendUpdateRequest(id, stat, null);
    }
}

function sendUpdateRequest(id, stat, targetTime) {
    let payloadData = { status: stat };
    if (targetTime) {
        payloadData.target_time = targetTime;
    }

    fetch(`/admin/order/update-status/${id}`, {
        method: 'PATCH',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify(payloadData)
    }).then(res => res.json()).then(data => {
        if(data.success) {
            Swal.fire({ toast: true, position: 'top-end', icon: 'success', title: 'Status Diperbarui', showConfirmButton: false, timer: 1000 });
            setTimeout(() => { location.reload(); }, 1000);
        }
    });
}

function deleteSingle(id) {
    Swal.fire({
        title: 'Hapus Pesanan Ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Ya, Hapus!'
    }).then(res => {
        if(res.isConfirmed)
            fetch(`/admin/order/delete/${id}`, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}' }
            }).then(() => location.reload());
    });
}

function bulkDelete() {
    let ids = [];
    document.querySelectorAll('.order-checkbox:checked').forEach(cb => { ids.push(cb.value); });
    if(ids.length < 1){ Swal.fire('Pilih data dulu!'); return; }

    Swal.fire({
        title: 'Hapus semua data terpilih?',
        text: ids.length + ' pesanan akan dihapus',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#dc3545',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => {
        if(result.isConfirmed){
            fetch("{{ route('admin.bulk.delete') }}", {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
                body: JSON.stringify({ ids: ids })
            }).then(res => res.json()).then(data => {
                if(data.success){
                    Swal.fire({ icon: 'success', title: 'Berhasil dihapus', timer: 1500, showConfirmButton: false });
                    setTimeout(() => { location.reload(); }, 1200);
                }
            });
        }
    });
}
</script>

<style>
    /* Transisi Halus & Outline Jelas */
    .card { transition: transform 0.2s; border-color: rgba(13, 110, 253, 0.15) !important; }
    .card:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important; border-color: rgba(13, 110, 253, 0.3) !important; }
    .summary-card { border-width: 2px !important; }
    
    .form-control:focus, .form-select:focus { 
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15) !important; 
        border-color: #0d6efd !important; 
    }

    .preview-box { width: 45px; height: 45px; overflow: hidden; display: flex; align-items: center; justify-content: center; }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.05); }
    .fw-900 { font-weight: 900; }
</style>
@endsection