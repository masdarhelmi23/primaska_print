@extends('layouts.admin')

@section('content')
<style>
    /* Custom Styling Premium */
    .premium-card {
        border: none;
        border-radius: 24px;
        background: #ffffff;
        box-shadow: 0 10px 40px rgba(0,0,0,0.03);
        transition: all 0.3s ease;
    }
    .user-avatar {
        width: 45px;
        height: 45px;
        background: linear-gradient(135deg, #6366f1 0%, #a855f7 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        font-weight: 700;
        font-size: 1.2rem;
        box-shadow: 0 4px 12px rgba(99, 102, 241, 0.3);
    }
    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 1px;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.5rem 1rem;
    }
    .table tbody td {
        padding: 1.2rem 1rem;
        border-bottom: 1px solid #f8fafc;
        color: #334155;
    }
    .role-pill {
        padding: 6px 16px;
        border-radius: 100px;
        font-weight: 700;
        font-size: 11px;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }
    .btn-add-user {
        background: #1e293b;
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 15px;
        font-weight: 600;
        transition: all 0.3s;
        box-shadow: 0 10px 20px rgba(30, 41, 59, 0.2);
    }
    .btn-add-user:hover {
        background: #0f172a;
        transform: translateY(-2px);
        color: white;
    }
    .modal-content {
        border: none;
        border-radius: 24px;
    }
</style>

<div class="container-fluid py-4">
    <div class="row align-items-center mb-5">
        <div class="col-md-6">
            <h2 class="fw-800 text-dark mb-1">Master Control: User</h2>
            <p class="text-muted mb-0">Kelola hak akses dan identitas pengelola Primaska Digital.</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button class="btn btn-add-user" data-bs-toggle="modal" data-bs-target="#modalTambahUser">
                <i class="bi bi-person-plus-fill me-2"></i> Tambah Akses Baru
            </button>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="premium-card p-3 border-start border-primary border-4">
                <small class="text-muted fw-bold d-block mb-1">Total Pengguna</small>
                <h4 class="fw-800 mb-0">{{ $users->count() }} Akun</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card p-3 border-start border-danger border-4">
                <small class="text-muted fw-bold d-block mb-1">Level Owner</small>
                <h4 class="fw-800 mb-0">{{ $users->filter(fn($u) => strtolower(trim($u->role)) == 'owner')->count() }} User</h4>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 15px;">
            <strong>Berhasil!</strong> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 15px;">
            <strong>Gagal!</strong> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card premium-card overflow-hidden">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Profil Pengguna</th>
                            <th>Username</th>
                            <th>Wewenang (Role)</th>
                            <th class="text-end pe-4">Manajemen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $user)
                        <tr class="row-hover">
                            <td class="ps-4">
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar me-3">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <div class="fw-bold text-dark fs-6">{{ $user->name }}</div>
                                        <small class="text-muted">{{ strtolower(trim($user->role)) == 'owner' ? 'Sistem Utama' : 'Staf Produksi' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-light text-dark fw-bold border px-3 py-2">
                                    <i class="bi bi-at text-primary me-1"></i>{{ $user->username }}
                                </span>
                            </td>
                            <td>
                                @if(strtolower(trim($user->role)) == 'owner')
                                    <span class="role-pill bg-danger bg-opacity-10 text-danger border border-danger">
                                        <i class="bi bi-shield-check me-1"></i> Master Owner
                                    </span>
                                @else
                                    <span class="role-pill bg-success bg-opacity-10 text-success border border-success">
                                        <i class="bi bi-person-badge me-1"></i> Admin Staf
                                    </span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($user->id != Auth::id())
                                    <div class="btn-group shadow-sm rounded-3">
                                        <button class="btn btn-white btn-sm border-end" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalEditUser{{ $user->id }}">
                                            <i class="bi bi-pencil-square text-primary"></i>
                                        </button>
                                        
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-white btn-sm">
                                                <i class="bi bi-trash3-fill text-danger"></i>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="badge bg-dark rounded-pill px-3 py-2 role-pill opacity-75">
                                        <i class="bi bi-person-check me-1"></i> Sesi Aktif
                                    </span>
                                @endif
                            </td>
                        </tr>

                        <div class="modal fade" id="modalEditUser{{ $user->id }}" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content p-4">
                                    <div class="modal-header border-0">
                                        <h5 class="fw-800">Edit Akses Pengguna</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body text-start">
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Nama Lengkap</label>
                                                <input type="text" name="name" class="form-control" value="{{ $user->name }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Username</label>
                                                <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Role</label>
                                                <select name="role" class="form-select">
                                                    <option value="admin" {{ strtolower(trim($user->role)) == 'admin' ? 'selected' : '' }}>Admin Staf</option>
                                                    <option value="owner" {{ strtolower(trim($user->role)) == 'owner' ? 'selected' : '' }}>Master Owner</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-bold">Password <small class="text-muted">(Kosongkan jika tidak ganti)</small></label>
                                                <input type="password" name="password" class="form-control">
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0">
                                            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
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

<div class="modal fade" id="modalTambahUser" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">
            <div class="modal-header border-0">
                <h5 class="fw-800">Tambah Akses Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="{{ route('users.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    {{-- Pesan Error Validasi Muncul di Sini --}}
                    @if ($errors->any())
                        <div class="alert alert-danger py-2 mb-3" style="border-radius: 12px;">
                            <ul class="mb-0 small">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label fw-bold">Nama Lengkap</label>
                        <input type="text" name="name" class="form-control" placeholder="Masukkan nama" value="{{ old('name') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Role</label>
                        <select name="role" class="form-select">
                            <option value="admin">Admin Staf</option>
                            <option value="owner">Master Owner</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark px-4">Daftarkan User</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Script untuk auto-show modal jika ada error --}}
@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var myModal = new bootstrap.Modal(document.getElementById('modalTambahUser'));
        myModal.show();
    });
</script>
@endif

@endsection