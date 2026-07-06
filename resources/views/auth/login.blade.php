<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login - KeuanganKu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            min-height: 100vh;
            background: #f4f7fb;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
        }

        .auth-left {
            flex: 1;
            background: linear-gradient(135deg, #1d4ed8, #2563eb);
            color: white;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .auth-left::before {
            content: "";
            position: absolute;
            width: 380px;
            height: 380px;
            border-radius: 50%;
            background: rgba(255,255,255,.12);
            top: -120px;
            right: -100px;
        }

        .auth-left::after {
            content: "";
            position: absolute;
            width: 260px;
            height: 260px;
            border-radius: 50%;
            background: rgba(255,255,255,.10);
            bottom: -80px;
            left: -60px;
        }

        .auth-left-content {
            position: relative;
            z-index: 2;
            max-width: 520px;
        }

        .brand-box {
            width: 64px;
            height: 64px;
            border-radius: 20px;
            background: rgba(255,255,255,.18);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 30px;
            margin-bottom: 24px;
        }

        .feature-item {
            display: flex;
            gap: 14px;
            align-items: center;
            margin-top: 18px;
            color: rgba(255,255,255,.9);
        }

        .feature-item i {
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: rgba(255,255,255,.18);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .auth-right {
            width: 520px;
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 48px;
        }

        .login-box {
            width: 100%;
            max-width: 390px;
        }

        .form-control {
            height: 48px;
            border-radius: 14px;
        }

        .btn-login {
            height: 48px;
            border-radius: 14px;
            font-weight: 700;
        }

        @media (max-width: 992px) {
            .auth-wrapper {
                display: block;
            }

            .auth-left {
                padding: 40px 28px;
                min-height: 320px;
            }

            .auth-right {
                width: 100%;
                padding: 32px 22px;
            }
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

            <h1 class="fw-bold mb-3">Kelola Keuangan Lebih Mudah</h1>
            <p class="fs-5 mb-4" style="color:rgba(255,255,255,.85)">
                Pantau pemasukan, pengeluaran, target tabungan, dan laporan keuangan pribadi dalam satu aplikasi.
            </p>

            <div class="feature-item">
                <i class="bi bi-graph-up-arrow"></i>
                <span>Dashboard keuangan real-time</span>
            </div>

            <div class="feature-item">
                <i class="bi bi-piggy-bank"></i>
                <span>Target tabungan dengan progress otomatis</span>
            </div>

            <div class="feature-item">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>Laporan bisa dicetak ke PDF dan Excel</span>
            </div>
        </div>
    </section>

    <section class="auth-right">
        <div class="login-box">
            <div class="mb-4">
                <h3 class="fw-bold mb-1">Selamat Datang 👋</h3>
                <p class="text-muted mb-0">Silakan login ke akun KeuanganKu</p>
            </div>

            @if (session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}"
                        class="form-control @error('email') is-invalid @enderror"
                        placeholder="contoh@email.com" autofocus>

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

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <label class="form-check-label text-muted">
                        <input type="checkbox" name="remember" class="form-check-input">
                        Ingat saya
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold">
                            Lupa password?
                        </a>
                    @endif
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">
                    Login
                </button>
            </form>

            <div class="text-center mt-4">
                <span class="text-muted">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="fw-bold text-decoration-none">
                    Daftar sekarang
                </a>
            </div>
        </div>
    </section>

</div>
</body>
</html>