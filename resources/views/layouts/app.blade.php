<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'Playground Booking App' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800" rel="stylesheet">
    <style>
        :root {
            --font-main: 'Plus Jakarta Sans', system-ui, sans-serif;
            --color-bg: #fdf2f8;
            --color-surface: #ffffff;
            --color-text: #0a0a0a;
            --color-muted: #737373;
            --color-primary: #ec4899;
            --color-primary-hover: #db2777;
            --color-primary-light: #fce7f3;
            --color-border: #e4e4e7;
            --sidebar-width: 260px;
            --sidebar-bg: #ffffff;
            --sidebar-text: #0a0a0a;
            --sidebar-hover: #fdf2f8;
            --sidebar-active: #ec4899;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.06);
            --shadow-lg: 0 12px 32px rgba(0,0,0,0.08);
            --shadow-focus: 0 0 0 3px rgba(236,72,153,0.25);
            --radius-sm: 6px;
            --radius-md: 10px;
            --radius-lg: 16px;
            --radius-pill: 9999px;
            --space-2: 0.5rem;
            --space-3: 0.75rem;
            --space-4: 1rem;
            --space-5: 1.25rem;
            --space-6: 1.5rem;
            --space-8: 2rem;
            --space-10: 2.5rem;
            --space-12: 3rem;
        }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            font-family: var(--font-main);
            background: var(--color-bg);
            color: var(--color-text);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            margin: 0;
            min-height: 100vh;
        }

        /* Layout: sidebar + content */
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* Mobile header - only on small screens */
        .mobile-header {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 56px;
            background: var(--sidebar-bg);
            border-bottom: 1px solid var(--color-border);
            z-index: 200;
            align-items: center;
            padding: 0 var(--space-4);
            gap: var(--space-3);
        }
        .mobile-header .mobile-menu-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border: none;
            background: transparent;
            border-radius: var(--radius-md);
            cursor: pointer;
            color: var(--color-text);
        }
        .mobile-header .mobile-menu-btn:hover { background: var(--sidebar-hover); }
        .mobile-header .mobile-logo {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            text-decoration: none;
            color: var(--color-text);
        }
        .mobile-header .mobile-logo-icon {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            background: var(--color-primary);
            color: white;
            font-weight: 800;
            font-size: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .mobile-header .mobile-logo-text { font-weight: 700; font-size: 0.9375rem; }

        /* Sidebar - hover to expand (desktop) */
        .app-sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--sidebar-bg);
            border-right: 1px solid var(--color-border);
            display: flex;
            flex-direction: column;
            z-index: 150;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .sidebar-tab {
            position: absolute;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 28px;
            height: 72px;
            background: var(--sidebar-bg);
            border: 1px solid var(--color-border);
            border-left: none;
            border-radius: 0 8px 8px 0;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            cursor: pointer;
        }
        .sidebar-tab-icon {
            font-size: 0.875rem;
            color: var(--color-primary);
        }
        .sidebar-inner {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        .sidebar-header {
            padding: var(--space-5);
            border-bottom: 1px solid var(--color-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: var(--space-3);
            text-decoration: none;
            color: var(--color-text);
        }
        .sidebar-logo-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--color-primary);
            color: white;
            font-weight: 800;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .sidebar-logo-title { display: block; font-weight: 700; font-size: 0.9375rem; }
        .sidebar-logo-subtitle { display: block; font-size: 0.625rem; font-weight: 600; color: var(--color-muted); }
        .sidebar-close {
            display: none;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border: none;
            background: transparent;
            border-radius: var(--radius-md);
            cursor: pointer;
            color: var(--color-text);
        }
        .sidebar-close:hover { background: var(--sidebar-hover); }

        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: var(--space-4);
            display: flex;
            flex-direction: column;
            gap: var(--space-1);
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.625rem var(--space-4);
            border-radius: var(--radius-md);
            color: var(--sidebar-text);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: background 0.2s, color 0.2s;
        }
        .sidebar-link:hover {
            background: var(--sidebar-hover);
            color: var(--sidebar-active);
        }
        .sidebar-link-active,
        .sidebar-link-row.sidebar-link-active .sidebar-link { color: var(--sidebar-active); }
        .sidebar-link-active:hover,
        .sidebar-link-row.sidebar-link-active:hover .sidebar-link { color: var(--sidebar-active); }
        .sidebar-dropdown { position: relative; }
        .sidebar-link-row {
            display: flex;
            align-items: center;
            padding: 0;
            border-radius: var(--radius-md);
            transition: background 0.2s;
        }
        .sidebar-link-row:hover { background: var(--sidebar-hover); }
        .sidebar-link-row.sidebar-link-active { background: var(--color-primary-light); }
        .sidebar-link-row.sidebar-link-active:hover { background: var(--color-primary-light); }
        .sidebar-link-flex { flex: 1; display: flex; align-items: center; }
        .sidebar-dropdown .sidebar-dropdown-chevron { flex-shrink: 0; }
        .sidebar-dropdown-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
            margin-right: var(--space-2);
            border: none;
            background: transparent;
            cursor: pointer;
            color: inherit;
        }
        .sidebar-dropdown-toggle:hover { opacity: 0.8; }
        .sidebar-dropdown:hover .sidebar-dropdown-menu { display: block; }
        .sidebar-dropdown-menu {
            display: none;
            position: absolute;
            left: 100%;
            top: 0;
            min-width: 200px;
            background: var(--color-surface);
            border: 1px solid var(--color-border);
            border-radius: var(--radius-md);
            box-shadow: var(--shadow-lg);
            padding: var(--space-2);
            margin-left: var(--space-2);
            z-index: 50;
        }
        .sidebar-dropdown-item {
            display: block;
            padding: 0.5rem var(--space-3);
            color: var(--color-text);
            text-decoration: none;
            font-size: 0.8125rem;
            font-weight: 500;
            border-radius: var(--radius-sm);
        }
        .sidebar-dropdown-item:hover { background: var(--sidebar-hover); color: var(--sidebar-active); }

        .sidebar-footer {
            padding: var(--space-4);
            border-top: 1px solid var(--color-border);
        }
        .sidebar-user {
            display: flex;
            align-items: center;
            gap: var(--space-2);
            margin-bottom: var(--space-3);
        }
        .sidebar-user-name { font-size: 0.8125rem; font-weight: 500; color: var(--color-muted); }
        .sidebar-logout-btn {
            width: 100%;
            padding: 0.5rem;
            border: 2px solid var(--color-border);
            border-radius: var(--radius-pill);
            background: transparent;
            font-family: var(--font-main);
            font-size: 0.8125rem;
            font-weight: 600;
            cursor: pointer;
            color: var(--color-text);
            transition: all 0.2s;
        }
        .sidebar-logout-btn:hover { border-color: var(--color-primary); color: var(--color-primary); background: var(--sidebar-hover); }
        .sidebar-auth { display: flex; flex-direction: column; gap: var(--space-2); }
        .sidebar-auth-btn { width: 100%; justify-content: center; }

        /* Main content area */
        .app-content {
            flex: 1;
            margin-left: 24px;
            min-width: 0;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.3s ease;
        }
        .app-main { flex: 1; }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 var(--space-6);
            width: 100%;
        }

        /* Desktop: sidebar collapsed by default, expand on hover */
        .app-sidebar.sidebar-collapsible {
            transform: translateX(calc(-1 * (var(--sidebar-width) - 28px)));
        }
        .app-sidebar.sidebar-collapsible.sidebar-hover-open {
            transform: translateX(0);
            box-shadow: 8px 0 24px rgba(0,0,0,0.1);
        }

        /* Responsive: sidebar collapse/overlay */
        @media (max-width: 900px) {
            .mobile-header { display: flex; }
            .app-content { margin-left: 0 !important; padding-top: 56px; }
            .app-sidebar {
                transform: translateX(-100%) !important;
                box-shadow: none;
            }
            .app-sidebar.sidebar-open {
                transform: translateX(0) !important;
                box-shadow: 8px 0 24px rgba(0,0,0,0.15);
            }
            .sidebar-tab { display: none; }
            .sidebar-close { display: flex; }
            .sidebar-dropdown-menu {
                position: static;
                margin-left: 0;
                margin-top: var(--space-2);
                display: none;
            }
            .sidebar-dropdown.sidebar-dropdown-open .sidebar-dropdown-menu { display: block; }
        }

        @media (max-width: 640px) { .container { padding: 0 var(--space-4); } }

        /* Typography */
        .text-display { font-size: 2rem; font-weight: 700; letter-spacing: -0.02em; line-height: 1.2; }
        .text-title { font-size: 1.375rem; font-weight: 700; letter-spacing: -0.01em; }
        .text-subtitle { font-size: 1.125rem; font-weight: 600; }
        .text-body { font-size: 0.9375rem; font-weight: 400; }
        .text-caption { font-size: 0.8125rem; font-weight: 500; color: var(--color-muted); }
        @media (max-width: 640px) { .text-display { font-size: 1.5rem; } .text-title { font-size: 1.25rem; } }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: var(--space-2);
            padding: 0.625rem 1.5rem;
            border-radius: var(--radius-pill);
            font-family: var(--font-main);
            font-size: 0.875rem;
            font-weight: 600;
            border: 2px solid transparent;
            cursor: pointer;
            text-decoration: none;
            transition: transform 0.15s ease, box-shadow 0.2s ease, background 0.2s, color 0.2s, border-color 0.2s;
        }
        .btn:active { transform: scale(0.98); }
        .btn:focus-visible { outline: none; box-shadow: var(--shadow-focus); }
        .btn-primary { background: var(--color-primary); color: white; border-color: var(--color-primary); }
        .btn-primary:hover { background: var(--color-primary-hover); border-color: var(--color-primary-hover); box-shadow: 0 4px 14px rgba(236,72,153,0.35); }
        .btn-outline { background: transparent; border-color: var(--color-border); color: var(--color-text); }
        .btn-outline:hover { border-color: var(--color-primary); color: var(--color-primary); background: var(--sidebar-hover); }
        .btn-danger { background: #dc2626; border-color: #dc2626; color: white; }
        .btn-danger:hover { background: #b91c1c; border-color: #b91c1c; box-shadow: 0 4px 14px rgba(220,38,38,0.3); }
        .btn-accent { background: var(--color-primary) !important; border-color: var(--color-primary) !important; color: white !important; }
        .btn-accent:hover { background: var(--color-primary-hover) !important; border-color: var(--color-primary-hover) !important; }

        /* Cards */
        .card {
            background: var(--color-surface);
            border-radius: var(--radius-lg);
            padding: var(--space-6);
            box-shadow: var(--shadow-md);
            border: 1px solid var(--color-border);
            transition: box-shadow 0.2s ease;
        }
        .card:hover { box-shadow: 0 8px 24px rgba(0,0,0,0.08); }
        .card-elevated { box-shadow: var(--shadow-lg); border: none; }

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.625rem;
            border-radius: var(--radius-pill);
            font-size: 0.6875rem;
            font-weight: 700;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            background: var(--color-primary-light);
            color: var(--color-primary);
        }

        /* Form */
        .form-control {
            width: 100%;
            border-radius: var(--radius-md);
            border: 2px solid var(--color-border);
            padding: 0.75rem 1rem;
            font-family: var(--font-main);
            font-size: 0.9375rem;
            font-weight: 500;
            background: var(--color-surface);
            color: var(--color-text);
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--color-primary); box-shadow: var(--shadow-focus); }
        .form-label { font-size: 0.8125rem; font-weight: 600; color: var(--color-text); margin-bottom: var(--space-2); display: block; }
        .form-error { font-size: 0.75rem; font-weight: 500; color: #dc2626; margin-top: var(--space-2); }
        input[type="checkbox"] { width: 1rem; height: 1rem; accent-color: var(--color-primary); }

        /* Alerts */
        .alert { border-radius: var(--radius-md); padding: var(--space-4) var(--space-5); font-size: 0.875rem; font-weight: 500; margin-bottom: var(--space-6); }
        .alert-success { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }

        /* Tables */
        .table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        .table th, .table td { padding: var(--space-4) var(--space-3); border-bottom: 1px solid var(--color-border); text-align: left; }
        .table th { font-size: 0.6875rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; color: var(--color-muted); }
        .table tbody tr:hover { background: rgba(236,72,153,0.04); }

        /* Links */
        a.link-primary { color: var(--color-primary); font-weight: 600; text-decoration: none; }
        a.link-primary:hover { text-decoration: underline; }

        /* Nav - keep for backward compatibility */
        .nav-link { font-size: 0.875rem; font-weight: 600; color: var(--sidebar-text); padding: 0.5rem 1rem; border-radius: var(--radius-pill); text-decoration: none; transition: background 0.2s, color 0.2s; }
        .nav-link:hover { background: var(--sidebar-hover); color: var(--sidebar-active); }
        .nav-link-active { background: var(--color-primary-light); color: var(--sidebar-active); }

        /* Pagination */
        nav[aria-label="Pagination"] ul, .pagination { display: flex; flex-wrap: wrap; gap: var(--space-2); list-style: none; padding: 0; margin: 0; }
        nav[aria-label="Pagination"] a, nav[aria-label="Pagination"] span, .pagination a, .pagination span {
            display: inline-flex; align-items: center; justify-content: center; min-width: 2.25rem; height: 2.25rem;
            padding: 0 0.5rem; border-radius: var(--radius-md); font-size: 0.875rem; font-weight: 600;
            text-decoration: none; border: 2px solid var(--color-border); background: var(--color-surface);
            color: var(--color-text); transition: all 0.2s;
        }
        nav[aria-label="Pagination"] a:hover, .pagination a:hover { border-color: var(--color-primary); color: var(--color-primary); background: var(--sidebar-hover); }
        nav[aria-label="Pagination"] span[aria-current="page"], .pagination .active span { background: var(--color-primary); border-color: var(--color-primary); color: white; }
        nav[aria-label="Pagination"] span[aria-disabled="true"], .pagination .disabled span { opacity: 0.5; cursor: not-allowed; }

        .text-muted { color: var(--color-muted) !important; }
        @media (max-width:900px){.show-grid{grid-template-columns:1fr !important}}
        @media (max-width:480px){.register-password-grid{grid-template-columns:1fr !important}}
    </style>
    @stack('head')
</head>
<body>
    <div class="app-wrapper">
        <div class="mobile-header">
            <button type="button" class="mobile-menu-btn" id="mobile-menu-btn" aria-label="Buka menu">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
            </button>
            <a href="{{ route('home') }}" class="mobile-logo">
                <div class="mobile-logo-icon">LA</div>
                <span class="mobile-logo-text">Lapangan Arena</span>
            </a>
        </div>

        @include('layouts._sidebar')

        <div class="app-content">
            <main class="app-main">
                <div class="container" style="padding-top:var(--space-8);padding-bottom:var(--space-12);">
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger">{{ session('error') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin:0;padding-left:1.25rem;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @yield('content')
                </div>
            </main>

        </div>
    </div>

    <div class="sidebar-overlay" id="sidebar-overlay" aria-hidden="true" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.4);z-index:140;"></div>

    @stack('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        var sidebar = document.getElementById('app-sidebar');
        var overlay = document.getElementById('sidebar-overlay');
        var menuBtn = document.getElementById('mobile-menu-btn');
        var closeBtn = document.getElementById('sidebar-close');
        var appContent = document.querySelector('.app-content');
        var isMobile = function() { return window.innerWidth <= 900; };

        function openSidebar() {
            if (sidebar) sidebar.classList.add('sidebar-open');
            if (overlay) { overlay.style.display = 'block'; overlay.setAttribute('aria-hidden', 'false'); }
            document.body.style.overflow = 'hidden';
        }
        function closeSidebar() {
            if (sidebar) sidebar.classList.remove('sidebar-open');
            if (overlay) { overlay.style.display = 'none'; overlay.setAttribute('aria-hidden', 'true'); }
            document.body.style.overflow = '';
        }

        if (menuBtn) menuBtn.addEventListener('click', openSidebar);
        if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
        if (overlay) overlay.addEventListener('click', closeSidebar);

        document.querySelectorAll('.sidebar-dropdown-toggle').forEach(function(btn) {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                var dropdown = btn.closest('.sidebar-dropdown');
                if (dropdown) dropdown.classList.toggle('sidebar-dropdown-open');
            });
        });

        if (sidebar) {
            if (!isMobile()) sidebar.classList.add('sidebar-collapsible');
            sidebar.addEventListener('mouseenter', function() {
                if (!isMobile()) {
                    sidebar.classList.add('sidebar-hover-open');
                    if (appContent) appContent.style.marginLeft = '260px';
                }
            });
            sidebar.addEventListener('mouseleave', function() {
                if (!isMobile()) {
                    sidebar.classList.remove('sidebar-hover-open');
                    if (appContent) appContent.style.marginLeft = '24px';
                }
            });
        }
        window.addEventListener('resize', function() {
            if (isMobile()) {
                if (sidebar) { sidebar.classList.remove('sidebar-collapsible', 'sidebar-hover-open'); }
                if (appContent) appContent.style.marginLeft = '';
            } else {
                if (sidebar) sidebar.classList.add('sidebar-collapsible');
                if (appContent && !sidebar.classList.contains('sidebar-hover-open')) appContent.style.marginLeft = '24px';
            }
        });
    });
    </script>
</body>
</html>
