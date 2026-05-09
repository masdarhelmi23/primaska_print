@extends('layouts.admin')

@section('content')
<div class="container py-4 text-center">
    <div class="card shadow border-0 p-5 rounded-4 mx-auto" style="max-width: 500px;">
        <h3 class="fw-bold mb-4">Koneksi WhatsApp Gateway</h3>
        
        <div id="wa-status-box">
            <div class="spinner-border text-primary" role="status"></div>
            <p class="mt-2">Mengecek koneksi...</p>
        </div>

        <div id="qr-container" class="mt-3 d-none">
            <p class="small text-muted">Silakan scan QR Code ini dengan WhatsApp HP Mas:</p>
            <img id="qr-image" src="" class="img-fluid border p-2 bg-white shadow-sm">
        </div>

        <div id="connected-box" class="d-none text-success">
            <i class="bi bi-check-circle-fill display-1"></i>
            <h4 class="mt-3 fw-bold">Terhubung!</h4>
            <p class="text-muted">Sistem siap mengirim notifikasi otomatis.</p>
        </div>
    </div>

    <div class="card shadow border-0 mt-4 mx-auto bg-dark text-start" style="max-width: 600px; border-radius: 12px;">
        <div class="card-header bg-dark border-secondary py-2 d-flex justify-content-between align-items-center">
            <span class="text-secondary fw-bold small" style="letter-spacing: 1px;">SERVER LOGS</span>
            <span class="badge bg-success" style="font-size: 0.6rem;">LIVE</span>
        </div>
        <div class="card-body p-3">
            <div id="log-content" style="height: 200px; overflow-y: auto; font-family: 'Courier New', Courier, monospace; font-size: 0.85rem; color: #00ff41; line-height: 1.4; background-color: #000; padding: 10px;">
                <div style="color: #ffffff; opacity: 0.5;">> Menunggu log aktif dari server...</div>
            </div>
        </div>
    </div>
</div>

<script>
    function checkWAStatus() {
        fetch('http://localhost:3000/status-wa') // Memanggil API Node.js
        .then(res => res.json())
        .then(data => {
            document.getElementById('wa-status-box').classList.add('d-none');
            
            // Logika Status Koneksi (Existing)
            if(data.connected) {
                document.getElementById('connected-box').classList.remove('d-none');
                document.getElementById('qr-container').classList.add('d-none');
            } else if(data.qr) {
                document.getElementById('connected-box').classList.add('d-none');
                document.getElementById('qr-container').classList.remove('d-none');
                document.getElementById('qr-image').src = data.qr;
            }

            // TAMBAHAN: Update Log ke dalam Kotak Log
            if (data.logs && Array.isArray(data.logs)) {
                const logContent = document.getElementById('log-content');
                // Map log ke dalam elemen div
                logContent.innerHTML = data.logs.map(log => `<div>> ${log}</div>`).join('');
                // Otomatis scroll ke paling bawah biar log terbaru kelihatan
                logContent.scrollTop = logContent.scrollHeight;
            }
        })
        .catch(err => {
            console.error("Gagal konek ke server Node.js. Pastikan 'node app.js' jalan!");
            document.getElementById('log-content').innerHTML = `<div class="text-danger">> [ERROR] Gagal terhubung ke server Node.js. Pastikan 'node app.js' sudah dijalankan.</div>`;
        });
    }

    // Saya ubah intervalnya jadi 3 detik (3000ms) agar log terasa lebih responsif, 
    // tapi kalau mau tetap 5 detik (5000ms) silakan ganti kembali.
    setInterval(checkWAStatus, 3000); 
    checkWAStatus();
</script>
@endsection