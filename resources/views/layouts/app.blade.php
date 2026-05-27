<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Yatika Corp') }} - @yield('title')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --navy: #00325f;
            --navy-deep: #00294e;
            --blue: #005ad4;
            --text: #101a33;
            --muted: #61708b;
            --line: #d9e1ec;
            --page: #f8fafc;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            color: var(--text);
            background: var(--page);
        }

        button,
        input,
        select {
            font: inherit;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .app-shell {
            min-height: 100vh;
            display: flex;
            background: #f7f9fc;
        }

        .app-sidebar {
            position: fixed;
            inset: 0 auto 0 0;
            z-index: 40;
            width: 238px;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            color: #ffffff;
            background:
                radial-gradient(circle at 42% 12%, rgba(0, 116, 207, 0.32), transparent 34%),
                radial-gradient(circle at 100% 55%, rgba(0, 74, 130, 0.4), transparent 42%),
                linear-gradient(180deg, #00345f 0%, #002d55 48%, #002a50 100%);
        }

        .app-sidebar::before {
            content: '';
            position: absolute;
            inset: 0;
            background-image: radial-gradient(circle, rgba(55, 147, 229, 0.16) 1px, transparent 1.5px);
            background-size: 17px 17px;
            opacity: 0.35;
            pointer-events: none;
        }

        .sidebar-logo,
        .sidebar-nav,
        .sidebar-footer {
            position: relative;
            z-index: 1;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 24px 20px 20px;
        }

        .sidebar-mark {
            width: 44px;
            height: 48px;
            flex: 0 0 auto;
        }

        .sidebar-logo-title {
            display: block;
            font-size: 24px;
            line-height: 1;
            font-weight: 800;
            letter-spacing: 0;
        }

        .sidebar-logo-subtitle {
            display: block;
            margin-top: 6px;
            color: rgba(255, 255, 255, 0.82);
            font-size: 9px;
            font-weight: 600;
            letter-spacing: 0;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .sidebar-nav {
            display: grid;
            gap: 8px;
            padding: 34px 10px 16px;
        }

        .nav-link {
            min-height: 45px;
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 16px;
            border-radius: 6px;
            color: #f2f7ff;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.16s ease, color 0.16s ease;
        }

        .nav-link svg {
            width: 20px;
            height: 20px;
            flex: 0 0 auto;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .nav-link.active {
            color: #ffffff;
            background: linear-gradient(180deg, #1477dc 0%, #0662c7 100%);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.14);
        }

        .nav-chevron {
            width: 14px !important;
            height: 14px !important;
            margin-left: auto;
        }

        .sidebar-footer {
            margin: auto 20px 28px;
            padding-top: 22px;
            border-top: 1px solid rgba(255, 255, 255, 0.18);
            text-align: center;
        }

        .sidebar-footer strong {
            display: block;
            font-size: 13px;
            font-weight: 800;
        }

        .sidebar-footer span {
            display: block;
            margin-top: 7px;
            color: rgba(255, 255, 255, 0.78);
            font-size: 11px;
        }

        .app-main {
            width: calc(100% - 238px);
            min-height: 100vh;
            margin-left: 238px;
            display: flex;
            flex-direction: column;
        }

        .app-header {
            position: sticky;
            top: 0;
            z-index: 30;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 27px 0 31px;
            border-bottom: 1px solid #e2e7ef;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
        }

        .header-title {
            display: flex;
            align-items: flex-start;
            gap: 22px;
        }

        .menu-button,
        .notification-button,
        .user-menu-button {
            border: 0;
            background: transparent;
            color: #0d1830;
        }

        .menu-button {
            display: grid;
            place-items: center;
            width: 24px;
            height: 24px;
            padding: 0;
        }

        .menu-button svg {
            width: 23px;
            height: 23px;
        }

        .header-title h1 {
            margin: 0;
            font-size: 18px;
            line-height: 1.1;
            font-weight: 800;
        }

        .header-copy {
            display: grid;
            gap: 8px;
        }

        .breadcrumb {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #68758c;
            font-size: 12px;
            line-height: 1;
            font-weight: 500;
        }

        .breadcrumb svg {
            width: 11px;
            height: 11px;
        }

        .header-actions {
            display: flex;
            align-items: center;
            gap: 28px;
        }

        .notification-button {
            position: relative;
            display: grid;
            place-items: center;
            width: 26px;
            height: 30px;
            padding: 0;
        }

        .notification-button svg {
            width: 25px;
            height: 25px;
        }

        .notification-count {
            position: absolute;
            top: -4px;
            right: -6px;
            min-width: 17px;
            height: 17px;
            display: grid;
            place-items: center;
            border-radius: 99px;
            color: #fff;
            background: #ef293d;
            font-size: 10px;
            line-height: 1;
            font-weight: 800;
        }

        .user-menu-button {
            display: flex;
            align-items: center;
            gap: 13px;
            padding: 0;
        }

        .avatar {
            width: 34px;
            height: 34px;
            display: grid;
            place-items: center;
            border-radius: 50%;
            background: #d9dee7;
        }

        .avatar svg {
            width: 22px;
            height: 22px;
            color: #768294;
        }

        .user-copy {
            text-align: left;
        }

        .user-copy strong,
        .user-copy span {
            display: block;
        }

        .user-copy strong {
            font-size: 12px;
            line-height: 1.2;
            font-weight: 800;
        }

        .user-copy span {
            margin-top: 3px;
            color: #59677e;
            font-size: 11px;
            line-height: 1.2;
            font-weight: 500;
        }

        .chevron-down {
            width: 16px;
            height: 16px;
            margin-left: 12px;
        }

        .app-content {
            flex: 1;
            padding: 30px 26px 20px 30px;
        }

        .app-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 24px;
            min-height: 55px;
            padding: 0 31px 0 30px;
            border-top: 1px solid #e7ecf3;
            color: #738096;
            background: #ffffff;
            font-size: 11px;
            line-height: 1.4;
        }

        .app-footer-info {
            display: flex;
            align-items: center;
            gap: 11px;
        }

        .app-footer-info svg {
            width: 18px;
            height: 18px;
            flex: 0 0 auto;
        }

        .app-footer strong {
            color: #4e5d72;
            font-weight: 800;
        }

        @media (max-width: 1100px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-main {
                width: 100%;
                margin-left: 0;
            }
        }

        @media (max-width: 720px) {
            .app-header {
                padding: 0 16px;
            }

            .header-actions {
                gap: 14px;
            }

            .user-copy,
            .chevron-down {
                display: none;
            }

            .app-content {
                padding: 20px 14px;
            }

            .app-footer {
                align-items: flex-start;
                flex-direction: column;
                padding: 14px;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="app-shell">
        <aside class="app-sidebar">
            <div class="sidebar-logo">
                <svg class="sidebar-mark" viewBox="0 0 84 92" fill="none" aria-hidden="true">
                    <path d="M42 4 78 25v42L42 88 6 67V25L42 4Z" stroke="currentColor" stroke-width="5.5" stroke-linejoin="round"/>
                    <path d="M57 15 21 36v22l21 12 22-13" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M72 33 36 54l16 9 20-12" stroke="currentColor" stroke-width="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M47 25 21 40" stroke="currentColor" stroke-width="5.5" stroke-linecap="round"/>
                </svg>
                <div>
                    <strong class="sidebar-logo-title">YATIKA CORP</strong>
                    <span class="sidebar-logo-subtitle">Sistem Manajemen Dokumen</span>
                </div>
            </div>

            <nav class="sidebar-nav" aria-label="Navigasi utama">
                <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <svg fill="currentColor" viewBox="0 0 24 24"><path d="M3 10.8 12 3l9 7.8v9.45a.75.75 0 0 1-.75.75H15v-6h-6v6H3.75a.75.75 0 0 1-.75-.75V10.8Z"/></svg>
                    Dashboard
                </a>
                <a href="{{ route('documents.index') }}" class="nav-link {{ request()->routeIs('documents.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3.75h7.25L19 8.5v11.75H7V3.75Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M14 4v5h5M10 13h5M10 16h5M5 6.5v14h11"/></svg>
                    Dokumen
                </a>
                <a href="{{ route('documents.upload.form') }}" class="nav-link {{ request()->routeIs('documents.upload.form') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15V4m0 0 4 4m-4-4-4 4M5 15v3.25A1.75 1.75 0 0 0 6.75 20h10.5A1.75 1.75 0 0 0 19 18.25V15"/></svg>
                    Upload Dokumen
                </a>
                <a href="{{ route('search') }}" class="nav-link {{ request()->routeIs('search') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="10.8" cy="10.8" r="6.5" stroke-width="1.9"/><path stroke-linecap="round" stroke-width="2.2" d="m15.8 15.8 5 5"/></svg>
                    Pencarian
                </a>
                <a href="{{ route('approvals.index') }}" class="nav-link {{ request()->routeIs('approvals.index') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3.5 19 6.4v5.4c0 4.45-2.83 7.68-7 8.95-4.17-1.27-7-4.5-7-8.95V6.4l7-2.9Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m8.8 12 2.1 2.1 4.5-4.8"/></svg>
                    Persetujuan
                </a>
                <a href="#" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8v4l2.7 2.7"/></svg>
                    Status Dokumen
                </a>
                <a href="{{ route('admin.discipline-codes') }}" class="nav-link {{ request()->routeIs('admin.discipline-codes', 'admin.document-type-codes', 'admin.system-area-codes') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><rect x="5" y="4" width="5" height="16" rx="1.2" stroke-width="1.8"/><rect x="14" y="4" width="5" height="16" rx="1.2" stroke-width="1.8"/><path stroke-linecap="round" stroke-width="1.8" d="M7.5 8h0M7.5 12h0M7.5 16h0M16.5 8h0M16.5 12h0M16.5 16h0"/></svg>
                    Kode Referensi
                    <svg class="nav-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                </a>
                <a href="#" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M7 3.75h7.25L19 8.5v11.75H7V3.75Z"/><path stroke-linecap="round" stroke-width="1.8" d="M10 13h5M10 16h5"/></svg>
                    Laporan
                </a>
                <a href="#" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8.5a3.5 3.5 0 1 1 0 7 3.5 3.5 0 0 1 0-7Z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19.4 15a8.2 8.2 0 0 0 .05-5.9l-2.1-.45a6.6 6.6 0 0 0-1.15-1.15L15.8 5.4a8.2 8.2 0 0 0-5.6 0l-.4 2.1c-.43.31-.82.7-1.15 1.15l-2.1.45a8.2 8.2 0 0 0 .05 5.9l2.05.4c.33.45.72.84 1.15 1.15l.4 2.1a8.2 8.2 0 0 0 5.6 0l.4-2.1c.43-.31.82-.7 1.15-1.15l2.05-.4Z"/></svg>
                    Pengaturan
                    <svg class="nav-chevron" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                </a>
                <a href="#" class="nav-link">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="7.5" r="3.5" stroke-width="1.8"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5.5 20a6.5 6.5 0 0 1 13 0"/></svg>
                    Pengguna
                </a>
                <a href="{{ route('admin.audit-logs') }}" class="nav-link {{ request()->routeIs('admin.audit-logs') ? 'active' : '' }}">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 3.5 19 6v6.2c0 4.1-2.8 7-7 8.3-4.2-1.3-7-4.2-7-8.3V6l7-2.5Z"/><path stroke-linecap="round" stroke-width="1.8" d="M9 10h6M10 13h4"/></svg>
                    Audit Trail
                </a>
            </nav>

            <div class="sidebar-footer">
                <strong>PT Yatika Corporindo Tama</strong>
                <span>&copy; 2025 All Rights Reserved.</span>
                <span>v1.0.0</span>
            </div>
        </aside>

        <div class="app-main">
            <header class="app-header">
                <div class="header-title">
                    <button class="menu-button" type="button" aria-label="Buka menu">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                    <div class="header-copy">
                        <h1>@yield('title')</h1>
                        @hasSection('breadcrumb')
                            <div class="breadcrumb">
                                {!! trim($__env->yieldContent('breadcrumb')) !!}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="header-actions">
                    <button class="notification-button" type="button" aria-label="Notifikasi">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15.8 17.25H8.2m7.6 0H20l-1.6-1.65a2 2 0 0 1-.56-1.4V11a5.85 5.85 0 0 0-3.9-5.52V4.7a1.94 1.94 0 0 0-3.88 0v.78A5.85 5.85 0 0 0 6.16 11v3.2c0 .52-.2 1.03-.56 1.4L4 17.25h4.2m7.6 0a3.8 3.8 0 0 1-7.6 0"/></svg>
                        <span class="notification-count">3</span>
                    </button>

                    <button class="user-menu-button" type="button" aria-label="Menu pengguna">
                        <span class="avatar">
                            <svg fill="currentColor" viewBox="0 0 24 24"><path d="M12 12.2a4.35 4.35 0 1 0 0-8.7 4.35 4.35 0 0 0 0 8.7Zm0 2.05c-3.15 0-7.25 1.55-7.25 4.6V20h14.5v-1.15c0-3.05-4.1-4.6-7.25-4.6Z"/></svg>
                        </span>
                        <span class="user-copy">
                            <strong>Admin YTKC</strong>
                            <span>Administrator</span>
                        </span>
                        <svg class="chevron-down" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-width="2" d="m6 9 6 6 6-6"/></svg>
                    </button>
                </div>
            </header>

            <main class="app-content">
                @yield('content')
            </main>

            @stack('scripts')

            <footer class="app-footer">
                <div class="app-footer-info">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9" stroke-width="1.7"/><path stroke-linecap="round" stroke-width="1.7" d="M12 11v5M12 8h.01"/></svg>
                    <span>Sistem ini dibuat untuk mendukung pengelolaan dokumen yang terstruktur, aman, dan mudah diakses.</span>
                </div>
                <span><strong>Berdasarkan:</strong> Arsitektur dan Opsi Teknologi -- Sistem Manajemen Dokumen</span>
            </footer>
        </div>
    </div>
</body>
</html>
