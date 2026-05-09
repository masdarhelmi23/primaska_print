<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pesan Online - Primaska Digital Printing</title>
    
    <link rel="icon" type="image/png" href="{{ asset('img/primaska.png') }}">
    <script type="text/javascript" src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="SB-Mid-client-E2q0BP91TBBrcHBT"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; color: #333; }
        .card { border: none; border-radius: 15px; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        .item-row { background: #fff; border: 1px solid #eee; border-radius: 12px; padding: 15px; margin-bottom: 15px; position: relative; }
        .summary-box { background: #0d6efd; color: white; border-radius: 15px; padding: 20px; position: sticky; top: 20px; }
        .form-label { font-weight: 700; font-size: 0.8rem; color: #666; text-transform: uppercase; }
        .btn-check-custom + .btn { font-size: 11px; border: 1px solid rgba(255,255,255,0.3); color: white; background: transparent; transition: 0.3s; }
        .btn-check-custom:checked + .btn { background-color: white !important; color: #0d6efd !important; font-weight: 800; border-color: white; }
        .fw-800 { font-weight: 800; }
        .wa-info-text { font-size: 10px; color: #dc3545; font-weight: 700; margin-top: 3px; display: block; }
    </style>
</head>
<body>

@if(session('success'))
<div class="modal fade show" id="orderSuccessModal" tabindex="-1" style="display: block; background: rgba(0,0,0,0.6); backdrop-filter: blur(4px); z-index: 2000;">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 25px;">
            <div class="modal-body text-center p-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4.5rem;"></i>
                <h3 class="fw-800 mb-2">PESANAN DITERIMA!</h3>
                <p class="text-muted small mb-3">ID Pesanan Anda:</p>
                <div class="bg-light p-3 rounded-pill fw-bold text-primary mb-4 border fs-5">{{ session('order_id') }}</div>

                <div class="text-start bg-light p-4 rounded-4 mb-4" style="font-size: 14px;">
                    <div class="mb-2 text-muted uppercase small fw-bold">Rincian Pembayaran:</div>
                    <div class="mb-2"><strong>Nama Pemesan:</strong> {{ session('name') }}</div>
                    <div class="mb-2"><strong>Produk Dipesan:</strong><br>
                        @if(session('items'))
                            @foreach(session('items') as $item)
                                <span class="badge bg-primary me-1 mb-1">{{ $item['qty'] }}x {{ $item['desc'] }}</span>
                            @endforeach
                        @endif
                    </div>
                    <div class="d-flex justify-content-between mt-3 pt-2 border-top fw-bold text-dark fs-5">
                        <span>Total Harga</span>
                        <span class="text-primary">Rp {{ number_format(session('bill'), 0, ',', '.') }}</span>
                    </div>
                </div>

                @if(session('pay_type') != 'cod' && session('snap_token'))
                    <button class="btn btn-primary btn-lg w-100 fw-bold rounded-pill mb-2 shadow" onclick="window.snap.pay('{{ session('snap_token') }}')">
                        <i class="bi bi-credit-card me-2"></i> BAYAR SEKARANG
                    </button>
                @else
                    <div class="alert alert-warning py-2 rounded-pill small">Silakan bayar saat pengambilan (COD).</div>
                @endif
                <a href="/" class="btn btn-link text-decoration-none fw-bold mt-2">KEMBALI KE BERANDA</a>
            </div>
        </div>
    </div>
</div>
@endif

<nav class="navbar navbar-light bg-white border-bottom py-2 mb-4">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="fw-800 text-primary small">PRIMASKA DIGITAL PRINTING</span>
        <a href="/" class="btn btn-outline-secondary rounded-pill btn-sm">← Beranda</a>
    </div>
</nav>

<div class="container mb-5">
    <form action="{{ route('order.store_online') }}" method="POST" id="mainOrderForm" enctype="multipart/form-data">
        @csrf
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card p-4 mb-3 border-start border-primary border-4">
                    <h5 class="fw-bold mb-3">Data Pemesan</h5>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama Lengkap</label><input type="text" name="name" class="form-control" placeholder="Nama Anda" required></div>
                        <div class="col-md-6"><label class="form-label">WhatsApp</label><input type="text" name="whatsapp" class="form-control" placeholder="08..." required></div>
                    </div>
                </div>

                <div class="card p-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="fw-bold mb-0">Detail Cetak</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary fw-bold px-3 rounded-pill" onclick="addItem()">+ Tambah Produk</button>
                    </div>

                    <div id="items-container">
                        <div class="item-row shadow-sm" id="row-template">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Produk & Bahan</label>
                                    <select name="bahan[]" class="val-bahan form-select form-select-sm" onchange="toggleInputs(this); calculate();">
                                        <option value="" disabled selected>-- Pilih Produk --</option>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->price }}" data-unit="{{ $cat->unit }}" data-name="{{ $cat->name }}">
                                                {{ $cat->name }} (Rp {{ number_format($cat->price, 0, ',', '.') }}/{{ $cat->unit }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" name="unit[]" class="val-unit" value="">
                                </div>
                                <div class="col-md-3 dimension-fields" style="display: none;">
                                    <label class="form-label">Ukuran P x L (cm)</label>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="p[]" class="val-p form-control" placeholder="P" oninput="calculate()">
                                        <span class="input-group-text">x</span>
                                        <input type="number" name="l[]" class="val-l form-control" placeholder="L" oninput="calculate()">
                                    </div>
                                </div>
                                <div class="col-md-3 finish-fields" style="display: none;">
                                    <label class="form-label">Finishing</label>
                                    <select name="finishing[]" class="form-select form-select-sm">
                                        <option value="Lipat Mata Ayam">Lipat Lobang Mata Ayam</option>
                                        <option value="Lipat Tanpa Lobang">Lipat Tanpa Lobang</option>
                                        <option value="Kolong Atas Bawah">Kolong Atas Bawah</option>
                                        <option value="Kolong Kanan Kiri">Kolong Kanan Kiri</option>
                                        <option value="Potong Pas Gambar">Potong Pas Gambar</option>
                                        <option value="Lebihan Bahan">Lebihan Bahan</option>
                                        <option value="Tanpa Finishing">Tanpa Finishing</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label label-qty">Jumlah</label>
                                    <input type="number" name="qty[]" class="val-qty form-control form-control-sm" value="1" min="1" oninput="calculate()">
                                </div>
                                <div class="col-md-12 mt-2 text-end d-flex align-items-end justify-content-between">
                                    <div class="text-start w-75">
                                        <label class="form-label">File Desain (Opsional)</label>
                                        <input type="file" name="files[]" class="form-control form-control-sm" accept=".pdf,.jpg,.jpeg,.png">
                                        <small class="wa-info-text">Kalau file lebih dari 10 MB, kirim lewat WhatsApp saja.</small>
                                    </div>
                                    <div class="item-price-info fw-bold text-primary mb-1">Rp 0</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="summary-box shadow-lg">
                    <h6 class="fw-bold mb-3 text-uppercase opacity-75">Ringkasan Biaya</h6>
                    <div class="d-flex justify-content-between mb-2"><span>Total Harga:</span><span id="txt-total" class="fw-bold fs-5">Rp 0</span></div>
                    <hr class="border-light opacity-25">
                    <label class="form-label text-white mb-2">Pilih Pembayaran:</label>
                    <div id="payment-options-area" class="row g-2 mb-4"></div>
                    <div class="d-flex justify-content-between align-items-center mb-4"><span>Tagihan:</span><h3 id="txt-bill" class="fw-800 mb-0">Rp 0</h3></div>
                    <input type="hidden" name="final_total_price" id="hidden-total">
                    <input type="hidden" name="final_bill_price" id="hidden-bill">
                    <button type="submit" id="btn-main-action" class="btn btn-light btn-lg w-100 fw-bold text-primary mb-3 shadow rounded-pill" disabled>PILIH PRODUK DULU</button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function toggleInputs(select) {
        const row = select.closest('.item-row');
        const option = select.options[select.selectedIndex];
        const unit = option.getAttribute('data-unit').toLowerCase();
        row.querySelector('.val-unit').value = unit;
        const isDimention = (unit === 'meter' || unit === 'cm' || unit === 'm' || unit === 'm2');
        row.querySelector('.dimension-fields').style.display = isDimention ? 'block' : 'none';
        row.querySelector('.finish-fields').style.display = isDimention ? 'block' : 'none';
        row.querySelector('.label-qty').innerText = isDimention ? "Jumlah Cetak" : "Jml Lembar";
    }

    function addItem() {
        const container = document.getElementById('items-container');
        const template = document.getElementById('row-template');
        const clone = template.cloneNode(true);
        clone.removeAttribute('id');
        clone.querySelectorAll('input').forEach(input => { 
            if(input.type != 'hidden') input.value = ''; 
            if(input.className.includes('val-qty')) input.value = 1; 
        });
        clone.querySelector('.dimension-fields').style.display = 'none';
        clone.querySelector('.finish-fields').style.display = 'none';
        clone.querySelector('.item-price-info').innerText = 'Rp 0';
        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.className = 'btn-close position-absolute top-0 end-0 m-2';
        closeBtn.style.fontSize = '10px';
        closeBtn.onclick = function() { clone.remove(); calculate(); };
        clone.appendChild(closeBtn);
        container.appendChild(clone);
        calculate();
    }

    function calculate() {
        let totalAll = 0;
        document.querySelectorAll('.item-row').forEach(row => {
            const select = row.querySelector('.val-bahan');
            if(!select.value) return;
            const unit = row.querySelector('.val-unit').value;
            const harga = parseFloat(select.value);
            const qty = parseInt(row.querySelector('.val-qty').value) || 0;
            let subtotal = 0;
            if (unit === 'meter' || unit === 'm' || unit === 'm2') {
                const p = parseFloat(row.querySelector('.val-p').value) || 0;
                const l = parseFloat(row.querySelector('.val-l').value) || 0;
                let luas = (p * l) / 10000;
                if (luas > 0 && luas < 1) luas = 1;
                subtotal = luas * harga * qty;
            } else {
                subtotal = harga * qty;
            }
            subtotal = Math.ceil(subtotal);
            row.querySelector('.item-price-info').innerText = 'Rp ' + subtotal.toLocaleString('id-ID');
            totalAll += subtotal;
        });
        document.getElementById('txt-total').innerText = 'Rp ' + totalAll.toLocaleString('id-ID');
        document.getElementById('hidden-total').value = totalAll;
        const optArea = document.getElementById('payment-options-area'), btn = document.getElementById('btn-main-action');
        if (totalAll === 0) { btn.disabled = true; return; }
        btn.disabled = false;
        const current = document.querySelector('input[name="pay_type"]:checked')?.value || 'full';
        if (totalAll < 150000) {
            optArea.innerHTML = `
                <div class="col-4"><input type="radio" class="btn-check btn-check-custom" name="pay_type" id="c1" value="cod" ${current==='cod'?'checked':''} onchange="calculate()"><label class="btn btn-sm w-100 py-2" for="c1">COD</label></div>
                <div class="col-4"><input type="radio" class="btn-check btn-check-custom" name="pay_type" id="c2" value="dp" ${current==='dp'?'checked':''} onchange="calculate()"><label class="btn btn-sm w-100 py-2" for="c2">DP 50%</label></div>
                <div class="col-4"><input type="radio" class="btn-check btn-check-custom" name="pay_type" id="c3" value="full" ${current==='full'?'checked':''} onchange="calculate()"><label class="btn btn-sm w-100 py-2" for="c3">LUNAS</label></div>`;
        } else {
            optArea.innerHTML = `
                <div class="col-6"><input type="radio" class="btn-check btn-check-custom" name="pay_type" id="c2" value="dp" ${current==='dp'?'checked':''} onchange="calculate()"><label class="btn btn-sm w-100 py-2" for="c2">DP 50%</label></div>
                <div class="col-6"><input type="radio" class="btn-check btn-check-custom" name="pay_type" id="c3" value="full" ${current==='full'?'checked':''} onchange="calculate()"><label class="btn btn-sm w-100 py-2" for="c3">LUNAS</label></div>`;
        }
        let bill = totalAll;
        const selected = document.querySelector('input[name="pay_type"]:checked')?.value;
        if (selected === 'dp') bill = totalAll * 0.5;
        if (selected === 'cod') bill = 0;
        document.getElementById('txt-bill').innerText = 'Rp ' + Math.ceil(bill).toLocaleString('id-ID');
        document.getElementById('hidden-bill').value = Math.ceil(bill);
        btn.innerText = (selected === 'cod') ? 'KONFIRMASI PESANAN' : 'LANJUT KE PEMBAYARAN';
    }
    window.onload = calculate;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>