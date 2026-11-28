<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard Guru') | SMPS Waladun Sholeh</title>

    <style>
        :root {
            --primary: #6688D9;
            --primary-dark: #496FC7;
            --primary-deep: #3459AD;
            --primary-soft: #E7EEFC;
            --lavender: #EAE8FC;
            --background: #F7F8FC;
            --surface: #FFFFFF;
            --text: #1F2A44;
            --muted: #71809F;
            --border: #E7EAF3;
            --success: #D8F0E8;
            --success-text: #28765D;
            --warning: #FFF0DD;
            --warning-text: #B96A22;
            --danger: #FCE7EA;
            --danger-text: #BD5360;
            --shadow: 0 5px 18px rgba(55, 79, 139, .07);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            width: 100%;
            min-height: 100%;
            overflow-x: hidden;
        }

        body {
            width: 100%;
            min-height: 100vh;
            overflow-x: hidden;
            font-family: "Segoe UI", Arial, sans-serif;
            font-size: 13px;
            line-height: 1.5;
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

        .app-container {
            width: 100%;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 1000;
            width: 250px;
            height: 100vh;
            display: flex;
            flex-direction: column;
            color: #fff;
            background: linear-gradient(180deg, #5578CE 0%, #7897E4 100%);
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
            flex-shrink: 0;
            display: grid;
            place-items: center;
            border-radius: 12px;
            color: var(--primary-deep);
            background: #fff;
            font-size: 16px;
            font-weight: 800;
        }

        .brand-text h2 {
            color: #fff;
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
            overflow-x: hidden;
            padding: 16px 13px 22px;
            scrollbar-width: none;
            -ms-overflow-style: none;
        }

        .sidebar-navigation::-webkit-scrollbar {
            display: none;
            width: 0;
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
            background: rgba(255,255,255,.13);
            color: #fff;
        }

        .menu-item.active {
            color: #fff;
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
            min-width: 0;
            min-height: 52px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 2px 2px 12px;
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
            color: #fff;
            background: rgba(151,48,66,.22);
            font-size: 11px;
            font-weight: 700;
            transition: background .2s ease, border-color .2s ease;
        }

        .sidebar-logout:hover {
            background: rgba(151,48,66,.42);
            border-color: rgba(255,255,255,.45);
        }

        .logout-icon {
            font-size: 15px;
            line-height: 1;
        }

        .user-avatar,
        .header-avatar {
            display: grid;
            place-items: center;
            flex-shrink: 0;
            border-radius: 50%;
            color: var(--primary-deep);
            background: #fff;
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
            color: #fff;
            font-size: 10px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-info span {
            display: block;
            margin-top: 3px;
            color: rgba(255,255,255,.8);
            font-size: 10px;
        }

        .main-content {
            width: calc(100% - 250px);
            min-width: 0;
            min-height: 100vh;
            margin-left: 250px;
            display: flex;
            flex-direction: column;
            overflow-x: hidden;
        }

        .topbar {
            width: 100%;
            min-width: 0;
            min-height: 76px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 15px;
            padding: 0 28px;
            background: rgba(255,255,255,.96);
            border-bottom: 1px solid var(--border);
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .topbar-left {
            min-width: 0;
        }

        .page-heading {
            min-width: 0;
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
            white-space: nowrap;
        }

        .header-notification {
            position: relative;
            color: var(--primary-deep);
            font-size: 19px;
        }

        .notification-dot {
            position: absolute;
            top: 0;
            right: -2px;
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: #EA6E79;
        }

        .header-avatar {
            width: 37px;
            height: 37px;
            background: var(--lavender);
            font-size: 11px;
        }

        .sidebar-toggle {
            display: none;
            width: 38px;
            height: 38px;
            border: 1px solid var(--border);
            border-radius: 9px;
            color: var(--primary-deep);
            background: #fff;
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

        .content-wrapper > * {
            max-width: 100%;
        }

        .main-footer {
            width: 100%;
            min-width: 0;
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 15px 25px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            background: #fff;
            font-size: 10px;
        }

        @media (max-width: 1100px) {
            .content-wrapper {
                padding: 20px 16px 24px;
            }

            .topbar {
                padding: 0 18px;
            }
        }

        @media (max-width: 768px) {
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
                min-width: 0;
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

        @media (max-width: 420px) {
            .page-heading h1 {
                font-size: 16px;
            }

            .page-heading p {
                font-size: 10px;
            }

            .topbar-right {
                gap: 10px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

@php
    $layoutUser = auth()->user();

    $layoutTeacherName = $teacher['name'] ?? $layoutUser?->name ?? 'Nama Guru';

    $layoutTeacherInitials = $teacher['initials'] ?? collect(explode(' ', $layoutTeacherName))
        ->filter()
        ->take(2)
        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
        ->implode('');

    $layoutTeacherRole = $layoutUser?->role ?? $teacher['role'] ?? 'Guru';

    $layoutRole = strtolower(trim($layoutUser?->role ?? ''));
@endphp

<div class="app-container">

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

            <a href="{{ route('guru.dashboard') }}"
               class="menu-item {{ request()->routeIs('guru.dashboard') ? 'active' : '' }}">
                <span class="menu-icon">⌂</span>
                <span>Dashboard</span>
            </a>

            @if($layoutRole === 'guru')
                <a href="{{ route('guru.presensi-wajah') }}"
                   class="menu-item {{ request()->routeIs('guru.presensi-wajah*') ? 'active' : '' }}">
                    <span class="menu-icon">◎</span>
                    <span>Presensi Wajah</span>
                </a>

                <a href="{{ route('guru.riwayat-presensi') }}"
                   class="menu-item {{ request()->routeIs('guru.riwayat-presensi') ? 'active' : '' }}">
                    <span class="menu-icon">▤</span>
                    <span>Riwayat Presensi</span>
                </a>

                <a href="{{ route('guru.pengajuan-izin.index') }}"
                   class="menu-item {{ request()->routeIs('guru.pengajuan-izin.*') ? 'active' : '' }}">
                    <span class="menu-icon">▧</span>
                    <span>Pengajuan Izin</span>
                </a>
            @endif

            @if($layoutRole === 'kepala tu')
                <a href="{{ route('guru.persetujuan-izin.tu') }}"
                   class="menu-item {{ request()->routeIs('guru.persetujuan-izin.tu*') ? 'active' : '' }}">
                    <span class="menu-icon">✓</span>
                    <span>Persetujuan Kepala TU</span>
                </a>
            @endif

            @if($layoutRole === 'kepala sekolah')
                <a href="{{ route('guru.persetujuan-izin.principal') }}"
                   class="menu-item {{ request()->routeIs('guru.persetujuan-izin.principal*') ? 'active' : '' }}">
                    <span class="menu-icon">✓</span>
                    <span>Persetujuan Kepala Sekolah</span>
                </a>
            @endif

            <span class="menu-label">INFORMASI</span>

            <a href="{{ route('guru.jadwal-kerja') }}"
               class="menu-item {{ request()->routeIs('guru.jadwal-kerja') ? 'active' : '' }}">
                <span class="menu-icon">▦</span>
                <span>Jadwal Kerja</span>
            </a>

            <a href="{{ route('guru.notifikasi.index') }}"
               class="menu-item {{ request()->routeIs('guru.notifikasi.*') ? 'active' : '' }}">
                <span class="menu-icon">♧</span>
                <span>Notifikasi</span>
            </a>

            <a href="{{ route('guru.laporan-presensi') }}"
               class="menu-item {{ request()->routeIs('guru.laporan-presensi') ? 'active' : '' }}">
                <span class="menu-icon">▥</span>
                <span>Laporan Pribadi</span>
            </a>

            <span class="menu-label menu-label-account">AKUN</span>

            <a href="{{ route('guru.profil') }}"
               class="menu-item {{ request()->routeIs('guru.profil') ? 'active' : '' }}">
                <span class="menu-icon">♙</span>
                <span>Profil Saya</span>
            </a>

            <a href="{{ route('guru.pengaturan-akun') }}"
               class="menu-item {{ request()->routeIs('guru.pengaturan-akun*') ? 'active' : '' }}">
                <span class="menu-icon">⚙</span>
                <span>Pengaturan Akun</span>
            </a>

        </nav>

        <div class="sidebar-footer">

            <div class="sidebar-user">
                <div class="user-avatar">
                    {{ $layoutTeacherInitials ?: 'GU' }}
                </div>

                <div class="user-info">
                    <strong>{{ $layoutTeacherName }}</strong>
                    <span>{{ $layoutTeacherRole }}</span>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="sidebar-logout">
                    <span class="logout-icon">⇥</span>
                    <span>Keluar dari Sistem</span>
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
                    <h1>@yield('page-title', 'Dashboard Guru')</h1>
                    <p>Sistem Informasi Presensi Guru</p>
                </div>

            </div>

            <div class="topbar-right">

                <div class="header-notification">
                    ♧
                    <span class="notification-dot"></span>
                </div>

                <div class="header-date">
                    <span>▦</span>
                    {{ now()->translatedFormat('d F Y') }}
                </div>

                <div class="header-avatar">
                    {{ $layoutTeacherInitials ?: 'GU' }}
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

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const toggle = document.getElementById('sidebarToggle');
    const overlay = document.getElementById('sidebarOverlay');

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