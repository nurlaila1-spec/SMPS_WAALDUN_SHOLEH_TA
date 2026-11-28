<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Admin TU') | SMPS Waladun Sholeh</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            font-family: 'Inter', sans-serif;
            color: #263653;
            background: #F5F7FC;
        }

        .app {
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1000;
            width: 270px;
            display: flex;
            flex-direction: column;
            color: white;
            background: linear-gradient(180deg, #5578CE, #7593DC);
            transition: transform .25s ease;
        }

        .brand {
            min-height: 110px;
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 20px 23px;
            border-bottom: 1px solid rgba(255,255,255,.15);
        }

        .brand-logo {
            width: 50px;
            height: 50px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 14px;
            color: #456FC6;
            background: white;
            font-size: 19px;
            font-weight: 800;
        }

        .brand-name strong {
            display: block;
            color: white;
            font-size: 13px;
            font-weight: 800;
        }

        .brand-name span {
            display: block;
            margin-top: 6px;
            color: rgba(255,255,255,.85);
            font-size: 11px;
        }

        .sidebar-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 25px 17px 20px;
            scrollbar-width: thin;
            scrollbar-color: rgba(255,255,255,.35) transparent;
        }

        .sidebar-scroll::-webkit-scrollbar {
            width: 5px;
        }

        .sidebar-scroll::-webkit-scrollbar-thumb {
            border-radius: 10px;
            background: rgba(255,255,255,.35);
        }

        .menu-label {
            display: block;
            margin: 14px 12px 17px;
            color: rgba(255,255,255,.78);
            font-size: 11px;
            font-weight: 800;
            letter-spacing: .5px;
        }

        .menu-item {
            min-height: 55px;
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 13px 15px;
            margin-bottom: 6px;
            border-radius: 12px;
            border-left: 4px solid transparent;
            color: rgba(255,255,255,.95);
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: background .2s ease, border-color .2s ease;
        }

        .menu-item:hover {
            color: white;
            background: rgba(255,255,255,.13);
        }

        .menu-item.active {
            color: white;
            background: rgba(255,255,255,.25);
            border-left-color: white;
            font-weight: 800;
        }

        .menu-icon {
            width: 20px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            flex-shrink: 0;
            font-size: 17px;
        }

        /* INFORMASI PENGGUNA DAN LOGOUT */
        .sidebar-bottom {
            flex-shrink: 0;
            padding: 17px 18px;
            border-top: 1px solid rgba(255,255,255,.18);
            background: rgba(255,255,255,.07);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
            padding: 3px 4px;
        }

        .user-avatar {
            width: 47px;
            height: 47px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: #5275CA;
            background: white;
            font-size: 13px;
            font-weight: 800;
        }

        .user-info strong {
            display: block;
            color: white;
            font-size: 11px;
            font-weight: 800;
        }

        .user-info span {
            display: block;
            margin-top: 5px;
            color: rgba(255,255,255,.85);
            font-size: 10px;
        }

        .logout-button {
            width: 100%;
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 11px;
            color: white;
            background: rgba(255,255,255,.12);
            font-family: inherit;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            transition: background .2s;
        }

        .logout-button:hover {
            background: rgba(255,255,255,.24);
        }

        /* KONTEN UTAMA */
        .main-area {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin-left: 270px;
        }

        .topbar {
            min-height: 100px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 18px 32px;
            border-bottom: 1px solid #E5EAF3;
            background: white;
        }

        .topbar h1 {
            color: #1E2C48;
            font-size: 21px;
            font-weight: 800;
        }

        .topbar p {
            margin-top: 6px;
            color: #8190AC;
            font-size: 12px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .date-display {
            padding: 11px 15px;
            border: 1px solid #E5EAF3;
            border-radius: 25px;
            color: #647493;
            background: #F9FAFE;
            font-size: 11px;
        }

        .top-avatar {
            width: 42px;
            height: 42px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            color: #5275CA;
            background: #ECEBFF;
            font-size: 13px;
            font-weight: 800;
        }

        .content-area {
            width: 100%;
            flex: 1;
            min-width: 0;
            padding: 27px 32px;
        }

        .footer {
            min-height: 50px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
            padding: 12px 30px;
            border-top: 1px solid #E5EAF3;
            color: #8492AD;
            background: white;
            font-size: 10px;
        }

        .mobile-toggle {
            display: none;
            width: 39px;
            height: 39px;
            border: 0;
            border-radius: 9px;
            color: #456FC6;
            background: #EDF2FF;
            font-size: 20px;
            cursor: pointer;
        }

        .sidebar-overlay {
            display: none;
        }

        .content-area,
        .content-area > * {
            min-width: 0;
        }

        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
            width: 100%;
            min-width: 0;
        }

        .dashboard-grid > *,
        .dashboard-grid .panel {
            min-width: 0;
            width: 100%;
        }

        .table-wrap {
            width: 100%;
            max-width: 100%;
            overflow-x: auto;
        }

        #pengingat {
            scroll-margin-top: 20px;
        }

        /* RESPONSIVE */
        @media(max-width: 1200px) {
            .content-area {
                padding: 23px 22px;
            }

            .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
            }
        }

        @media(max-width: 900px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-area {
                margin-left: 0;
            }

            .mobile-toggle {
                display: block;
            }

            .sidebar-overlay.show {
                position: fixed;
                inset: 0;
                z-index: 900;
                display: block;
                background: rgba(20,30,55,.4);
            }

            .topbar {
                padding: 15px 18px;
            }

            .content-area {
                padding: 20px 16px;
            }
        }

        @media(max-width: 600px) {
            .topbar h1 {
                font-size: 16px;
            }

            .topbar p {
                font-size: 10px;
            }

            .date-display {
                display: none;
            }

            .footer {
                flex-direction: column;
                justify-content: center;
                text-align: center;
                padding: 13px;
                font-size: 9px;
            }

            .content-area {
                padding: 17px 13px;
            }

            .dashboard-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 14px;
            }
        }
    </style>
