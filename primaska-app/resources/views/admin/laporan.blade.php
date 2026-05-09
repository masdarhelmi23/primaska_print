@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Analisis Bisnis Primaska</h3>
            <p class="text-muted small mb-0">Pantau performa penang usaha secara real-time</p>
        </div>
        
        <div class="d-flex gap-2">
            <a href="{{ route('expenses.index') }}" class="btn btn-outline-primary shadow-sm px-3 d-flex align-items-center" style="border-radius: 12px;">
                <i class="bi bi-cash-stack me-2"></i> Kelola Pengeluaran
            </a>

            <a href="{{ route('laporan.export', request()->all()) }}" class="btn btn-success shadow-sm px-3 d-flex align-items-center" style="border-radius: 12px;">
                <i class="bi bi-file-earmark-excel me-2"></i> Download Excel
            </a>

            <form action="{{ route('laporan.index') }}" method="GET" class="d-flex gap-2">
                <select name="status_filter" class="form-select shadow-sm border-0 px-3" onchange="this.form.submit()" style="border-radius: 12px; min-width: 160px;">
                    <option value="">Semua Status</option>
                    <option value="Menunggu Konfirmasi" {{ request('status_filter') == 'Menunggu Konfirmasi' ? 'selected' : '' }}>Konfirmasi</option>
                    <option value="Pesanan Masuk" {{ request('status_filter') == 'Pesanan Masuk' ? 'selected' : '' }}>Masuk</option>
                    <option value="Proses Desain" {{ request('status_filter') == 'Proses Desain' ? 'selected' : '' }}>Desain</option>
                    <option value="Sedang Dicetak" {{ request('status_filter') == 'Sedang Dicetak' ? 'selected' : '' }}>Cetak</option>
                    <option value="Bisa Diambil" {{ request('status_filter') == 'Bisa Diambil' ? 'selected' : '' }}>Siap Ambil</option>
                    <option value="Selesai" {{ request('status_filter') == 'Selesai' ? 'selected' : '' }}>Selesai/Lunas</option>
                </select>

                <select name="month_filter" class="form-select shadow-sm border-0 px-3" onchange="this.form.submit()" style="border-radius: 12px; min-width: 140px;">
                    <option value="">Semua Bulan</option>
                    @php
                        $bulanArr = [
                            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                            7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                        ];
                    @endphp
                    @foreach($bulanArr as $key => $name)
                        <option value="{{ $key }}" {{ request('month_filter') == $key ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                <select name="year" class="form-select shadow-sm border-0 px-3" onchange="this.form.submit()" style="border-radius: 12px;">
                    @for($y = date('Y'); $y >= 2024; $y--)
                        <option value="{{ $y }}" {{ request('year', date('Y')) == $y ? 'selected' : '' }}>Tahun {{ $y }}</option>
                    @endfor
                </select>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-wallet2 text-primary fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Total Omzet</small>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($finansial['total_omzet'] ?? 0, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-success bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-cart-check text-success fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Jumlah Pesanan</small>
                        <h3 class="fw-bold mb-0">{{ $finansial['jumlah_order'] ?? 0 }} Order</h3>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-3 bg-white h-100">
                <div class="d-flex align-items-center">
                    <div class="bg-danger bg-opacity-10 p-3 rounded-3 me-3">
                        <i class="bi bi-exclamation-circle text-danger fs-3"></i>
                    </div>
                    <div>
                        <small class="text-muted d-block">Sisa Tagihan (Piutang)</small>
                        <h3 class="fw-bold mb-0">Rp {{ number_format($finansial['sisa_tagihan'] ?? 0, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <h5 class="fw-bold mb-4">Tren Pendapatan Bulanan</h5>
                <div id="revenueChart"></div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4 h-100 bg-white">
                <h5 class="fw-bold mb-4">Material Terpopuler</h5>
                <div id="productChart"></div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-header bg-white py-3 border-0 d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2"></i>Rincian Transaksi Terfilter</h5>
            @if(request('status_filter'))
                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary px-3 rounded-pill">
                    Filter: {{ request('status_filter') }}
                </span>
            @endif
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="bg-light">
                        <tr style="font-size: 11px; color: #6c757d; text-transform: uppercase; letter-spacing: 1px;">
                            <th class="ps-4 py-3">TANGGAL</th>
                            <th>ID ORDER</th>
                            <th>PELANGGAN</th>
                            <th>PRODUK & UKURAN</th>
                            <th class="text-end">TOTAL</th>
                            <th class="text-end text-danger">PIUTANG</th>
                            <th class="text-center">STATUS</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13px;">
                        @forelse($orders as $order)
                        <tr>
                            <td class="ps-4 text-muted">{{ $order->created_at->format('d/m/Y') }}</td>
                            <td class="fw-bold text-primary">#{{ $order->order_id }}</td>
                            <td>
                                <div class="fw-600">{{ $order->customer_name }}</div>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">{{ $order->material }}</div>
                                <small class="text-muted">{{ $order->width }}x{{ $order->height }} cm ({{ $order->quantity }} pcs)</small>
                            </td>
                            <td class="text-end fw-bold">Rp {{ number_format($order->price, 0, ',', '.') }}</td>
                            <td class="text-end text-danger fw-bold">
                                Rp {{ number_format($order->price - ($order->dp_amount ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                @php
                                    $badge = 'secondary';
                                    if($order->status == 'Bisa Diambil' || $order->status == 'Selesai') $badge = 'success';
                                    elseif($order->status == 'Proses Desain' || $order->status == 'Sedang Dicetak') $badge = 'primary';
                                    elseif($order->status == 'Menunggu Konfirmasi' || $order->status == 'Pesanan Masuk') $badge = 'warning';
                                @endphp
                                <span class="badge rounded-pill bg-{{ $badge }} bg-opacity-10 text-{{ $badge }} px-3 border border-{{ $badge }}" style="font-size: 10px;">
                                    {{ $order->status }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2 opacity-25"></i>
                                Tidak ada data pesanan untuk periode dan status ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // Grafik Omzet (Line/Area Chart)
    var optionsRevenue = {
        chart: { 
            type: 'area', 
            height: 350, 
            toolbar: { show: false }, 
            zoom: { enabled: false }, 
            fontFamily: 'Inter, sans-serif' 
        },
        colors: ['#0d6efd'],
        stroke: { curve: 'smooth', width: 3 },
        dataLabels: { enabled: false },
        series: [{ 
            name: 'Omzet', 
            data: @json($chartData ?? []) 
        }],
        xaxis: { 
            categories: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'] 
        },
        yaxis: { 
            labels: { 
                formatter: function (val) { return "Rp " + val.toLocaleString('id-ID'); } 
            } 
        },
    };
    new ApexCharts(document.querySelector("#revenueChart"), optionsRevenue).render();

    // Grafik Produk (Donut Chart)
    var optionsProduct = {
        chart: { type: 'donut', height: 320, fontFamily: 'Inter, sans-serif' },
        series: @json(isset($topProducts) ? $topProducts->pluck('total') : []),
        labels: @json(isset($topProducts) ? $topProducts->pluck('material') : []),
        colors: ['#0d6efd', '#198754', '#ffc107', '#dc3545', '#6610f2'],
        legend: { position: 'bottom' },
        plotOptions: { 
            pie: { 
                donut: { 
                    size: '65%',
                    labels: {
                        show: true,
                        total: {
                            show: true,
                            label: 'Total Order'
                        }
                    }
                } 
            } 
        }
    };
    new ApexCharts(document.querySelector("#productChart"), optionsProduct).render();
</script>

<style>
    .table-hover tbody tr:hover {
        background-color: rgba(13, 110, 253, 0.02);
    }
    .card {
        transition: transform 0.2s;
    }
    .card:hover {
        transform: translateY(-2px);
    }
    .fw-600 { font-weight: 600; }
</style>
@endsection