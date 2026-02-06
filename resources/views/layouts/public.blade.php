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
            --color-bg: #f8f8f8;
            --color-surface: #ffffff;
            --color-text: #0a0a0a;
            --color-muted: #737373;
            --color-primary: #ec4899;
            --color-primary-hover: #db2777;
            --color-border: #e4e4e7;
            --shadow-sm: 0 1px 2px rgba(0,0,0,0.04);
            --shadow-md: 0 4px 12px rgba(0,0,0,0.06);
            --radius-md: 10px;
            --radius-pill: 9999px;
        }
        body { font-family: var(--font-main); background: var(--color-bg); color: var(--color-text); -webkit-font-smoothing: antialiased; margin: 0; min-height: 100vh; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 1.5rem; width: 100%; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 0.625rem 1.5rem; border-radius: var(--radius-pill); font-family: var(--font-main); font-size: 0.875rem; font-weight: 600; border: 2px solid transparent; cursor: pointer; text-decoration: none; transition: all 0.2s; }
        .btn-primary { background: var(--color-primary); color: white; border-color: var(--color-primary); }
        .btn-primary:hover { background: var(--color-primary-hover); border-color: var(--color-primary-hover); }
        .btn-outline { background: transparent; border-color: var(--color-border); color: var(--color-text); }
        .btn-outline:hover { border-color: var(--color-primary); color: var(--color-primary); }
        .card { background: var(--color-surface); border-radius: 16px; padding: 1.5rem; box-shadow: var(--shadow-md); border: 1px solid var(--color-border); }
        .form-control { width: 100%; border-radius: var(--radius-md); border: 2px solid var(--color-border); padding: 0.75rem 1rem; font-size: 0.9375rem; }
        .form-control:focus { outline: none; border-color: var(--color-primary); }
        .form-label { font-size: 0.8125rem; font-weight: 600; margin-bottom: 0.5rem; display: block; }
        .alert { border-radius: var(--radius-md); padding: 1rem 1.25rem; font-size: 0.875rem; margin-bottom: 1rem; }
        .alert-success { background: #ecfdf5; border: 1px solid #6ee7b7; color: #065f46; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        a.link-primary { color: var(--color-primary); font-weight: 600; text-decoration: none; }
    </style>
    @stack('head')
</head>
<body>
    <header style="position:sticky;top:0;z-index:100;background:var(--color-surface);border-bottom:1px solid var(--color-border);box-shadow:var(--shadow-sm);">
        <div class="container" style="display:flex;align-items:center;justify-content:space-between;min-height:64px;">
            <a href="{{ route('home') }}" style="display:flex;align-items:center;gap:0.75rem;text-decoration:none;color:var(--color-text);">
                <div style="width:40px;height:40px;border-radius:12px;background:var(--color-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:0.875rem;">PB</div>
                <span style="font-weight:700;font-size:1rem;">Playground Booking</span>
            </a>
            <div style="display:flex;align-items:center;gap:0.5rem;">
                @auth
                    <span style="font-size:0.8125rem;color:var(--color-muted);">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">@csrf<button type="submit" class="btn btn-outline">Logout</button></form>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                @endauth
            </div>
        </div>
    </header>
    <main class="container" style="padding:2rem 0;">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="alert alert-danger">{{ session('error') }}</div>@endif
        @yield('content')
    </main>
    <footer style="background:#0a0a0a;color:#a1a1aa;padding:2rem 0;margin-top:auto;">
        <div class="container" style="font-size:0.75rem;">© {{ date('Y') }} Playground Booking</div>
    </footer>
    @stack('scripts')
</body>
</html>
