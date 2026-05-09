@extends('layouts.admin')

@section('content')
<div class="container-fluid px-4 py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0">Input Order Manual</h3>
            <p class="text-muted small m-0">Kategori dinamis & Perhitungan otomatis (Min. 1m² untuk MMT).</p>
        </div>
        <a href="{{ route('admin.index') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3 shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Daftar Order
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success d-flex justify-content-between align-items-center shadow-sm border-0 rounded-4 mb-4 p-3">
            <div>
                <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                <strong>{{ session('success') }}</strong> 
                <span class="ms-2">ID: <span class="badge bg-dark px-3 py-2">{{ session('id_copy') }}</span></span>
            </div>
            <button class="btn btn-sm btn-light border-0 shadow-sm fw-bold" onclick="copyToClipboard('{{ session('id_copy') }}')">
                <i class="bi bi-clipboard-plus me-1"></i> Salin ID
            </button>
        </div>
    @endif

    <form action="{{ route('order.store') }}" method="POST" id="mainOrderForm">
        @csrf
        <div class="row g-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <h6 class="fw-bold mb-3 text-primary text-uppercase" style="letter-spacing: 1px;">Identitas Pelanggan</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">NAMA LENGKAP</label>
                            <input type="text" name="name" class="form-control border-0 bg-light py-2" placeholder="Input Nama..." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">NO. WHATSAPP</label>
                            <input type="text" name="whatsapp" class="form-control border-0 bg-light py-2" placeholder="08..." required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">TIPE PELANGGAN</label>
                            <select name="customer_type" id="customer_type" class="form-select border-0 bg-light py-2 fw-bold" onchange="calculateAll()">
                                <option value="Biasa">Umum / Biasa</option>
                                {{-- PROTEKSI ROLE: Hanya Admin/Owner yang bisa pilih Reseller --}}
                                @if(in_array(Auth::user()->role, ['admin', 'owner']))
                                    <option value="Reseller" class="text-primary">Reseller / Member</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-muted small fw-bold">TARGET SELESAI</label>
                            <div class="input-group">
                                <input type="date" name="target_date" class="form-control border-0 bg-light py-2" value="{{ date('Y-m-d') }}">
                                <input type="time" name="target_time" class="form-control border-0 bg-light py-2" value="17:00">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                    <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="fw-bold m-0 text-dark">Rincian Pekerjaan</h6>
                        <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm" onclick="addRow()">
                            <i class="bi bi-plus-lg me-1"></i> Tambah Item
                        </button>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="orderTable">
                                <thead class="bg-light">
                                    <tr style="font-size: 11px;" class="text-uppercase text-muted">
                                        <th class="ps-4 py-3">Produk & Bahan</th>
                                        <th>Ukuran (cm)</th>
                                        <th>Finishing</th>
                                        <th>Keterangan</th>
                                        <th width="70" class="text-center">Qty</th>
                                        <th class="text-end pe-4" width="160">Subtotal</th>
                                        <th width="50"></th>
                                    </tr>
                                </thead>
                                <tbody id="itemBody">
                                    <tr class="item-row">
                                        <td class="ps-4">
                                            <select name="items[0][category_id]" class="form-select form-select-sm border-0 bg-light category-select" onchange="handleCategoryChange(this)" required>
                                                <option value="" disabled selected>-- Pilih Produk --</option>
                                                @foreach($categories as $cat)
                                                    {{-- HELMI: Perhatikan data-reseller di bawah ini --}}
                                                    <option value="{{ $cat->id }}" 
                                                            data-price="{{ $cat->price }}" 
                                                            data-reseller="{{ $cat->price_reseller ?? $cat->price }}" 
                                                            data-unit="{{ $cat->unit }}" 
                                                            data-name="{{ $cat->name }}">
                                                        {{ $cat->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <input type="hidden" name="items[0][material]" class="material-name">
                                            <div class="mt-1 d-flex gap-1">
                                                <select name="items[0][service_type]" class="form-select form-select-xs border-0 bg-light service-select" style="font-size: 10px;" onchange="calculateAll()">
                                                    <option value="Reguler">Reguler</option>
                                                    <option value="Kilat">Kilat (+5rb)</option>
                                                </select>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="input-group input-group-sm dimension-area" style="max-width: 130px;">
                                                <input type="number" name="items[0][width]" class="form-control border-0 bg-light text-center width-input" placeholder="P" oninput="calculateAll()">
                                                <span class="input-group-text border-0 bg-transparent px-1">x</span>
                                                <input type="number" name="items[0][height]" class="form-control border-0 bg-light text-center height-input" placeholder="L" oninput="calculateAll()">
                                            </div>
                                            <small class="text-muted unit-label" style="font-size: 9px;">per m²</small>
                                        </td>
                                        <td>
                                            <select name="items[0][finishing]" class="form-select form-select-sm border-0 bg-light finishing-select">
                                                <option value="Tanpa Finishing">Tanpa Finishing</option>
                                                <option value="Lipat Mata Ayam">Mata Ayam</option>
                                                <option value="Sela / Kolong">Sela / Kolong</option>
                                                <option value="Potong Pas Gambar">Potong Pas</option>
                                                <option value="Lebihan Bahan">Lebihan Bahan</option>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="items[0][description]" class="form-control form-control-sm border-0 bg-light" placeholder="Judul desain...">
                                        </td>
                                        <td>
                                            <input type="number" name="items[0][quantity]" class="form-control form-control-sm border-0 bg-light text-center qty-input" value="1" min="1" oninput="calculateAll()">
                                        </td>
                                        <td class="text-end pe-4">
                                            <input type="number" name="items[0][subtotal_raw]" class="form-control form-control-sm border-0 bg-light text-end fw-bold text-primary subtotal-item" readonly>
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4 p-4 mb-5">
                    <div class="row g-4 align-items-center">
                        <div class="col-md-3">
                            <label class="text-muted small fw-bold mb-2">BIAYA DESAIN</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text border-0 bg-white text-muted">Rp</span>
                                <input type="number" name="design_fee" id="design_fee" class="form-control border-0 py-2" value="0" oninput="calculateAll()">
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="text-primary small fw-bold mb-2">SUDAH DIBAYAR (DP)</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden border">
                                <span class="input-group-text border-0 bg-success text-white">Rp</span>
                                <input type="number" name="dp_amount" id="dp_amount" class="form-control border-0 py-2 fw-bold" value="0" oninput="calculateAll()">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="p-3 bg-light rounded-4 border-start border-primary border-4 shadow-sm">
                                <div class="row align-items-center">
                                    <div class="col-6">
                                        <small class="fw-bold text-muted d-block">TOTAL AKHIR:</small>
                                        <span class="fw-bold fs-5 text-dark" id="display_total">Rp 0</span>
                                    </div>
                                    <div class="col-6 text-end">
                                        <small class="fw-bold text-danger d-block">SISA TAGIHAN:</small>
                                        <h3 class="fw-800 text-danger mb-0" id="display_sisa">Rp 0</h3>
                                    </div>
                                </div>
                                <input type="hidden" name="total_price" id="grand_total_raw">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-4 pt-3 border-top">
                        <button type="submit" class="btn btn-dark btn-lg w-100 py-3 fw-bold rounded-4 shadow">
                            <i class="bi bi-save2 me-2"></i> SIMPAN ORDER & KIRIM WA
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@section('scripts')
<script>
let rowIndex = 1;

function handleCategoryChange(select) {
    const row = select.closest('.item-row');
    const option = select.options[select.selectedIndex];
    if (!option.value) return;

    const unit = option.getAttribute('data-unit').toLowerCase();
    const name = option.getAttribute('data-name');

    // Simpan nama material ke hidden input agar masuk ke DB
    row.querySelector('.material-name').value = name;

    // Tampilkan/Sembunyikan input dimensi jika satuannya meter/m2
    const isMeter = (unit === 'meter' || unit === 'm' || unit === 'm2');
    row.querySelector('.dimension-area').style.visibility = isMeter ? 'visible' : 'hidden';
    row.querySelector('.unit-label').innerText = isMeter ? 'per m²' : 'per lembar';
    
    calculateAll();
}

function addRow() {
    let tbody = document.getElementById('itemBody');
    let row = `
        <tr class="item-row border-top">
            <td class="ps-4">
                <select name="items[${rowIndex}][category_id]" class="form-select form-select-sm border-0 bg-light category-select" onchange="handleCategoryChange(this)" required>
                    <option value="" disabled selected>-- Pilih --</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                                data-price="{{ $cat->price }}" 
                                data-reseller="{{ $cat->price_reseller ?? $cat->price }}" 
                                data-unit="{{ $cat->unit }}" 
                                data-name="{{ $cat->name }}">
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
                <input type="hidden" name="items[${rowIndex}][material]" class="material-name">
                <div class="mt-1 d-flex gap-1">
                    <select name="items[${rowIndex}][service_type]" class="form-select form-select-xs border-0 bg-light service-select" style="font-size: 10px;" onchange="calculateAll()">
                        <option value="Reguler">Reguler</option>
                        <option value="Kilat">Kilat (+5rb)</option>
                    </select>
                </div>
            </td>
            <td>
                <div class="input-group input-group-sm dimension-area" style="max-width: 130px;">
                    <input type="number" name="items[${rowIndex}][width]" class="form-control border-0 bg-light text-center width-input" placeholder="P" oninput="calculateAll()">
                    <span class="input-group-text border-0 bg-transparent px-1">x</span>
                    <input type="number" name="items[${rowIndex}][height]" class="form-control border-0 bg-light text-center height-input" placeholder="L" oninput="calculateAll()">
                </div>
                <small class="text-muted unit-label" style="font-size: 9px;">per m²</small>
            </td>
            <td>
                <select name="items[${rowIndex}][finishing]" class="form-select form-select-sm border-0 bg-light finishing-select">
                    <option value="Tanpa Finishing">Tanpa Finishing</option>
                    <option value="Lipat Mata Ayam">Mata Ayam</option>
                    <option value="Sela / Kolong">Sela / Kolong</option>
                    <option value="Potong Pas Gambar">Potong Pas</option>
                    <option value="Lebihan Bahan">Lebihan Bahan</option>
                </select>
            </td>
            <td><input type="text" name="items[${rowIndex}][description]" class="form-control form-control-sm border-0 bg-light" placeholder="..."></td>
            <td><input type="number" name="items[${rowIndex}][quantity]" class="form-control form-control-sm border-0 bg-light text-center qty-input" value="1" min="1" oninput="calculateAll()"></td>
            <td class="text-end pe-4"><input type="number" name="items[${rowIndex}][subtotal_raw]" class="form-control form-control-sm border-0 bg-light text-end fw-bold text-primary subtotal-item" readonly></td>
            <td class="text-center"><button type="button" class="btn btn-link text-danger p-0" onclick="this.closest('tr').remove(); calculateAll();"><i class="bi bi-trash3-fill"></i></button></td>
        </tr>`;
    tbody.insertAdjacentHTML('beforeend', row);
    rowIndex++;
}

function calculateAll() {
    let totalItems = 0;
    let designFee = parseFloat(document.getElementById('design_fee').value) || 0;
    let amountPaid = parseFloat(document.getElementById('dp_amount').value) || 0;
    
    // LOGIKA HARGA BERDASARKAN TIPE PELANGGAN
    const customerType = document.getElementById('customer_type').value;

    document.querySelectorAll('.item-row').forEach(row => {
        const select = row.querySelector('.category-select');
        if (!select.value) return;

        const option = select.options[select.selectedIndex];
        const unit = option.getAttribute('data-unit').toLowerCase();
        const service = row.querySelector('.service-select').value;
        const qty = parseInt(row.querySelector('.qty-input').value) || 0;

        // Pilih harga berdasarkan Tipe Pelanggan
        let priceBase = (customerType === 'Reseller') 
                        ? parseFloat(option.getAttribute('data-reseller')) 
                        : parseFloat(option.getAttribute('data-price'));
        
        let pricePerUnit = priceBase || 0;

        // Tambahan biaya kilat
        if (service === 'Kilat') pricePerUnit += 5000;

        let subtotal = 0;
        if (unit === 'meter' || unit === 'm' || unit === 'm2') {
            const p = parseFloat(row.querySelector('.width-input').value) || 0;
            const l = parseFloat(row.querySelector('.height-input').value) || 0;
            let area = (p * l) / 10000;
            if (area > 0 && area < 1) area = 1; // Minimal 1m2
            subtotal = Math.round(area * pricePerUnit * qty);
        } else {
            subtotal = Math.round(pricePerUnit * qty);
        }

        row.querySelector('.subtotal-item').value = subtotal;
        totalItems += subtotal;
    });

    let grandTotal = totalItems + designFee;
    let sisa = grandTotal - amountPaid;

    document.getElementById('display_total').innerText = "Rp " + grandTotal.toLocaleString('id-ID');
    document.getElementById('display_sisa').innerText = "Rp " + sisa.toLocaleString('id-ID');
    document.getElementById('grand_total_raw').value = grandTotal;
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => alert("ID Pesanan " + text + " berhasil disalin!"));
}
</script>

<style>
    .form-control:focus, .form-select:focus {
        box-shadow: none;
        background-color: #f0f4f8 !important;
        border: 1px solid #0d6efd !important;
    }
    .fw-800 { font-weight: 800; }
    .form-select-xs { padding: 0.1rem 0.5rem; height: 22px; width: auto; }
</style>
@endsection