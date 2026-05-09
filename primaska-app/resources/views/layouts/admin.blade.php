<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Primaska</title>
    <link rel="icon" type="image/png" href="{{ asset('img/primaska.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');
        
        :root {
            --sidebar-bg: #0f172a; /* Midnight Blue Dark */
            --primary-blue: #3b82f6;
            --active-item-bg: rgba(59, 130, 246, 0.12);
            --text-muted: #94a3b8;
        }

        body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; overflow-x: hidden; }

        #wrapper { display: flex; width: 100%; }

        /* --- SIDEBAR MODERN CLEAN --- */
        #sidebar-wrapper {
            position: fixed;
            height: calc(100vh - 40px);
            width: 280px;
            margin: 20px;
            background: var(--sidebar-bg);
            color: #fff;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            z-index: 1050;
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            display: flex;
            flex-direction: column;
            left: 0;
            border: none !important; 
        }

        .sidebar-heading { 
            padding: 2.5rem 1.5rem; 
            text-align: left; 
            border-bottom: 1px solid rgba(255,255,255,0.03);
            margin-bottom: 1rem;
        }
        
        .brand-name {
            font-weight: 800;
            font-size: 1.3rem;
            letter-spacing: 1px;
            color: #ffffff;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        /* --- HILANGKAN SCROLLBAR & BORDER PUTIH --- */
        .list-group { 
            flex-grow: 1; 
            overflow-y: auto; 
            padding: 0 12px;
            scrollbar-width: none; 
            -ms-overflow-style: none; 
            border: none !important;
        }
        .list-group::-webkit-scrollbar { display: none; }
        
        .list-group-item { 
            background: transparent !important; 
            color: var(--text-muted); 
            border: none !important; 
            padding: 14px 20px; 
            margin: 4px 0; 
            border-radius: 12px; 
            transition: all 0.3s ease; 
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            position: relative;
        }

        .list-group-item i { font-size: 1.2rem; transition: 0.3s; }

        .list-group-item:hover { 
            background: rgba(255,255,255,0.04) !important; 
            color: #fff; 
            transform: translateX(4px);
        }
        
        .list-group-item.active { 
            background: var(--active-item-bg) !important; 
            color: var(--primary-blue) !important; 
            font-weight: 700;
        }

        .list-group-item.active::after {
            content: "";
            position: absolute;
            left: 0;
            height: 20px;
            width: 4px;
            background: var(--primary-blue);
            border-radius: 0 10px 10px 0;
            box-shadow: 0 0 12px var(--primary-blue);
        }

        .menu-label {
            padding: 20px 22px 8px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #475569;
            letter-spacing: 1.2px;
        }

        #page-content-wrapper { 
            width: 100%; 
            padding: 20px;
            padding-left: 320px; 
            transition: all 0.4s;
        }

        .top-navbar { 
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            padding: 12px 25px; 
            border-radius: 20px; 
            margin-bottom: 25px;
            border: 1px solid rgba(255,255,255,0.5);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }

        .logout-section {
            padding: 20px 15px;
            margin-top: auto;
        }

        .btn-logout {
            background: rgba(239, 68, 68, 0.08);
            color: #f87171;
            border: none;
            transition: 0.3s;
            font-weight: 700;
            border-radius: 12px;
            padding: 12px;
        }

        .btn-logout:hover {
            background: #ef4444;
            color: #fff;
            transform: translateY(-2px);
        }

        @media (max-width: 992px) {
            #sidebar-wrapper { left: -320px; margin: 0; height: 100vh; border-radius: 0; }
            #page-content-wrapper { padding-left: 20px; }
            #wrapper.toggled #sidebar-wrapper { left: 0; }
            #wrapper.toggled::after {
                content: "";
                position: fixed;
                top: 0; left: 0; right: 0; bottom: 0;
                background: rgba(0,0,0,0.4);
                backdrop-filter: blur(4px);
                z-index: 1040;
            }
        }

        #global-toast-container { position: fixed; bottom: 25px; right: 25px; z-index: 9999; }
        .log-toast {
            background: white; 
            padding: 16px; margin-bottom: 12px; border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            display: flex; align-items: center; min-width: 320px;
            border: 1px solid rgba(0,0,0,0.03);
            animation: slideIn 0.5s ease-out;
        }
        @keyframes slideIn { from { transform: translateX(100%); opacity: 0; } to { transform: translateX(0); opacity: 1; } }
    </style>
</head>
<body>

<div id="global-toast-container"></div>