</head>

<body>

<div class="app">

    <aside class="sidebar" id="adminSidebar">

        <div class="brand">
            <div class="brand-logo">WS</div>

            <div class="brand-name">
                <strong>SMPS Waladun Sholeh</strong>
                <span>Sistem Presensi Guru</span>
            </div>
        </div>

        <nav class="sidebar-scroll">

            <span class="menu-label">MENU UTAMA</span>

            <a href="{{ route('admin-tu.dashboard') }}"
               class="menu-item {{ request()->routeIs('admin-tu.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                <span>Beranda</span>
            </a>

            <a href="{{ route('admin-tu.data-guru.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.data-guru.*') ? 'active' : '' }}">
                <span class="menu-icon">♟</span>
                <span>Data Guru</span>
            </a>

            <a href="{{ route('admin-tu.data-presensi.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.data-presensi.*') ? 'active' : '' }}">
                <span class="menu-icon">▤</span>
                <span>Data Presensi</span>
            </a>

            <a href="{{ route('admin-tu.pengajuan-izin.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.pengajuan-izin.*') || request()->routeIs('admin-tu.persetujuan-izin.*') ? 'active' : '' }}">
                <span class="menu-icon">▧</span>
                <span>Pengajuan Izin</span>
            </a>

            <a href="{{ route('admin-tu.jadwal-kerja.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.jadwal-kerja.*') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Jadwal Kerja</span>
            </a>

            <a href="{{ route('admin-tu.pengingat.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.pengingat.*') ? 'active' : '' }}">
                <span class="menu-icon">➤</span>
                <span>Pengingat Presensi</span>
            </a>

            <a href="{{ route('admin-tu.riwayat-notifikasi.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.riwayat-notifikasi.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                <span>Riwayat Notifikasi</span>
            </a>

            <a href="{{ route('admin-tu.laporan.index') }}"
               class="menu-item {{ request()->routeIs('admin-tu.laporan.*') ? 'active' : '' }}">
                <span class="menu-icon">▥</span>
                <span>Laporan Presensi</span>
            </a>

            <span class="menu-label" style="margin-top:25px;">AKUN</span>

            <a href="{{ route('admin-tu.profil') }}"
               class="menu-item {{ request()->routeIs('admin-tu.profil') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                <span>Profil Saya</span>
            </a>

            <a href="{{ route('admin-tu.pengaturan-akun') }}"
               class="menu-item {{ request()->routeIs('admin-tu.pengaturan-akun*') ? 'active' : '' }}">
                <span class="menu-icon">⚙</span>
                <span>Pengaturan Akun</span>
            </a>

        </nav>

        <div class="sidebar-bottom">

            <div class="user-info">
                <div class="user-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>

                <div>
                    <strong>{{ Auth::user()->name ?? 'Admin TU' }}</strong>
                    <span>Kepala Tata Usaha</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="logout-button">
                    <span>⇥</span>
                    Keluar dari Sistem
                </button>
            </form>

        </div>

    </aside>

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-area">

        <header class="topbar">

            <div style="display:flex;align-items:center;gap:13px;">
                <button class="mobile-toggle" id="sidebarToggle" type="button">
                    ☰
                </button>

                <div>
                    <h1>@yield('page-heading', 'Dashboard Admin TU')</h1>
                    <p>Sistem Informasi Presensi Guru SMPS Waladun Sholeh</p>
                </div>
            </div>

            <div class="topbar-right">
                <div class="date-display">
                    ▦ &nbsp;
                    {{ \Carbon\Carbon::now('Asia/Makassar')->locale('id')->translatedFormat('d F Y') }}
                </div>

                <div class="top-avatar">
                    {{ strtoupper(substr(Auth::user()->name ?? 'A', 0, 1)) }}
                </div>
            </div>

        </header>

        <main class="content-area" id="mainContent">
            @yield('content')
        </main>

        <footer class="footer">
            <span>© {{ date('Y') }} SMPS Waladun Sholeh</span>
            <span>Sistem Informasi Presensi Guru</span>
        </footer>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const sidebar = document.getElementById('adminSidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    document.querySelectorAll('.sidebar-scroll .menu-item').forEach(function (item) {
        item.addEventListener('click', function () {
            if (window.innerWidth <= 900) {
                closeSidebar();
            }
        });
    });

    window.addEventListener('resize', function () {
        if (window.innerWidth > 900) {
            closeSidebar();
        }
    });
});
</script>

@stack('scripts')

</body>
</html>