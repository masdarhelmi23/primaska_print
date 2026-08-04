<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Primaska Digital</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family:'Inter',sans-serif;
        }

        body{
            min-height:100vh;
            display:flex;
            align-items:center;
            justify-content:center;
            overflow:hidden;
            background:
                linear-gradient(rgba(0,0,0,.70), rgba(0,0,0,.70)),
                url('https://images.unsplash.com/photo-1520607162513-77705c0f0d4a?q=80&w=1600&auto=format&fit=crop');
            background-size:cover;
            background-position:center;
            position:relative;
        }

        /* Glow Background */
        body::before{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(0,123,255,0.15);
            border-radius:50%;
            filter:blur(120px);
            top:-150px;
            left:-100px;
        }

        body::after{
            content:'';
            position:absolute;
            width:500px;
            height:500px;
            background:rgba(255,255,255,0.08);
            border-radius:50%;
            filter:blur(120px);
            bottom:-150px;
            right:-100px;
        }

        .login-card{
            border:none;
            border-radius:32px;
            overflow:hidden;
            background:rgba(255,255,255,0.08);
            backdrop-filter:blur(20px);
            -webkit-backdrop-filter:blur(20px);
            box-shadow:
                0 20px 80px rgba(0,0,0,0.45),
                inset 0 1px 0 rgba(255,255,255,0.08);
            position:relative;
            z-index:2;
        }

        .login-info{
            background:
                linear-gradient(135deg,#0f172a,#111827,#1e293b);
            color:white;
            padding:60px 50px;
            display:flex;
            flex-direction:column;
            justify-content:center;
            align-items:center;
            text-align:center;
            position:relative;
        }

        .login-info::before{
            content:'';
            position:absolute;
            inset:0;
            background:
                radial-gradient(circle at top right,
                rgba(255,255,255,0.12),
                transparent 40%);
        }

        .login-info img{
            width:120px;
            margin-bottom:30px;
            filter:
                drop-shadow(0 10px 25px rgba(0,0,0,.4));
            transition:.4s;
        }

        .login-info img:hover{
            transform:scale(1.05) rotate(3deg);
        }

        .brand-title{
            font-size:34px;
            font-weight:800;
            letter-spacing:2px;
            margin-bottom:12px;
        }

        .brand-subtitle{
            font-size:14px;
            opacity:.75;
            line-height:1.8;
        }

        .login-form{
            background:rgba(255,255,255,0.97);
            padding:60px 50px;
        }

        .welcome-title{
            font-size:32px;
            font-weight:800;
            color:#111827;
            margin-bottom:8px;
        }

        .welcome-subtitle{
            color:#6b7280;
            font-size:14px;
            margin-bottom:35px;
        }

        .form-label{
            font-size:12px;
            font-weight:700;
            letter-spacing:1px;
            color:#6b7280;
            margin-bottom:10px;
        }

        .input-group{
            margin-bottom:25px;
        }

        .input-group-text{
            border:none;
            background:#f3f4f6;
            border-radius:16px 0 0 16px;
            padding:0 18px;
            color:#6b7280;
        }

        .form-control{
            border:none;
            background:#f3f4f6;
            border-radius:0 16px 16px 0;
            padding:15px 18px;
            font-size:14px;
            transition:.3s;
            box-shadow:none !important;
        }

        .form-control:focus{
            background:white;
            border:none;
            box-shadow:
                0 0 0 4px rgba(0,123,255,.12) !important;
        }

        .btn-login{
            border:none;
            border-radius:16px;
            padding:15px;
            font-size:14px;
            font-weight:700;
            letter-spacing:1px;
            background:linear-gradient(135deg,#111827,#1f2937);
            color:white;
            transition:.35s;
            box-shadow:0 12px 25px rgba(0,0,0,.18);
        }

        .btn-login:hover{
            transform:translateY(-3px);
            background:linear-gradient(135deg,#000,#111827);
            box-shadow:0 18px 35px rgba(0,0,0,.28);
        }

        .alert{
            border-radius:14px;
            padding:14px;
        }

        .footer-text{
            color:#9ca3af;
            font-size:13px;
        }

        .footer-text i{
            color:#111827;
        }

        @media(max-width:768px){

            body{
                padding:20px;
            }

            .login-form{
                padding:40px 30px;
            }

            .welcome-title{
                font-size:26px;
            }
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">

            <div class="card login-card">

                <div class="row g-0">

                    <!-- LEFT SIDE -->
                    <div class="col-md-6 login-info d-none d-md-flex">

                        <img src="{{ asset('img/primaska.png') }}" alt="Logo Primaska">

                        <h2 class="brand-title">
                            PRIMASKA DIGITAL
                        </h2>

                        <p class="brand-subtitle">
                            Workshop Management System v1.0 <br>
                            Modern Printing Management Dashboard
                        </p>

                    </div>

                    <!-- RIGHT SIDE -->
                    <div class="col-md-6 login-form">

                        <h3 class="welcome-title">
                            Selamat Datang 
                        </h3>

                        <p class="welcome-subtitle">
                            Silakan login untuk mengakses Admin Panel Primaska Digital.
                        </p>

                        @if(session('error'))
                            <div class="alert alert-danger border-0 small">
                                {{ session('error') }}
                            </div>
                        @endif

                        <form action="{{ route('login') }}" method="POST">
                            @csrf

                            <!-- USERNAME -->
                            <label class="form-label">
                                USERNAME
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-person-fill"></i>
                                </span>

                                <input
                                    type="text"
                                    name="username"
                                    class="form-control"
                                    placeholder="Masukkan Username..."
                                    required
                                >

                            </div>

                            <!-- PASSWORD -->
                            <label class="form-label">
                                PASSWORD
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="bi bi-shield-lock-fill"></i>
                                </span>

                                <input
                                    type="password"
                                    name="password"
                                    class="form-control"
                                    placeholder="••••••••"
                                    required
                                >

                            </div>

                            <!-- BUTTON -->
                            <button type="submit" class="btn btn-login w-100">
                                <i class="bi bi-box-arrow-in-right me-2"></i>
                                MASUK SEKARANG
                            </button>

                        </form>

                        <div class="mt-5 text-center">
                            <small class="footer-text">
                                <i class="bi bi-info-circle me-1"></i>
                                Lupa password? Hubungi Owner Primaska.
                            </small>
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>