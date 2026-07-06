<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Register - KeuanganKu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body { min-height:100vh; background:#f4f7fb; }
        .auth-wrapper { min-height:100vh; display:flex; }
        .auth-left {
            flex:1; background:linear-gradient(135deg,#1d4ed8,#2563eb);
            color:white; padding:60px; display:flex; flex-direction:column;
            justify-content:center; position:relative; overflow:hidden;
        }
        .auth-left::before {
            content:""; position:absolute; width:380px; height:380px;
            border-radius:50%; background:rgba(255,255,255,.12);
            top:-120px; right:-100px;
        }
        .auth-left::after {
            content:""; position:absolute; width:260px; height:260px;
            border-radius:50%; background:rgba(255,255,255,.10);
            bottom:-80px; left:-60px;
        }
        .auth-left-content { position:relative; z-index:2; max-width:520px; }
        .brand-box {
            width:64px; height:64px; border-radius:20px;
            background:rgba(255,255,255,.18); display:flex;
            align-items:center; justify-content:center; font-size:30px;
            margin-bottom:24px;
        }
        .feature-item {
            display:flex; gap:14px; align-items:center; margin-top:18px;
            color:rgba(255,255,255,.9);
        }
        .feature-item i {
            width:38px; height:38px; border-radius:12px;
            background:rgba(255,255,255,.18); display:flex;
            align-items:center; justify-content:center;
        }
        .auth-right {
            width:520px; background:white; display:flex;
            align-items:center; justify-content:center; padding:48px;
        }
        .register-box { width:100%; max-width:390px; }
        .form-control { height:48px; border-radius:14px; }
        .btn-register { height:48px; border-radius:14px; font-weight:700; }
        @media(max-width:992px){
            .auth-wrapper{display:block;}
            .auth-left{padding:40px 28px; min-height:300px;}
            .auth-right{width:100%; padding:32px 22px;}
        }
    </style>
</head>

<body>
<div class="auth-wrapper">

    <section class="auth-left">
        <div class="auth-left-content">
            <div class="brand-box">
                <i class="bi bi-wallet2"></i>
            </div>

            <h1 class="fw-bold mb-3">Mulai Atur Keuanganmu</h1>
            <p class="fs-5 mb-4" style="color:rgba(255,255,255,.85)">
                Buat akun baru dan mulai catat pemasukan, pengeluaran, target tabungan, serta laporan keuanganmu.
            </p>

            <div class="feature-item">
                <i class="bi bi-shield-check"></i>
                <span>Data keuangan hanya untuk akunmu</span>
            </div>

            <div class="feature-item">
                <i class="bi bi-cash-stack"></i>
                <span>Catat transaksi harian dengan mudah</span>
            </div>

            <div class="feature-item">
                <i class="bi bi-bullseye"></i>
                <span>Kelola target tabungan pribadi</span>
            </div>
        </div>
    </section>

    <section class="auth-right">
        <div class="register-box">
            <div class="mb-4">
                <h3 class="fw-bold mb-1">Buat Akun Baru</h3>
                <p class="text-muted mb-0">Daftar untuk menggunakan KeuanganKu</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama</label>
                    <input type="text" name="name" value="{{ old('name') }}"
                        class="form-control @error('name') is-invalid @enderror"
                        placeholder="Masukkan nama lengkap" autofocus>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="contoh@email.com">

                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        placeholder="Masukkan password">

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Konfirmasi Password</label>
                    <input type="password" name="password_confirmation"
                        class="form-control @error('password_confirmation') is-invalid @enderror"
                        placeholder="Ulangi password">

                    @error('password_confirmation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary btn-register w-100">
                    Daftar
                </button>
            </form>

            <div class="text-center mt-4">
                <span class="text-muted">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="fw-bold text-decoration-none">
                    Login
                </a>
            </div>
        </div>
    </section>

</div>
</body>
</html>