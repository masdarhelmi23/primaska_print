@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center mb-4">
        <a href="{{ route('admin.index') }}" class="btn btn-light rounded-circle me-3">
            <i class="bi bi-arrow-left"></i>
        </a>
        <h3 class="fw-bold m-0">Edit Pesanan #{{ $order->order_id }}</h3>
    </div>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <form action="{{ route('order.updateAll', $order->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <h6 class="fw-bold text-primary border-bottom pb-2">Data Pelanggan</h6>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Nama Pelanggan</label>
                        <input type="text" name="customer_name" class="form-control rounded-3" value="{{ $order->customer_name }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">WhatsApp</label>
                        <input type="text" name="wa_number" class="form-control rounded-3" value="{{ $order->wa_number }}" required>
                    </div>

                    <h6 class="fw-bold text-primary border-bottom pb-2 mt-4">Rincian Produk</h6>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Produk/Nama Order</label>
                        <input type="text" name="product" class="form-control rounded-3" value="{{ $order->product }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Bahan</label>
                        <input type="text" name="material" class="form-control rounded-3" value="{{ $order->material }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small fw-bold">Finishing</label>
                        <input type="text" name="finishing" class="form-control rounded-3" value="{{ $order->finishing }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Lebar (cm)</label>
                        <input type="number" name="width" class="form-control rounded-3" value="{{ $order->width }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Tinggi (cm)</label>
                        <input type="number" name="height" class="form-control rounded-3" value="{{ $order->height }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Jumlah (Qty)</label>
                        <input type="number" name="quantity" class="form-control rounded-3" value="{{ $order->quantity }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label small fw-bold">Target Selesai</label>
                        <input type="datetime-local" name="target_time" class="form-control rounded-3" 
                               value="{{ $order->target_time ? date('Y-m-d\TH:i', strtotime($order->target_time)) : '' }}">
                    </div>

                    <div class="col-12">
                        <label class="form-label small fw-bold">Keterangan / Catatan Khusus</label>
                        <textarea name="description" class="form-control rounded-3" rows="3" placeholder="Tambahkan instruksi khusus di sini...">{{ $order->description }}</textarea>
                    </div>

                    <h6 class="fw-bold text-primary border-bottom pb-2 mt-4">Pembayaran</h6>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-danger">Total Harga (Rp)</label>
                        <input type="number" name="price" class="form-control rounded-3 fw-bold text-danger" value="{{ $order->price }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold text-success">Sudah Bayar / DP (Rp)</label>
                        <input type="number" name="dp_amount" class="form-control rounded-3 fw-bold text-success" value="{{ $order->dp_amount }}">
                    </div>
                </div>

                <div class="mt-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 rounded-pill fw-bold shadow-sm">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.index') }}" class="btn btn-light px-4 rounded-pill">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection