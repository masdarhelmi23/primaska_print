@extends('layouts.admin')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold mb-1 text-dark">Monitor Meja Produksi</h3>
            <p class="badge bg-light text-dark border ms-2">Tips: Klik 2x pada baris untuk detail</span></p>
        </div>
        
        <form action="{{ route('admin.produksi') }}" method="GET" class="d-flex gap-2" id="filterForm">
            <div class="input-group input-group-sm shadow-sm" style="width: 160px;">
                <span class="input-group-text bg-white border-0"><i class="bi bi-aspect-ratio"></i></span>
                <input type="number" name="filter_ukuran" class="form-control border-0" placeholder="Ukuran (cm)" value="{{ request('filter_ukuran') }}">
            </div>

            <select name="status_filter" id="status_filter" class="form-select form-select-sm border-0 shadow-sm px-3" style="border-radius: 8px; width: 180px;" onchange="this.form.submit()">
                <option value="Sedang Dicetak" {{ request('status_filter', 'Sedang Dicetak') == 'Sedang Dicetak' ? 'selected' : '' }}>Sedang Dicetak</option>
                <option value="Bisa Diambil" {{ request('status_filter') == 'Bisa Diambil' ? 'selected' : '' }}>Sudah Bisa Diambil</option>
                <option value="Selesai" {{ request('status_filter') == 'Selesai' ? 'selected' : '' }}>Selesai</option>
            </select>

            <button type="submit" class="btn btn-sm btn-primary px-3 rounded-3">Cari</button>
            
            @if(request('filter_ukuran') || (request('status_filter') && request('status_filter') != 'Sedang Dicetak'))
                <a href="{{ route('admin.produksi') }}" class="btn btn-sm btn-light border shadow-sm rounded-3">Reset</a>
            @endif
        </form>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-dark text-white rounded-4 h-100">
                <small class="opacity-75">Total Pesanan</small>
                <h2 class="fw-bold m-0" id="stat-total">{{ \App\Models\Order::count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-primary text-white rounded-4 h-100">
                <small class="opacity-75">Dalam Produksi</small>
                <h2 class="fw-bold m-0" id="stat-proses">{{ \App\Models\Order::whereIn('status', ['Proses Desain', 'Sedang Dicetak', 'Menunggu Konfirmasi'])->count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-success text-white rounded-4 h-100">
                <small class="opacity-75">Siap Diambil</small>
                <h2 class="fw-bold m-0" id="stat-siap">{{ \App\Models\Order::where('status', 'Bisa Diambil')->count() }}</h2>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm p-3 bg-info text-white rounded-4 h-100" style="background-color: #05b171 !important;">
                <small class="opacity-75">Selesai/Diambil</small>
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
                    <tbody style="font-size: 13px;">
                        @forelse($orders as $order)
                        @php
                            $target = \Carbon\Carbon::parse($order->target_time);
                            $isLate = $target->isPast() && !in_array($order->status, ['Bisa Diambil', 'Selesai']);
                            
                            $badgeColor = 'warning';
                            if($order->status == 'Bisa Diambil') $badgeColor = 'primary';
                            if($order->status == 'Selesai') $badgeColor = 'success';
                        @endphp
                        <tr id="row-{{ $order->id }}" 
                            class="{{ $order->is_printed ? 'bg-light' : '' }} {{ $isLate ? 'table-danger' : '' }} transition-row clickable-row"
                            ondblclick="showDetailProduksi({{ json_encode($order) }})"
                            title="Klik 2x untuk detail rincian"
                            style="cursor: pointer;">
                            
                            <td class="ps-4">
                                <div class="form-check d-flex justify-content-center">
                                    <input class="form-check-input border-primary shadow-none" type="checkbox" 
                                           style="width: 24px; height: 24px; cursor: pointer;"
                                           onchange="updatePrintedStatus({{ $order->id }}, this.checked)"
                                           {{ $order->is_printed ? 'checked' : '' }}>
                                </div>
                            </td>
                            <td>
                                <div class="fw-bold {{ $isLate ? 'text-danger' : 'text-dark' }}">
                                    {{ $target->format('H:i') }}
                                </div>
                                <small class="text-muted">{{ $target->format('d M') }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">#{{ $order->order_id }}</div>
                                <div class="text-muted" style="font-size: 12px;">{{ $order->customer_name }}</div>
                            </td>
                            <td>
                                <div class="mb-1">
                                    <span class="fw-bold text-dark">{{ $order->material }}</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size: 10px;">{{ $order->quantity }} pcs</span>
                                </div>
                                <div class="mb-1">
                                    <span class="badge bg-warning text-dark border border-warning px-2 py-1" style="font-size: 11px;">
                                        <i class="bi bi-scissors me-1"></i> {{ strtoupper($order->finishing ?? 'Tanpa Finishing') }}
                                    </span>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-white text-dark border px-2 py-1 fw-normal">
                                    {{ $order->width }}x{{ $order->height }} cm
                                </span>
                            </td>
                            <td class="text-center">
                                <span id="badge-status-{{ $order->id }}" class="badge bg-{{ $badgeColor }} bg-opacity-10 text-{{ $badgeColor }} px-3 border border-{{ $badgeColor }}">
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
                                    <span class="text-muted small fw-bold"><i class="bi bi-check2-all"></i> Sudah Diambil</span>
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
                        <div class="rounded-3 border overflow-hidden bg-light d-flex align-items-center justify-content-center" style="height: 250px;">
                            <img id="detailImage" src="" class="img-fluid" style="max-height: 100%; object-fit: contain;" onerror="this.src='/img/no-image.png'">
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
                                    <span id="detailCustomer" class="fw-bold text-dark">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Status Pembayaran:</small>
                                    <span id="detailPayment" class="badge rounded-pill">-</span>
                                </div>
                            </div>
                        </div>

                        <div class="card border-0 bg-light rounded-3 p-3">
                            <h6 class="fw-bold border-bottom pb-2 mb-3 text-primary">Spesifikasi Cetak</h6>
                            <div class="row g-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Bahan:</small>
                                    <span id="detailMaterial" class="fw-bold fs-5">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Ukuran:</small>
                                    <span id="detailSize" class="fw-bold fs-5 text-danger">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Finishing:</small>
                                    <span id="detailFinishing" class="badge bg-warning text-dark fs-6">-</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Jumlah:</small>
                                    <span id="detailQty" class="fw-bold fs-5">-</span>
                                </div>
                                <div class="col-12 mt-3 pt-2 border-top">
                                    <small class="text-muted d-block">Catatan Produksi:</small>
                                    <p id="detailNote" class="text-dark font-monospace small bg-white p-2 rounded border">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<style>
    .transition-row { transition: all 0.5s ease; }
    .row-fade-out { opacity: 0; transform: translateX(20px); }
    .clickable-row:hover { background-color: rgba(13, 110, 253, 0.05) !important; }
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
        payBadge.className = 'badge rounded-pill ' + (order.payment_status === 'settlement' ? 'bg-success' : 'bg-danger');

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
                    if (data.new_status === 'Bisa Diambil') {
                        btnContainer.innerHTML = `<button type="button" onclick="updateStatusProduction(${orderId}, 'Selesai')" class="btn btn-sm btn-success px-3 rounded-pill shadow-sm">Tandai Selesai</button>`;
                    } else {
                        btnContainer.innerHTML = `<span class="text-muted small fw-bold"><i class="bi bi-check2-all"></i> Sudah Diambil</span>`;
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