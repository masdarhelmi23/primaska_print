<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Primaska Digital</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;700;800&display=swap');
        body { background: #f0f2f5; font-family: 'Inter', sans-serif; height: 100vh; display: flex; align-items: center; }
        .login-card { border: none; border-radius: 24px; box-shadow: 0 20px 50px rgba(0,0,0,0.1); overflow: hidden; }
        .login-info { background: #1a1d21; color: white; padding: 50px; display: flex; flex-direction: column; justify-content: center; }
        .form-control { border-radius: 12px; padding: 12px 20px; border: 1px solid #eee; background: #f8f9fa; }
        .btn-login { border-radius: 12px; padding: 12px; font-weight: 700; letter-spacing: 1px; transition: 0.3s; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card login-card">
                <div class="row g-0">
                    <div class="col-md-6 login-info d-none d-md-flex text-center">
                        <img src="{{ asset('img/primaska.png') }}" width="100" class="mx-auto mb-4">
                        <h2 class="fw-800">PRIMASKA DIGITAL</h2>
                        <p class="opacity-50">Workshop Management System v1.0</p>
                    </div>
                    <div class="col-md-6 p-5 bg-white">
                        <h4 class="fw-bold mb-1">Selamat Datang!</h4>
                        <p class="text-muted small mb-4">Silakan login untuk akses Admin Panel.</p>

                        @if(session('error'))
                            <div class="alert alert-danger border-0 small rounded-3">{{ session('error') }}</div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="small fw-bold text-muted mb-2">USERNAME</label>
                                <input type="text" name="username" class="form-control" placeholder="Masukkan Username..." required>
                            </div>
                            <div class="mb-4">
                                <label class="small fw-bold text-muted mb-2">PASSWORD</label>
                                <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                            </div>
                            <button type="submit" class="btn btn-dark w-100 btn-login shadow">MASUK SEKARANG</button>
                        </form>
                        
                        <div class="mt-5 text-center">
                            <small class="text-muted">Lupa password? Hubungi Owner Primaska.</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>