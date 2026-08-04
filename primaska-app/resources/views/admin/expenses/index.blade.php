@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Pengeluaran / Modal</h3>
            <p class="text-muted small mb-0">Catat semua biaya operasional untuk perhitungan laba bersih otomatis.</p>
        </div>

        <form action="{{ route('expenses.index') }}" method="GET" class="d-flex gap-2">
            <select name="month_filter" class="form-select shadow-sm px-3 fw-medium" onchange="this.form.submit()" style="border-radius: 12px; min-width: 140px;">
                <option value="">Semua Bulan</option>
                @php
                    $bulanArr = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April', 5 => 'Mei', 6 => 'Juni',
                        7 => 'Juli', 8 => 'Agustus', 9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                @endphp
                @foreach($bulanArr as $key => $name)
                    <option value="{{ $key }}" {{ request('month_filter', date('n')) == $key ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>

            <select name="year_filter" class="form-select shadow-sm px-3 fw-medium" onchange="this.form.submit()" style="border-radius: 12px;">
                @for($y = date('Y'); $y >= 2024; $y--)
                    <option value="{{ $y }}" {{ request('year_filter', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-4 border-bottom pb-3">Tambah Pengeluaran</h5>
                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="small text-dark fw-bold mb-1">Tanggal</label>
                        <input type="date" name="expense_date" class="form-control fw-medium" value="{{ date('Y-m-d') }}" required style="border-radius: 10px;">
                    </div>
                    <div class="mb-3">
                        <label class="small text-dark fw-bold mb-1">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control fw-medium" placeholder="Contoh: 50000" required style="border-radius: 10px;">
                    </div>
                    <div class="mb-4">
                        <label class="small text-dark fw-bold mb-1">Keterangan</label>
                        <textarea name="description" class="form-control fw-medium" rows="3" placeholder="Contoh: Beli tinta, Bayar Listrik, dll" required style="border-radius: 10px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold border-2 shadow-sm py-2">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 ps-4">
                    <h6 class="fw-bold text-dark m-0"><i class="bi bi-card-list text-primary me-2"></i> Rincian Pengeluaran Terfilter</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light border-bottom border-2">
                                <tr class="text-dark fw-bold" style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                    <th class="ps-4 py-3 border-0">TANGGAL</th>
                                    <th class="border-0">KETERANGAN</th>
                                    <th class="text-end border-0">NOMINAL</th>
                                    <th class="text-center border-0 pe-4">AKSI</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 13px;">
                                @php $totalPerHalaman = 0; @endphp
                                @forelse($expenses as $ex)
                                @php $totalPerHalaman += $ex->amount; @endphp
                                <tr>
                                    <td class="ps-4 text-muted fw-medium">{{ date('d/m/Y', strtotime($ex->expense_date)) }}</td>
                                    <td class="fw-bold text-dark">{{ $ex->description }}</td>
                                    <td class="text-end fw-bold text-dark">Rp {{ number_format($ex->amount, 0, ',', '.') }}</td>
                                    <td class="text-center pe-4">
                                        <form action="{{ route('expenses.destroy', $ex->id) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger border-2 fw-bold"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block opacity-25 mb-2"></i>
                                        <span class="fw-medium">Belum ada data pengeluaran di periode ini.</span>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($expenses->count() > 0)
                            <tfoot class="bg-light fw-bold border-top border-2">
                                <tr>
                                    <td colspan="2" class="ps-4 py-3">TOTAL TERFILTER</td>
                                    <td class="text-end text-danger fs-6 py-3">Rp {{ number_format($totalPerHalaman, 0, ',', '.') }}</td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            @endif
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Outline pada Card diperjelas */
    .card { 
        transition: all 0.3s ease; 
        border: 2px solid rgba(13, 110, 253, 0.2) !important; 
    }
    .card:hover { 
        transform: translateY(-3px); 
        border-color: rgba(13, 110, 253, 0.5) !important;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08) !important;
    }
    
    /* Outline pada form input & select diperjelas */
    .form-control, .form-select { 
        border: 2px solid #cbd5e1 !important; 
        background-color: #f8fafc;
        transition: all 0.3s ease;
    }
    .form-control:focus, .form-select:focus { 
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.15) !important; 
        border-color: #0d6efd !important; 
    }

    /* Outline pada header card */
    .card-header {
        border-bottom: 2px solid rgba(13, 110, 253, 0.1) !important;
    }

    /* Outline pada baris tabel */
    .table-hover tbody tr {
        border-bottom: 1px solid #e2e8f0;
    }
    .table-hover tbody tr:last-child {
        border-bottom: none;
    }
    .table-hover tbody tr:hover { 
        background-color: rgba(13, 110, 253, 0.04); 
    }
</style>
@endsection