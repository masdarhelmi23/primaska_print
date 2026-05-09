@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1">Kelola Pengeluaran / Modal</h3>
            <p class="text-muted small mb-0">Catat semua biaya operasional untuk perhitungan laba bersih otomatis.</p>
        </div>

        <form action="{{ route('expenses.index') }}" method="GET" class="d-flex gap-2">
            <select name="month_filter" class="form-select shadow-sm border-0 px-3" onchange="this.form.submit()" style="border-radius: 12px; min-width: 140px;">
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

            <select name="year_filter" class="form-select shadow-sm border-0 px-3" onchange="this.form.submit()" style="border-radius: 12px;">
                @for($y = date('Y'); $y >= 2024; $y--)
                    <option value="{{ $y }}" {{ request('year_filter', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
        </form>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4 p-4">
                <h5 class="fw-bold mb-3">Tambah Pengeluaran</h5>
                <form action="{{ route('expenses.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Tanggal</label>
                        <input type="date" name="expense_date" class="form-control" value="{{ date('Y-m-d') }}" required style="border-radius: 10px;">
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Nominal (Rp)</label>
                        <input type="number" name="amount" class="form-control" placeholder="Contoh: 50000" required style="border-radius: 10px;">
                    </div>
                    <div class="mb-3">
                        <label class="small text-muted fw-bold">Keterangan</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Contoh: Beli tinta, Bayar Listrik, dll" required style="border-radius: 10px;"></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill fw-bold">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white border-0 py-3 ps-4">
                    <h6 class="fw-bold text-dark m-0">Rincian Pengeluaran Terfilter</h6>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr class="text-muted" style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                                    <th class="ps-4 py-3">TANGGAL</th>
                                    <th>KETERANGAN</th>
                                    <th class="text-end">NOMINAL</th>
                                    <th class="text-center">AKSI</th>
                                </tr>
                            </thead>
                            <tbody style="font-size: 13px;">
                                @php $totalPerHalaman = 0; @endphp
                                @forelse($expenses as $ex)
                                @php $totalPerHalaman += $ex->amount; @endphp
                                <tr>
                                    <td class="ps-4 text-muted">{{ date('d/m/Y', strtotime($ex->expense_date)) }}</td>
                                    <td class="fw-bold">{{ $ex->description }}</td>
                                    <td class="text-end fw-bold">Rp {{ number_format($ex->amount, 0, ',', '.') }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('expenses.destroy', $ex->id) }}" method="POST" onsubmit="return confirm('Hapus data pengeluaran ini?')">
                                            @csrf @method('DELETE')
                                            <button class="btn btn-sm btn-outline-danger border-0"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-1 d-block opacity-25"></i>
                                        Belum ada data pengeluaran di periode ini.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                            @if($expenses->count() > 0)
                            <tfoot class="bg-light fw-bold">
                                <tr>
                                    <td colspan="2" class="ps-4">TOTAL TERFILTER</td>
                                    <td class="text-end text-danger">Rp {{ number_format($totalPerHalaman, 0, ',', '.') }}</td>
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
    .card { transition: transform 0.2s; }
    .card:hover { transform: translateY(-2px); }
    .form-control:focus { box-shadow: none; border-color: #0d6efd; }
    .table-hover tbody tr:hover { background-color: rgba(13, 110, 253, 0.02); }
</style>
@endsection