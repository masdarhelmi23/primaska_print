@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Monitor Meja Produksi</h3>
            <p class="badge bg-light text-secondary border ms-2 shadow-sm fw-normal">Tips: Klik 2x pada baris untuk detail</p>
        </div>
        
        <form action="{{ route('admin.produksi') }}" method="GET" class="d-flex gap-2" id="filterForm">
            <div class="input-group input-group-sm shadow-sm" style="width: 160px;">
                <span class="input-group-text bg-white border-0 text-primary"><i class="bi bi-aspect-ratio"></i></span>
                <input type="number" name="filter_ukuran" class="form-control border-0" placeholder="Ukuran (cm)" value="{{ request('filter_ukuran') }}">
            </div>

            <select name="status_filter" id="status_filter" class="form-select form-select-sm border-0 shadow-sm px-3" style="border-radius: 8px; width: 180px;" onchange="this.form.submit()">
                <option value="Sedang Dicetak" {{ request('status_filter', 'Sedang Dicetak') == 'Sedang Dicetak' ? 'selected' : '' }}>Sedang Dicetak</option>
                <option value="Bisa Diambil" {{ request('status_filter') == 'Bisa Diambil' ? 'selected' : '' }}>Sudah Bisa Diambil</option>
                <option value="Selesai" {{ request('status_filter') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn btn-sm btn-primary px-3 rounded-3 shadow-sm">Cari</button>
            
            @if(request('filter_ukuran') || (request('status_filter') && request('status_filter') != 'Sedang Dicetak'))
                <a href="{{ route('admin.produksi') }}" class="btn btn-sm btn-light border shadow-sm rounded-3">Reset</a>
            @endif
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-dark text-white rounded-4 h-100">
                <small class="opacity-75 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Total Pesanan</small>
                <h2 class="fw-bold m-0" id="stat-total">{{ \App\Models\Order::count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-primary text-white rounded-4 h-100">
                <small class="opacity-75 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Dalam Produksi</small>
                <h2 class="fw-bold m-0" id="stat-proses">{{ \App\Models\Order::whereIn('status', ['Proses Desain', 'Sedang Dicetak', 'Menunggu Konfirmasi'])->count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-success text-white rounded-4 h-100">
                <small class="opacity-75 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Siap Diambil</small>
                <h2 class="fw-bold m-0" id="stat-siap">{{ \App\Models\Order::where('status', 'Bisa Diambil')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 text-white rounded-4 h-100" style="background-color: #05b171 !important;">
                <small class="opacity-75 text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">Selesai/Diambil</small>
                <h2 class="fw-bold m-0" id="stat-selesai">{{ \App\Models\Order::where('status', 'Selesai')->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="productionTable">
                    <thead class="bg-dark text-white">
                        <tr style="font-size: 11px; text-transform: uppercase; letter-spacing: 1px;">
                            <th class="ps-4 py-3 text-center" style="width: 80px;">Cetak?</th>
                            <th>Deadline</th>
                            <th>ID dan Pelanggan</th>
                            <th>Detail Produk & Finishing</th> 
                            <th class="text-center">Ukuran</th>
                            <th class="text-center">Status</th>
                            <th class="text-center pe-4">Aksi Akhir</th>
                        </tr>
                    </thead>
                    <tbody style="font-size: 13.5px;">
                        @forelse($orders as $order)
                        @php
                            $target = \Carbon\Carbon::parse($order->target_time);
                            $isLate = $target->isPast() && !in_array($order->status, ['Bisa Diambil', 'Selesai']);
                            
                            $badgeColor = 'warning';
                            $textColor = 'text-dark';
                            
                            if($order->status == 'Bisa Diambil') {
                                $badgeColor = 'primary';
                                $textColor = 'text-white';
                            }
                            if($order->status == 'Selesai') {
                                $badgeColor = 'success';
                                $textColor = 'text-white';
                            }
                        @endphp
                        <tr id="row-{{ $order->id }}" 
                            class="{{ $order->is_printed ? 'bg-light' : '' }} {{ $isLate ? 'table-danger border-danger' : 'border-bottom' }} transition-row clickable-row"
                            ondblclick="showDetailProduksi({{ json_encode($order) }})"
                            title="Klik 2x untuk detail rincian"
                            style="cursor: pointer;">
                            
                            <td class="ps-4">
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input shadow-sm border-secondary" type="checkbox" 
                                           style="width: 20px; height: 20px; cursor: pointer;"
                                           onchange="updatePrintedStatus({{ $order->id }}, this.checked)"
                                           {{ $order->is_printed ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold fs-6 {{ $isLate ? 'text-danger' : 'text-dark' }}">
                                    {{ $target->format('H:i') }}
                                </div>
                                <small class="{{ $isLate ? 'text-danger opacity-75' : 'text-muted' }}">{{ $target->format('d M') }}</small>
                            </td>
                            <td>
                                <div class="fw-bold text-dark fs-6">#{{ $order->order_id }}</div>
                                <div class="text-secondary" style="font-size: 12px;">{{ $order->customer_name }}</div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="fw-medium text-dark">{{ $order->material }}</span>
                                    <span class="badge bg-primary text-white ms-1 shadow-sm fw-normal" style="font-size: 10px;">{{ $order->quantity }} pcs</span>
                                </div>
                                <div class="mb-1">
                                    <span class="badge bg-warning text-dark border border-warning px-2 py-1 shadow-sm fw-medium" style="font-size: 10px;">
                                        <i class="bi bi-scissors me-1"></i> {{ strtoupper($order->finishing ?? 'Tanpa Finishing') }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-white text-dark border shadow-sm px-2 py-1 fw-medium" style="font-size: 12px;">
                                    {{ $order->width }}x{{ $order->height }} cm
                                </span>
                            </td>
                            <td class="text-center">
                                <span id="badge-status-{{ $order->id }}" class="badge bg-{{ $badgeColor }} {{ $textColor }} px-3 py-2 shadow-sm border border-{{ $badgeColor }} fw-medium">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="text-center pe-4" id="action-container-{{ $order->id }}">
                                @if($order->status == 'Sedang Dicetak')
                                    <button type="button" onclick="updateStatusProduction({{ $order->id }}, 'Bisa Diambil')" class="btn btn-sm btn-primary px-3 rounded-pill shadow-sm">
                                        Selesai & Kabari
                                    </button>
                                @elseif($order->status == 'Bisa Diambil')
                                    <button type="button" onclick="updateStatusProduction({{ $order->id }}, 'Selesai')" class="btn btn-sm btn-success px-3 rounded-pill shadow-sm">
                                        Tandai Selesai
                                    </button>
                                @else
                                    <span class="text-muted small fw-medium"><i class="bi bi-check2-all fs-5 text-success align-middle"></i> Sudah Diambil</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr id="emptyRow">
                            <td colspan="7" class="text-center py-5 text-muted">
                                Tidak ada antrean produksi untuk status ini.
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- MODAL DETAIL --}}
<div class="modal fade" id="modalDetailProduksi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header bg-dark text-white border-0 py-3 rounded-top-4">
                <h5 class="modal-title fw-bold" id="detailOrderTitle">Rincian Produksi #000</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row">
                    <div class="col-md-5 mb-3">
                        <label class="small text-muted mb-2 d-block">Preview Desain:</label>
                        <div class="rounded-3 border overflow-hidden bg-light d-flex align-items-center justify-content-center shadow-sm" style="height: 250px;">
                            <img id="detailImage" src="" class="img-fluid" style="max-height: 100%; object-fit: contain;" onerror="this.src='/img/no-image.png'">
                        </div>
                        <div class="mt-3">
                            <a id="detailDownload" href="" class="btn btn-outline-dark btn-sm w-100 rounded-pill shadow-sm" target="_blank">
                                <i class="bi bi-download me-2"></i>Download File Desain
                            </a>
                        </div>
                    </div>
                    <div class="col-md-7">
                        <div class="card border-0 bg-light rounded-3 p-3 mb-3 shadow-sm">
                            <h6 class="fw-bold border-bottom pb-2 mb-3">Informasi Pesanan</h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <small class="text-muted d-block">Pelanggan:</small>
                                    <span id="detailCustomer" class="fw-medium text-dark fs-6">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Status Pembayaran:</small>
                                    <span id="detailPayment" class="badge rounded-pill shadow-sm fw-medium">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 bg-light rounded-3 p-3 shadow-sm">
                            <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Spesifikasi Cetak</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Bahan:</small>
                                    <span id="detailMaterial" class="fw-medium fs-5 text-dark">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Ukuran:</small>
                                    <span id="detailSize" class="fw-medium fs-5 text-danger">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Finishing:</small>
                                    <span id="detailFinishing" class="badge bg-warning text-dark fs-6 shadow-sm border border-warning fw-medium">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Jumlah:</small>
                                    <span id="detailQty" class="fw-medium fs-5 text-dark">-</span>
                                </div>
                                <div class="col-12 mt-3 pt-2 border-top">
                                    <small class="text-muted d-block">Catatan Produksi:</small>
                                    <p id="detailNote" class="text-dark font-monospace small bg-white p-2 rounded border shadow-sm">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4 shadow-sm" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-row { transition: all 0.3s ease; }
    .row-fade-out { opacity: 0; transform: translateX(20px); }
    .clickable-row:hover { background-color: rgba(13, 110, 253, 0.05) !important; }
    
    /* Memperbaiki tampilan tabel saat telat (danger) agar lebih soft dan elegan */
    .table-danger td { background-color: #fff0f1 !important; }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // FUNGSI UNTUK MENAMPILKAN MODAL DETAIL (DBLCLICK)
    function showDetailProduksi(order) {
        // Set Judul & Data Dasar
        document.getElementById('detailOrderTitle').innerText = 'Rincian Produksi #' + order.order_id;
        document.getElementById('detailCustomer').innerText = order.customer_name;
        document.getElementById('detailMaterial').innerText = order.material;
        document.getElementById('detailSize').innerText = order.width + ' x ' + order.height + ' cm';
        document.getElementById('detailFinishing').innerText = (order.finishing || 'Tanpa Finishing').toUpperCase();
        document.getElementById('detailQty').innerText = order.quantity + ' pcs';
        document.getElementById('detailNote').innerText = order.catatan || 'Tidak ada catatan khusus.';
        
        // Set Payment Badge
        const payBadge = document.getElementById('detailPayment');
        payBadge.innerText = (order.payment_status || 'Belum Lunas').toUpperCase();
        payBadge.className = 'badge rounded-pill shadow-sm fw-medium ' + (order.payment_status === 'settlement' ? 'bg-success text-white' : 'bg-danger text-white');

        // Set Preview Gambar
        const imgPath = order.file_desain ? '/uploads/designs/' + order.file_desain : '/img/no-image.png';
        document.getElementById('detailImage').src = imgPath;
        document.getElementById('detailDownload').href = imgPath;

        // Munculkan Modal
        var myModal = new bootstrap.Modal(document.getElementById('modalDetailProduksi'));
        myModal.show();
    }

    function updateStatusProduction(orderId, newStatus) {
        const btnContainer = document.getElementById('action-container-' + orderId);
        const originalContent = btnContainer.innerHTML;
        const row = document.getElementById('row-' + orderId);

        btnContainer.innerHTML = '<span class="spinner-border spinner-border-sm text-primary"></span>';

        fetch(`/admin/order/update-status/${orderId}`, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ status: newStatus })
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                if(data.stats) {
                    document.getElementById('stat-total').innerText = data.stats.total;
                    document.getElementById('stat-proses').innerText = data.stats.proses;
                    document.getElementById('stat-siap').innerText = data.stats.siap;
                    document.getElementById('stat-selesai').innerText = data.stats.selesai;
                }

                const currentFilter = document.getElementById('status_filter').value;
                if (newStatus !== currentFilter) {
                    row.classList.add('row-fade-out');
                    setTimeout(() => {
                        row.remove();
                        const tbody = document.querySelector('#productionTable tbody');
                        if (tbody.querySelectorAll('tr').length === 0) {
                            tbody.innerHTML = `<tr id="emptyRow"><td colspan="7" class="text-center py-5 text-muted">Tidak ada antrean produksi untuk status ini.</td></tr>`;
                        }
                    }, 500);
                } else {
                    const badge = document.getElementById('badge-status-' + orderId);
                    badge.innerText = data.new_status;
                    
                    // Update warna badge secara live
                    if(data.new_status === 'Bisa Diambil') {
                        badge.className = 'badge bg-primary text-white px-3 py-2 shadow-sm border border-primary fw-medium';
                        btnContainer.innerHTML = `<button type="button" onclick="updateStatusProduction(${orderId}, 'Selesai')" class="btn btn-sm btn-success px-3 rounded-pill shadow-sm">Tandai Selesai</button>`;
                    } else if (data.new_status === 'Selesai') {
                        badge.className = 'badge bg-success text-white px-3 py-2 shadow-sm border border-success fw-medium';
                        btnContainer.innerHTML = `<span class="text-muted small fw-medium"><i class="bi bi-check2-all fs-5 text-success align-middle"></i> Sudah Diambil</span>`;
                    }
                }

                const Toast = Swal.mixin({
                    toast: true, position: 'top-end', showConfirmButton: false, timer: 2000
                });
                Toast.fire({ icon: 'success', title: `Berhasil diupdate ke ${data.new_status}` });
            }
        })
        .catch(err => {
            btnContainer.innerHTML = originalContent;
            console.error(err);
        });
    }

    function updatePrintedStatus(orderId, isChecked) {
        const row = document.getElementById('row-' + orderId);
        fetch('/admin/order/toggle-printed/' + orderId, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ is_printed: isChecked ? 1 : 0 })
        })
        .then(response => response.json())
        .then(data => {
            if(data.success) {
                if(isChecked) row.classList.add('bg-light');
                else row.classList.remove('bg-light');
            }
        });
    }
</script>
@endsection