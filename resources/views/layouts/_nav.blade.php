<header class="site-header" style="position:sticky;top:0;z-index:100;background:var(--color-nav-bg);border-bottom:1px solid var(--color-border);box-shadow:var(--shadow-sm);">
    <div class="container" style="display:flex;align-items:center;justify-content:space-between;gap:var(--space-4);min-height:64px;">
        <a href="{{ route('home') }}" class="logo-link" style="display:flex;align-items:center;gap:var(--space-3);text-decoration:none;color:var(--color-text);">
            <div style="width:40px;height:40px;border-radius:12px;background:var(--color-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:0.875rem;letter-spacing:-0.04em;flex-shrink:0;">PB</div>
            <div>
                <div style="font-weight:700;font-size:1rem;letter-spacing:-0.02em;color:var(--color-text);">Playground Booking</div>
                <div style="font-size:0.6875rem;font-weight:600;letter-spacing:0.03em;color:var(--color-muted);">Marketplace berbasis lokasi</div>
            </div>
        </a>

        <button type="button" class="nav-toggle" aria-label="Buka menu" style="display:none;align-items:center;justify-content:center;width:40px;height:40px;border:none;background:transparent;border-radius:var(--radius-md);cursor:pointer;color:var(--color-text);" id="nav-toggle-btn">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>

        <nav class="nav-desktop" style="display:flex;align-items:center;gap:var(--space-1);">
            <a href="{{ route('playgrounds.index') }}" class="nav-link {{ request()->routeIs('playgrounds.*') && !request()->routeIs('owner.*') ? 'nav-link-active' : '' }}">Playground</a>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.bookings.index') }}" class="nav-link {{ request()->routeIs('customer.bookings.*') ? 'nav-link-active' : '' }}">Booking Saya</a>
                @elseif(auth()->user()->isOwner())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link {{ request()->routeIs('owner.playgrounds.*') ? 'nav-link-active' : '' }}">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'nav-link-active' : '' }}">Booking Masuk</a>
                    <a href="{{ route('owner.payments.edit') }}" class="nav-link {{ request()->routeIs('owner.payments.*') ? 'nav-link-active' : '' }}">Pembayaran</a>
                @elseif(auth()->user()->isSuperadmin())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link {{ request()->routeIs('owner.playgrounds.*') && !request()->routeIs('superadmin.*') ? 'nav-link-active' : '' }}">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'nav-link-active' : '' }}">Booking Masuk</a>
                    <a href="{{ route('superadmin.users.index') }}" class="nav-link {{ request()->routeIs('superadmin.users.*') ? 'nav-link-active' : '' }}">User</a>
                    <a href="{{ route('superadmin.activity-logs.index') }}" class="nav-link {{ request()->routeIs('superadmin.activity-logs.*') ? 'nav-link-active' : '' }}">Log</a>
                    <div class="nav-dropdown" style="position:relative;display:inline-block;">
                        <a href="{{ route('superadmin.soft-delete.index') }}" class="nav-link {{ request()->routeIs('superadmin.soft-delete.*') || request()->routeIs('superadmin.playgrounds.trashed') || request()->routeIs('superadmin.users.trashed') ? 'nav-link-active' : '' }}">Soft Delete ▾</a>
                        <div class="nav-dropdown-menu" style="position:absolute;top:100%;left:0;min-width:200px;background:var(--color-surface);border:1px solid var(--color-border);border-radius:var(--radius-md);box-shadow:var(--shadow-lg);padding:var(--space-2);margin-top:var(--space-2);display:none;z-index:50;">
                            <a href="{{ route('superadmin.playgrounds.trashed') }}" class="nav-dropdown-item">Playground Terhapus</a>
                            <a href="{{ route('superadmin.users.trashed') }}" class="nav-dropdown-item">User Terhapus</a>
                        </div>
                    </div>
                @elseif(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}">Admin</a>
                @endif
            @endauth
        </nav>

        <div class="nav-actions" style="display:flex;align-items:center;gap:var(--space-3);">
            @auth
                <span style="font-size:0.8125rem;font-weight:500;color:var(--color-muted);">{{ auth()->user()->name }}</span>
                <span class="badge" style="text-transform:capitalize;">{{ auth()->user()->role }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding:0.5rem 1rem;font-size:0.8125rem;">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline" style="padding:0.5rem 1rem;font-size:0.8125rem;">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary" style="padding:0.5rem 1.25rem;font-size:0.8125rem;">Daftar</a>
            @endauth
        </div>
    </div>

    <div class="nav-mobile" id="nav-mobile" style="display:none;background:var(--color-surface);border-top:1px solid var(--color-border);padding:var(--space-4);">
        @auth
        <div style="display:flex;align-items:center;gap:var(--space-2);margin-bottom:var(--space-4);padding-bottom:var(--space-4);border-bottom:1px solid var(--color-border);">
            <span style="font-size:0.875rem;font-weight:600;">{{ auth()->user()->name }}</span>
            <span class="badge">{{ auth()->user()->role }}</span>
            <form method="POST" action="{{ route('logout') }}" style="margin-left:auto;">@csrf<button type="submit" class="btn btn-outline" style="padding:0.4rem 0.75rem;font-size:0.75rem;">Logout</button></form>
        </div>
        @else
        <div style="display:flex;gap:var(--space-2);margin-bottom:var(--space-4);">
            <a href="{{ route('login') }}" class="btn btn-outline" style="flex:1;justify-content:center;">Login</a>
            <a href="{{ route('register') }}" class="btn btn-primary" style="flex:1;justify-content:center;">Daftar</a>
        </div>
        @endauth
        <nav style="display:flex;flex-direction:column;gap:var(--space-2);">
            <a href="{{ route('playgrounds.index') }}" class="nav-link {{ request()->routeIs('playgrounds.*') && !request()->routeIs('owner.*') ? 'nav-link-active' : '' }}">Playground</a>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.bookings.index') }}" class="nav-link {{ request()->routeIs('customer.bookings.*') ? 'nav-link-active' : '' }}">Booking Saya</a>
                @elseif(auth()->user()->isOwner())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link {{ request()->routeIs('owner.playgrounds.*') ? 'nav-link-active' : '' }}">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link {{ request()->routeIs('owner.bookings.*') ? 'nav-link-active' : '' }}">Booking Masuk</a>
                    <a href="{{ route('owner.payments.edit') }}" class="nav-link {{ request()->routeIs('owner.payments.*') ? 'nav-link-active' : '' }}">Pembayaran</a>
                @elseif(auth()->user()->isSuperadmin())
                    <a href="{{ route('owner.playgrounds.index') }}" class="nav-link">Playground Saya</a>
                    <a href="{{ route('owner.bookings.index') }}" class="nav-link">Booking Masuk</a>
                    <a href="{{ route('superadmin.users.index') }}" class="nav-link">User</a>
                    <a href="{{ route('superadmin.activity-logs.index') }}" class="nav-link">Log</a>
                    <a href="{{ route('superadmin.soft-delete.index') }}" class="nav-link">Soft Delete</a>
                    <a href="{{ route('superadmin.playgrounds.trashed') }}" class="nav-link" style="padding-left:var(--space-6);">→ Playground Terhapus</a>
                    <a href="{{ route('superadmin.users.trashed') }}" class="nav-link" style="padding-left:var(--space-6);">→ User Terhapus</a>
                @elseif(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.*') ? 'nav-link-active' : '' }}">Admin</a>
                @endif
            @endauth
        </nav>
    </div>
</header>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var toggle = document.getElementById('nav-toggle-btn');
    var mobile = document.getElementById('nav-mobile');
    var desktop = document.querySelector('.nav-desktop');
    var actions = document.querySelector('.nav-actions');

    function updateLayout() {
        if (window.innerWidth <= 900) {
            toggle.style.display = 'flex';
            if (desktop) desktop.style.display = 'none';
            if (actions) actions.style.display = 'none';
        } else {
            toggle.style.display = 'none';
            if (mobile) mobile.style.display = 'none';
            if (desktop) desktop.style.display = 'flex';
            if (actions) actions.style.display = 'flex';
        }
    }

    if (toggle && mobile) {
        toggle.addEventListener('click', function() {
            mobile.style.display = mobile.style.display === 'none' ? 'block' : 'none';
            toggle.setAttribute('aria-expanded', mobile.style.display !== 'none');
        });
    }

    updateLayout();
    window.addEventListener('resize', updateLayout);
});
</script>
