<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>KeuanganKu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="{{ asset('flexy/assets/css/styles.min.css') }}">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background: #f5f7fb;
        }

        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        .sidebar-custom {
    width: 260px;
    background: #ffffff;
    border-right: 1px solid #eef0f4;
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    z-index: 10;

    overflow-y: auto;
    overflow-x: hidden;
    transition:.3s;
}





        .sidebar-brand {
            background: linear-gradient(135deg, #2f60d3, #2050bd);
            color: white;
            padding: 26px 24px;
        }

        .sidebar-brand h5 {
            color: white;
            margin: 0;
            font-weight: 700;
        }

        .sidebar-brand small {
            color: rgba(255,255,255,.85);
        }

        .sidebar-menu {
            padding: 22px 14px;
        }

        .sidebar-menu a,
        .sidebar-menu button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 14px;
            border-radius: 12px;
            color: #1f2937;
            text-decoration: none;
            font-weight: 500;
            border: none;
            background: transparent;
            margin-bottom: 6px;
        }

        .sidebar-menu a.active {
            background: #eef4ff;
            color: #1d4ed8;
            font-weight: 700;
        }

        .sidebar-menu a:hover,
        .sidebar-menu button:hover {
            background: #f3f6fb;
        }

        .main-custom {
            margin-left: 260px;
            width: calc(100% - 260px);
            min-height: 100vh;
            transition:.3s;
        }

        .topbar-custom {
            height: 74px;
            background: #ffffff;
            border-bottom: 1px solid #eef0f4;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 28px;
            position: sticky;
            top: 0;
            z-index: 9;
        }

        .content-custom {
            padding: 28px;
        }

        .icon-box {
            width: 42px;
            height: 42px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
        }

        .panel-card {
            border: none;
            border-radius: 18px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
        }

        @media (max-width: 992px) {
            .sidebar-custom {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .app-wrapper {
                flex-direction: column;
            }

            .main-custom {
                margin-left: 0;
                width: 100%;
            }
        }

        .sidebar-menu a {
    justify-content: space-between;
}

.sidebar-menu .menu-left {
    display: flex;
    align-items: center;
    gap: 14px;
}

.sidebar-menu i {
    font-size: 18px;
}

.sidebar-menu .menu-arrow {
    font-size: 13px;
    opacity: .5;
}

.sidebar-toggle {
    border: none;
    background: #eef4ff;
    color: #1d4ed8;
    width: 42px;
    height: 42px;
    border-radius: 12px;
}

.search-box {
    width: 320px;
    border-radius: 14px;
    background: #f5f7fb;
    border: 1px solid #eef0f4;
    padding: 10px 16px;
}

.stat-card {
    transition: .3s ease;
    overflow: hidden;
    position: relative;
}

.stat-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 28px rgba(15, 23, 42, .12);
}

.stat-bg-icon {
    position: absolute;
    right: 20px;
    bottom: 10px;
    font-size: 70px;
    opacity: .08;
}

.app-wrapper.sidebar-collapsed .sidebar-custom {
    width: 90px;
}

.app-wrapper.sidebar-collapsed .main-custom {
    margin-left: 90px;
    width: calc(100% - 90px);
}

.app-wrapper.sidebar-collapsed .sidebar-brand small,
.app-wrapper.sidebar-collapsed .sidebar-brand h5 span,
.app-wrapper.sidebar-collapsed .sidebar-menu .menu-text,
.app-wrapper.sidebar-collapsed .sidebar-menu .menu-arrow {
    display: none;
}

.app-wrapper.sidebar-collapsed .sidebar-menu a,
.app-wrapper.sidebar-collapsed .sidebar-menu button {
    justify-content: center;
}

.app-wrapper.sidebar-collapsed .sidebar-menu .menu-left {
    gap: 0;
}
    </style>
</head>

<body>
<div class="app-wrapper" id="appWrapper">

    <aside class="sidebar-custom">
        <div class="sidebar-brand">
            <h5>
    <i class="bi bi-wallet2 me-2"></i>
    <span>KeuanganKu</span>
</h5>
            <small>Kelola keuangan dengan mudah</small>
        </div>

        <div class="sidebar-menu">

    <a href="{{ route('dashboard') }}"
       class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-house-door"></i>
            <span class="menu-text">Dashboard</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('transaksi.index') }}"
       class="{{ request()->routeIs('transaksi.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-credit-card"></i>
            <span class="menu-text">Transaksi</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('pemasukan.index') }}"
       class="{{ request()->routeIs('pemasukan.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-arrow-down-circle"></i>
            <span class="menu-text">Pemasukan</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('pengeluaran.index') }}"
       class="{{ request()->routeIs('pengeluaran.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-arrow-up-circle"></i>
            <span class="menu-text">Pengeluaran</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('target-tabungan.index') }}"
       class="{{ request()->routeIs('target-tabungan.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-bullseye"></i>
            <span class="menu-text">Target Tabungan</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('laporan.index') }}"
       class="{{ request()->routeIs('laporan.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-bar-chart"></i>
            <span class="menu-text">Laporan</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('kategori.index') }}"
       class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-tags"></i>
            <span class="menu-text">Kategori</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <a href="{{ route('pengaturan.index') }}"
       class="{{ request()->routeIs('pengaturan.*') ? 'active' : '' }}">
        <span class="menu-left">
            <i class="bi bi-gear"></i>
            <span class="menu-text">Pengaturan</span>
        </span>
        <i class="bi bi-chevron-right menu-arrow"></i>
    </a>

    <form method="POST" action="{{ route('logout') }}" class="mt-auto">
        @csrf
        <button type="submit" class="text-danger">
            <span class="menu-left">
                <i class="bi bi-box-arrow-left"></i>
                <span class="menu-text">Logout</span>
            </span>
        </button>
    </form>

</div>
    </aside>

    <main class="main-custom">
        <div class="topbar-custom">
    <div class="d-flex align-items-center gap-3">
        <button class="sidebar-toggle" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>

        <div>
            <h5 class="mb-0 fw-bold">@yield('page-title', 'Dashboard')</h5>
            <small class="text-muted">
                Hari ini: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
            </small>
        </div>
    </div>

    <div class="d-flex align-items-center gap-3">
        <input type="text" class="search-box" placeholder="Cari transaksi...">

        <div class="icon-box bg-light">
            <i class="bi bi-bell-fill text-warning"></i>
        </div>

        <div class="text-end">
            <small class="text-muted d-block">Halo,</small>
            <strong>{{ Auth::user()->name ?? 'User' }}</strong>
        </div>

        <div class="icon-box bg-primary text-white">
            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
        </div>
    </div>
</div>
        <div class="content-custom">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm d-flex align-items-center mb-4">

                <i class="bi bi-check-circle-fill me-2"></i>

                <div>
                    {{ session('success') }}
                </div>

                <button
                    type="button"
                    class="btn-close ms-auto"
                    data-bs-dismiss="alert">
                </button>

            </div>
            @endif
            @yield('content')
        </div>
    </main>

</div>

<script src="{{ asset('flexy/assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
function toggleSidebar() {
    document.getElementById('appWrapper').classList.toggle('sidebar-collapsed');
}
</script>
<script>

setTimeout(function(){

    const alert = document.querySelector('.alert');

    if(alert){
        bootstrap.Alert.getOrCreateInstance(alert).close();
    }

},3000);

</script>
@yield('script')
</body>
</html>