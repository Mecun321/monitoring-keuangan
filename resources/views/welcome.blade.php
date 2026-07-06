<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KeuanganKu - Monitoring Keuangan Pribadi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background:#f5f7fb;
        }

        .hero {
            min-height:100vh;
            background:linear-gradient(135deg,#1d4ed8,#2563eb);
            color:white;
            overflow:hidden;
            position:relative;
        }

        .hero::before {
            content:"";
            position:absolute;
            width:420px;
            height:420px;
            border-radius:50%;
            background:rgba(255,255,255,.12);
            top:-120px;
            right:-120px;
        }

        .hero::after {
            content:"";
            position:absolute;
            width:300px;
            height:300px;
            border-radius:50%;
            background:rgba(255,255,255,.10);
            bottom:-100px;
            left:-80px;
        }

        .navbar-custom {
            position:relative;
            z-index:2;
            padding:24px 0;
        }

        .hero-content {
            position:relative;
            z-index:2;
            padding:90px 0;
        }

        .feature-card {
            border:none;
            border-radius:22px;
            box-shadow:0 12px 30px rgba(15,23,42,.08);
            transition:.3s;
        }

        .feature-card:hover {
            transform:translateY(-8px);
        }

        .icon-feature {
            width:58px;
            height:58px;
            border-radius:18px;
            background:#eef4ff;
            color:#2563eb;
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:28px;
            margin-bottom:16px;
        }

        .mockup-card {
            background:white;
            border-radius:28px;
            padding:28px;
            color:#1f2937;
            box-shadow:0 30px 70px rgba(15,23,42,.25);
        }

        .stat-mini {
            background:#f5f7fb;
            border-radius:18px;
            padding:18px;
        }
    </style>
</head>

<body>

<section class="hero">
    <div class="container">
        <nav class="navbar-custom d-flex justify-content-between align-items-center">
            <h4 class="fw-bold mb-0 text-white">
                <i class="bi bi-wallet2 me-2"></i> KeuanganKu
            </h4>

            <div class="d-flex gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="btn btn-light">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light">
                        Login
                    </a>

                    <a href="{{ route('register') }}" class="btn btn-light">
                        Register
                    </a>
                @endauth
            </div>
        </nav>

        <div class="row align-items-center hero-content">
            <div class="col-lg-6">
                <span class="badge bg-light text-primary mb-3 px-3 py-2">
                    Aplikasi Monitoring Keuangan Pribadi
                </span>

                <h1 class="fw-bold display-4 mb-4 text-white">
                    Kelola Keuangan Lebih Mudah dan Teratur
                </h1>

                <p class="fs-5 mb-4" style="color:rgba(255,255,255,.85)">
                    Catat pemasukan, pengeluaran, target tabungan, dan cetak laporan keuangan dalam satu aplikasi berbasis web.
                </p>

                <div class="d-flex gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg">
                            Masuk Dashboard
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                            Mulai Sekarang
                        </a>

                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                            Login
                        </a>
                    @endauth
                </div>
            </div>

            <div class="col-lg-6 mt-5 mt-lg-0">
                <div class="mockup-card">
                    <div class="d-flex justify-content-between mb-4">
                        <div>
                            <small class="text-muted">Total Saldo</small>
                            <h3 class="fw-bold text-primary">Rp 8.450.000</h3>
                        </div>
                        <div class="fs-1">💳</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <div class="stat-mini">
                                <small class="text-muted">Pemasukan</small>
                                <h5 class="fw-bold text-success">Rp 10.000.000</h5>
                            </div>
                        </div>

                        <div class="col-6">
                            <div class="stat-mini">
                                <small class="text-muted">Pengeluaran</small>
                                <h5 class="fw-bold text-danger">Rp 1.550.000</h5>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-semibold">🎯 Target Tabungan</span>
                            <span class="fw-bold">75%</span>
                        </div>

                        <div class="progress" style="height:12px;">
                            <div class="progress-bar" style="width:75%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Fitur Utama</h2>
            <p class="text-muted">Semua kebutuhan monitoring keuangan dalam satu aplikasi.</p>
        </div>

        <div class="row g-4">
            <div class="col-md-3">
                <div class="card feature-card h-100">
                    <div class="card-body">
                        <div class="icon-feature">
                            <i class="bi bi-arrow-down-circle"></i>
                        </div>
                        <h5 class="fw-bold">Pemasukan</h5>
                        <p class="text-muted mb-0">Catat semua sumber uang masuk dengan kategori.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card feature-card h-100">
                    <div class="card-body">
                        <div class="icon-feature">
                            <i class="bi bi-arrow-up-circle"></i>
                        </div>
                        <h5 class="fw-bold">Pengeluaran</h5>
                        <p class="text-muted mb-0">Pantau pengeluaran harian agar lebih terkendali.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card feature-card h-100">
                    <div class="card-body">
                        <div class="icon-feature">
                            <i class="bi bi-bullseye"></i>
                        </div>
                        <h5 class="fw-bold">Target Tabungan</h5>
                        <p class="text-muted mb-0">Buat target dan pantau progres tabunganmu.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card feature-card h-100">
                    <div class="card-body">
                        <div class="icon-feature">
                            <i class="bi bi-file-earmark-pdf"></i>
                        </div>
                        <h5 class="fw-bold">Laporan</h5>
                        <p class="text-muted mb-0">Cetak laporan keuangan ke PDF dan Excel.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer class="py-4 bg-white border-top">
    <div class="container text-center text-muted">
        © {{ date('Y') }} KeuanganKu — Laravel 13
    </div>
</footer>

</body>
</html>