<div id="wrapper">
    <div id="sidebar-wrapper">
        <div class="sidebar-heading d-flex align-items-center">
            <img src="{{ asset('img/primaska.png') }}" width="45" class="me-3">
            <div class="brand-name">PRIMASKA</div>
        </div>
        
        <div class="list-group list-group-flush">
            
            {{-- BLOK KHUSUS ADMIN (Navigasi Teknis) --}}
            @if(Auth::user()->role == 'admin')
                <div class="menu-label">Navigasi Admin</div>
                <a href="{{ route('admin.index') }}" class="list-group-item list-group-item-action {{ Route::is('admin.index') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill me-3"></i>Dashboard
                </a>
                <a href="{{ route('order.create') }}" class="list-group-item list-group-item-action {{ Route::is('order.create') ? 'active' : '' }}">
                    <i class="bi bi-plus-circle-fill me-3"></i>Input Manual
                </a>
                <a href="{{ route('admin.produksi') }}" class="list-group-item list-group-item-action {{ Route::is('admin.produksi') ? 'active' : '' }}">
                    <i class="bi bi-clock-history me-3"></i>Antrean Produksi
                </a>
                <a href="{{ route('admin.wa_koneksi') }}" class="list-group-item list-group-item-action {{ Route::is('admin.wa_koneksi') ? 'active' : '' }}">
                    <i class="bi bi-qr-code-scan me-3"></i>Koneksi WA
                </a>
            @endif

            {{-- BLOK KHUSUS OWNER (Navigasi Finansial) --}}
            @if(Auth::user()->role == 'owner')
                <div class="menu-label">Navigasi Owner</div>
                {{-- Dashboard utama Owner diarahkan ke route index, tapi secara logika Controller ini adalah Laporan Keuangan --}}
                <a href="{{ route('admin.index') }}" class="list-group-item list-group-item-action {{ Route::is('admin.index') || Route::is('laporan.index') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph-fill me-3"></i>Dashboard
                </a>
                
                <div class="menu-label">Owner Access</div>
                <a href="{{ route('settings.index') }}" class="list-group-item list-group-item-action {{ Route::is('settings.index') ? 'active' : '' }}">
                    <i class="bi bi-gear-fill me-3"></i>Peraturan Harga
                </a>
                <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action {{ Route::is('users.index') ? 'active' : '' }}">
                    <i class="bi bi-people-fill me-3"></i>Manajemen User
                </a>
            @endif
            
            <div class="menu-label">Sistem</div>
            <a href="/" class="list-group-item list-group-item-action text-info">
                <i class="bi bi-box-arrow-up-right me-3"></i>Website Publik
            </a>
        </div>

        <div class="logout-section">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-logout w-100 d-flex align-items-center justify-content-center">
                    <i class="bi bi-box-arrow-left me-2"></i> LOGOUT
                </button>
            </form>
        </div>
    </div>

    <div id="page-content-wrapper">
        <nav class="navbar top-navbar shadow-sm">
            <button class="btn shadow-none rounded-circle" id="menu-toggle" style="width: 45px; height: 45px; background: white;">
                <i class="bi bi-list fs-5"></i>
            </button>
            <div class="ms-auto d-flex align-items-center">
                
                {{-- Tombol Banner/Kendali Web HANYA UNTUK ADMIN --}}
                @if(Auth::user()->role == 'admin')
                <a href="{{ route('banners.index') }}" class="btn btn-white shadow-sm rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: white;" title="Pusat Kendali Web">
                    <i class="bi bi-pencil-square fs-5 text-primary"></i>
                </a>
                @endif

                <div class="text-end me-3 d-none d-sm-block">
                    <div class="fw-bold" style="font-size: 13px; color: #1e293b;">{{ Auth::user()->name }}</div>
                    <small class="text-muted text-uppercase" style="font-size: 10px; font-weight: 800; letter-spacing: 0.5px;">{{ Auth::user()->role }}</small>
                </div>
                
                <div class="shadow-sm rounded-circle d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; background: #1e293b; color: white;">
                    <i class="bi bi-person-fill fs-5"></i>
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            @yield('content') 
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById("menu-toggle").addEventListener("click", function(e) {
        e.preventDefault();
        document.getElementById("wrapper").classList.toggle("toggled");
    });

    document.addEventListener("click", function(e) {
        const wrapper = document.getElementById("wrapper");
        const sidebar = document.getElementById("sidebar-wrapper");
        const btnToggle = document.getElementById("menu-toggle");
        if (window.innerWidth <= 992 && wrapper.classList.contains("toggled") && !sidebar.contains(e.target) && !btnToggle.contains(e.target)) {
            wrapper.classList.remove("toggled");
        }
    });

    let lastLogCountGlobal = 0;
    function checkGlobalWAStatus() {
        fetch('http://localhost:3000/status-wa')
        .then(res => res.json())
        .then(data => {
            const connBox = document.getElementById('connected-box');
            const qrCont = document.getElementById('qr-container');
            const qrImg = document.getElementById('qr-image');
            const logContent = document.getElementById('log-content');

            if (connBox && qrCont) {
                if(data.connected) { connBox.classList.remove('d-none'); qrCont.classList.add('d-none'); } 
                else if(data.qr) { connBox.classList.add('d-none'); qrCont.classList.remove('d-none'); qrImg.src = data.qr; }
            }

            if (logContent && data.logs) {
                logContent.innerHTML = data.logs.map(log => `<div>> ${log}</div>`).join('');
                logContent.scrollTop = logContent.scrollHeight;
            }

            if (data.logs && Array.isArray(data.logs) && data.logs.length > lastLogCountGlobal && lastLogCountGlobal !== 0) {
                showGlobalToast(data.logs[data.logs.length - 1]);
            }
            lastLogCountGlobal = data.logs ? data.logs.length : 0;
        }).catch(() => {});
    }

    function showGlobalToast(message) {
        const container = document.getElementById('global-toast-container');
        const toast = document.createElement('div');
        toast.className = 'log-toast';
        toast.innerHTML = `
            <div style="background: #25d366; color: white; width: 35px; height: 35px; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-right: 15px; flex-shrink: 0;">
                <i class="bi bi-whatsapp"></i>
            </div>
            <div>
                <div style="font-size: 10px; font-weight: 800; color: #128c7e; text-transform: uppercase;">WA Status</div>
                <div style="font-size: 13px; font-weight: 600; color: #1e293b;">${message}</div>
            </div>
        `;
        container.appendChild(toast);
        setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateY(20px)';
            toast.style.transition = 'all 0.5s ease-out';
            setTimeout(() => toast.remove(), 500);
        }, 4000);
    }
    setInterval(checkGlobalWAStatus, 3000);
</script>

@yield('scripts') 
</body>
</html>