
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Kepala Sekolah') | SMPS Waladun Sholeh</title>

    <style>
        :root {
            --primary: #5578CE;
            --background: #F7F8FC;
            --text: #1F2A44;
            --muted: #71809F;
            --border: #E7EAF3;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 13px;
            color: var(--text);
            background: var(--background);
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            width: 250px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            color: white;
            background: linear-gradient(180deg, #5578CE, #7897E4);
            transition: transform .25s ease;
        }

        .sidebar-brand {
            min-height: 82px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 17px 19px;
            border-bottom: 1px solid rgba(255,255,255,.16);
        }

        .brand-logo {
            width: 43px;
            height: 43px;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 12px;
            color: #3459AD;
            background: white;
            font-size: 16px;
            font-weight: 800;
        }

        .brand-text h2 {
            color: white;
            font-size: 12px;
            font-weight: 700;
        }

        .brand-text span {
            display: block;
            margin-top: 3px;
            color: rgba(255,255,255,.82);
            font-size: 10px;
        }

        .sidebar-navigation {
            flex: 1;
            min-height: 0;
            overflow-y: auto;
            padding: 16px 13px 22px;
        }

        .menu-label {
            display: block;
            padding: 12px 10px 9px;
            color: rgba(255,255,255,.76);
            font-size: 10px;
            font-weight: 700;
            letter-spacing: .7px;
        }

        .menu-label-account {
            margin-top: 17px;
        }

        .menu-item {
            min-height: 43px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 12px;
            margin-bottom: 5px;
            border-radius: 10px;
            color: rgba(255,255,255,.91);
            font-size: 12px;
            transition: background .2s ease;
        }

        .menu-item:hover {
            color: white;
            background: rgba(255,255,255,.13);
        }

        .menu-item.active {
            color: white;
            background: rgba(255,255,255,.23);
            box-shadow: inset 0 0 0 1px rgba(255,255,255,.08);
        }

        .menu-icon {
            width: 20px;
            flex-shrink: 0;
            text-align: center;
            font-size: 16px;
        }

        .sidebar-footer {
            flex-shrink: 0;
            padding: 13px 15px 15px;
            border-top: 1px solid rgba(255,255,255,.18);
            background: rgba(35,65,139,.13);
        }

        .sidebar-user {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 2px 2px 12px;
        }

        .user-avatar,
        .header-avatar {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: #3459AD;
            background: white;
            font-weight: 800;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            font-size: 11px;
        }

        .user-info {
            min-width: 0;
        }

        .user-info strong {
            display: block;
            overflow: hidden;
            color: white;
            font-size: 10px;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-info span {
            display: block;
            margin-top: 3px;
            color: rgba(255,255,255,.8);
            font-size: 10px;
        }

        .sidebar-logout {
            width: 100%;
            min-height: 39px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 9px;
            padding: 9px 12px;
            border: 1px solid rgba(255,255,255,.28);
            border-radius: 9px;
            color: white;
            background: rgba(151,48,66,.22);
            font-size: 11px;
            font-weight: 700;
        }

        .sidebar-logout:hover {
            background: rgba(151,48,66,.42);
        }

        .main-content {
            width: calc(100% - 250px);
            min-height: 100vh;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .topbar {
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 0 28px;
            background: white;
            border-bottom: 1px solid var(--border);
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-heading h1 {
            color: #17233F;
            font-size: 18px;
            font-weight: 750;
        }

        .page-heading p {
            margin-top: 2px;
            color: var(--muted);
            font-size: 11px;
        }

        .header-date {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 13px;
            border: 1px solid var(--border);
            border-radius: 20px;
            color: #455778;
            background: #F8FAFF;
            font-size: 11px;
        }

        .header-avatar {
            width: 37px;
            height: 37px;
            background: #EAE8FC;
            font-size: 11px;
        }

        .sidebar-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: #3459AD;
            background: white;
        }

        .sidebar-overlay {
            display: none;
        }

        .content-wrapper {
            flex: 1;
            width: 100%;
            min-width: 0;
            padding: 22px 22px 28px;
        }

        .main-footer {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 25px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            background: white;
            font-size: 10px;
        }

        @media(max-width: 1100px) {
            .content-wrapper {
                padding: 20px 16px 24px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media(max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .sidebar-overlay.show {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 999;
                background: rgba(24,36,65,.45);
            }

            .main-content {
                width: 100%;
                margin-left: 0;
            }

            .sidebar-toggle {
                display: grid;
                place-items: center;
            }

            .topbar {
                min-height: 68px;
                padding: 0 14px;
            }

            .header-date {
                display: none;
            }

            .content-wrapper {
                padding: 17px 13px 22px;
            }

            .main-footer {
                flex-wrap: wrap;
                padding: 14px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $principal = auth()->user();
    $principalName = $principal?->name ?? 'Kepala Sekolah';

    $principalInitials = collect(explode(' ', $principalName))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');
@endphp

<aside class="sidebar" id="sidebar">

    <div class="sidebar-brand">
        <div class="brand-logo">WS</div>

        <div class="brand-text">
            <h2>SMPS Waladun Sholeh</h2>
            <span>Sistem Presensi Guru</span>
        </div>
    </div>

    <nav class="sidebar-navigation">

        <span class="menu-label">MENU UTAMA</span>

        <a href="{{ route('kepala-sekolah.dashboard') }}"
           class="menu-item {{ request()->routeIs('kepala-sekolah.dashboard') ? 'active' : '' }}">
            <span class="menu-icon">⌂</span>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('kepala-sekolah.rekapitulasi') }}"
           class="menu-item {{ request()->routeIs('kepala-sekolah.rekapitulasi') ? 'active' : '' }}">
            <span class="menu-icon">▤</span>
            <span>Rekapitulasi Presensi</span>
        </a>

        <a href="{{ route('kepala-sekolah.laporan-presensi') }}"
           class="menu-item {{ request()->routeIs('kepala-sekolah.laporan-presensi') ? 'active' : '' }}">
            <span class="menu-icon">▥</span>
            <span>Laporan Presensi</span>
        </a>

        <span class="menu-label menu-label-account">AKUN</span>

        <a href="{{ route('kepala-sekolah.profil') }}"
           class="menu-item {{ request()->routeIs('kepala-sekolah.profil') ? 'active' : '' }}">
            <span class="menu-icon">♙</span>
            <span>Profil Saya</span>
        </a>

        <a href="{{ route('kepala-sekolah.pengaturan-akun') }}"
           class="menu-item {{ request()->routeIs('kepala-sekolah.pengaturan-akun*') ? 'active' : '' }}">
            <span class="menu-icon">⚙</span>
            <span>Pengaturan Akun</span>
        </a>

    </nav>

    <div class="sidebar-footer">

        <div class="sidebar-user">
            <div class="user-avatar">
                {{ $principalInitials ?: 'KS' }}
            </div>

            <div class="user-info">
                <strong>{{ $principalName }}</strong>
                <span>Kepala Sekolah</span>
            </div>
        </div>

        <form action="{{ route('logout') }}" method="POST">
            @csrf

            <button type="submit" class="sidebar-logout">
                <span>⇥</span>
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<main class="main-content">

    <header class="topbar">

        <div class="topbar-left">

            <button type="button"
                    class="sidebar-toggle"
                    id="sidebarToggle"
                    aria-label="Buka navigasi"
                    aria-expanded="false">
                ☰
            </button>

            <div class="page-heading">
                <h1>@yield('page-title', 'Dashboard Kepala Sekolah')</h1>
                <p>Sistem Informasi Presensi Guru</p>
            </div>

        </div>

        <div class="topbar-right">

            <div class="header-date">
                <span>▦</span>
                {{ now('Asia/Makassar')->locale('id')->translatedFormat('d F Y') }}
            </div>

            <div class="header-avatar">
                {{ $principalInitials ?: 'KS' }}
            </div>

        </div>

    </header>

    <section class="content-wrapper">
        @yield('content')
    </section>

    <footer class="main-footer">
        <span>&copy; {{ date('Y') }} SMPS Waladun Sholeh</span>
        <span>Sistem Informasi Presensi Guru</span>
    </footer>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

    if (!sidebar || !toggle || !overlay) {
        return;
    }

    function openSidebar() {
        sidebar.classList.add('show');
        overlay.classList.add('show');
        toggle.setAttribute('aria-expanded', 'true');
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', function () {
        if (sidebar.classList.contains('show')) {
            closeSidebar();
        } else {
            openSidebar();
        }
    });

    overlay.addEventListener('click', closeSidebar);

    window.addEventListener('resize', function () {
        if (window.innerWidth > 768) {
            closeSidebar();
        }
    });

    document.querySelectorAll('.sidebar-navigation .menu-item').forEach(function (link) {
        link.addEventListener('click', function () {
            if (window.innerWidth <= 768) {
                closeSidebar();
            }
        });
    });

});
</script>

@stack('scripts')

</body>
</html>