@extends('layouts.admin')

@section('content')
<style>
    .premium-card {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
    }
    .category-icon {
        width: 40px;
        height: 40px;
        background: rgba(99, 102, 241, 0.1);
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-weight: 700;
    }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        padding: 1.5rem 1rem;
    }
    .price-tag {
        background: rgba(16, 185, 129, 0.1);
        color: #10b981;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 700;
    }
    /* Warna Khusus Reseller */
    .price-tag-reseller {
        background: rgba(59, 130, 246, 0.1);
        color: #3b82f6;
        padding: 5px 12px;
        border-radius: 8px;
        font-weight: 700;
    }
    .btn-add {
        background: #1e293b;
        color: white;
        border-radius: 12px;
        padding: 10px 20px;
        font-weight: 600;
        transition: all 0.3s;
    }
    .btn-add:hover {
        background: #0f172a;
        transform: translateY(-2px);
        color: white;
    }
</style>

<div class="container-fluid py-4">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-800 text-dark mb-1">Kategori & Price List</h2>
            <p class="text-muted mb-0">Atur daftar produk dan harga satuan untuk pelanggan Primaska.</p>
        </div>
        <div class="col-md-6 text-md-end">
            <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#modalTambahKategori">
                <i class="bi bi-plus-circle-fill me-2"></i> Tambah Kategori Baru
            </button>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-3">
            <div class="premium-card p-3 border-start border-primary border-4">
                <small class="text-muted fw-bold d-block mb-1">Total Kategori</small>
                <h4 class="fw-800 mb-0">{{ $categories->count() }} Produk</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    <div class="card premium-card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Kategori</th>
                            <th>Satuan (Unit)</th>
                            <th>Harga Normal</th>
                            {{-- PROTEKSI ROLE: Hanya Owner/Admin --}}
                            @if(in_array(Auth::user()->role, ['owner', 'admin']))
                                <th>Harga Reseller</th>
                            @endif
                            <th>Status</th>
                            <th class="text-end pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $cat)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="category-icon me-3">
                                        <i class="bi bi-tag-fill"></i>
                                    </div>
                                    <span class="fw-bold text-dark">{{ $cat->name }}</span>
                                </div>
                            </td>
                            <td><span class="text-muted">{{ $cat->unit }}</span></td>
                            <td>
                                <span class="price-tag">Rp {{ number_format($cat->price, 0, ',', '.') }}</span>
                            </td>
                            {{-- TAMPILKAN HARGA RESELLER JIKA ROLE SESUAI --}}
                            @if(in_array(Auth::user()->role, ['owner', 'admin']))
                                <td>
                                    <span class="price-tag-reseller">Rp {{ number_format($cat->price_reseller ?? 0, 0, ',', '.') }}</span>
                                </td>
                            @endif
                            <td>
                                <span class="badge rounded-pill {{ $cat->is_active ? 'bg-success' : 'bg-secondary' }} bg-opacity-10 {{ $cat->is_active ? 'text-success' : 'text-secondary' }} border">
                                    {{ $cat->is_active ? 'Aktif' : 'Non-Aktif' }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <button class="btn btn-light btn-sm rounded-3 me-1" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $cat->id }}">
                                    <i class="bi bi-pencil-square text-primary"></i>
                                </button>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST" class="d-inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-light btn-sm rounded-3" onclick="return confirm('Hapus kategori ini?')">
                                        <i class="bi bi-trash text-danger"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEdit{{ $cat->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-4 rounded-4 border-0">
                                    <h5 class="fw-800 mb-4">Edit Kategori</h5>
                                    <form action="{{ route('categories.update', $cat->id) }}" method="POST">
                                        @csrf @method('PUT')
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Nama Kategori</label>
                                            <input type="text" name="name" class="form-control rounded-3" value="{{ $cat->name }}" required>
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Satuan</label>
                                            <input type="text" name="unit" class="form-control rounded-3" value="{{ $cat->unit }}" required>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold">Harga Normal (Rp)</label>
                                                <input type="number" name="price" class="form-control rounded-3" value="{{ $cat->price }}" required>
                                            </div>
                                            {{-- INPUT RESELLER (HANYA OWNER/ADMIN) --}}
                                            @if(in_array(Auth::user()->role, ['owner', 'admin']))
                                            <div class="col-md-6 mb-3">
                                                <label class="form-label fw-bold text-primary">Harga Reseller (Rp)</label>
                                                <input type="number" name="price_reseller" class="form-control rounded-3 border-primary" value="{{ $cat->price_reseller ?? 0 }}">
                                            </div>
                                            @endif
                                        </div>
                                        <div class="text-end mt-3">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary rounded-3 px-4">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalTambahKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4 rounded-4 border-0 shadow">
            <h5 class="fw-800 mb-4">Tambah Kategori Baru</h5>
            <form action="{{ route('categories.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-bold">Nama Kategori</label>
                    <input type="text" name="name" class="form-control rounded-3" placeholder="Contoh: Sticker Chromo" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-bold">Satuan</label>
                    <select name="unit" class="form-select rounded-3" required>
                        <option value="Meter">Meter</option>
                        <option value="Cm">Centimeter</option>
                        <option value="Pcs">Pcs / Lembar</option>
                        <option value="A3">A3+</option>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Harga Dasar (Rp)</label>
                        <input type="number" name="price" class="form-control rounded-3" placeholder="0" required>
                    </div>
                    {{-- INPUT RESELLER UNTUK DATA BARU --}}
                    @if(in_array(Auth::user()->role, ['owner', 'admin']))
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold text-primary">Harga Reseller (Rp)</label>
                        <input type="number" name="price_reseller" class="form-control rounded-3 border-primary" placeholder="0">
                    </div>
                    @endif
                </div>
                <div class="text-end mt-3">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-3 px-4">Simpan Kategori</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection