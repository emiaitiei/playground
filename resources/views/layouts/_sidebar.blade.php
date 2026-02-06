<aside class="app-sidebar" id="app-sidebar" aria-label="Navigasi utama">
    <div class="sidebar-tab" id="sidebar-tab" aria-hidden="true">
        <span class="sidebar-tab-icon">☰</span>
    </div>
    <div class="sidebar-inner">
    <div class="sidebar-header">
        <a href="{{ route('home') }}" class="sidebar-logo" title="Lapangan Arena">
            <div class="sidebar-logo-icon">LA</div>
            <div class="sidebar-logo-text">
                <span class="sidebar-logo-title">Lapangan Arena</span>
                <span class="sidebar-logo-subtitle">Booking lapangan di sekitarmu</span>
            </div>
        </a>
        <button type="button" class="sidebar-close" id="sidebar-close" aria-label="Tutup menu" title="Tutup menu">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
        </button>
    </div>

    <nav class="sidebar-nav">
        <a href="{{ route('playgrounds.index') }}" class="sidebar-link {{ request()->routeIs('playgrounds.*') && !request()->routeIs('owner.*') ? 'sidebar-link-active' : '' }}">
            <span class="sidebar-link-text">Playground</span>
        </a>

        @auth
            @if(auth()->user()->isCustomer())
                <a href="{{ route('customer.bookings.index') }}" class="sidebar-link {{ request()->routeIs('customer.bookings.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Booking Saya</span>
                </a>
            @elseif(auth()->user()->isOwner())
                <a href="{{ route('owner.playgrounds.index') }}" class="sidebar-link {{ request()->routeIs('owner.playgrounds.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Playground Saya</span>
                </a>
                <a href="{{ route('owner.bookings.index') }}" class="sidebar-link {{ request()->routeIs('owner.bookings.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Booking Masuk</span>
                </a>
                <a href="{{ route('owner.payments.edit') }}" class="sidebar-link {{ request()->routeIs('owner.payments.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Pembayaran</span>
                </a>
            @elseif(auth()->user()->isSuperadmin())
                <a href="{{ route('owner.playgrounds.index') }}" class="sidebar-link {{ request()->routeIs('owner.playgrounds.*') && !request()->routeIs('superadmin.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Playground Saya</span>
                </a>
                <a href="{{ route('owner.bookings.index') }}" class="sidebar-link {{ request()->routeIs('owner.bookings.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Booking Masuk</span>
                </a>
                <a href="{{ route('superadmin.users.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.users.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Manajemen User</span>
                </a>
                <a href="{{ route('superadmin.activity-logs.index') }}" class="sidebar-link {{ request()->routeIs('superadmin.activity-logs.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Log Aktivitas</span>
                </a>
                <div class="sidebar-dropdown">
                    <div class="sidebar-link-row {{ request()->routeIs('superadmin.soft-delete.*') || request()->routeIs('superadmin.playgrounds.trashed') || request()->routeIs('superadmin.users.trashed') ? 'sidebar-link-active' : '' }}">
                        <a href="{{ route('superadmin.soft-delete.index') }}" class="sidebar-link sidebar-link-flex" style="padding:0.625rem var(--space-4);">
                            <span class="sidebar-link-text">Soft Delete</span>
                        </a>
                        <button type="button" class="sidebar-dropdown-toggle" aria-label="Toggle submenu" title="Toggle submenu">
                            <svg class="sidebar-dropdown-chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
                        </button>
                    </div>
                    <div class="sidebar-dropdown-menu">
                        <a href="{{ route('superadmin.playgrounds.trashed') }}" class="sidebar-dropdown-item">Playground Terhapus</a>
                        <a href="{{ route('superadmin.users.trashed') }}" class="sidebar-dropdown-item">User Terhapus</a>
                    </div>
                </div>
            @elseif(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.*') ? 'sidebar-link-active' : '' }}">
                    <span class="sidebar-link-text">Admin</span>
                </a>
            @endif
        @endauth
    </nav>

    <div class="sidebar-footer">
        @auth
            <div class="sidebar-user">
                <span class="sidebar-user-name">{{ auth()->user()->name }}</span>
                <span class="badge">{{ auth()->user()->role }}</span>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="sidebar-logout-form">
                @csrf
                <button type="submit" class="sidebar-logout-btn">Logout</button>
            </form>
        @else
            <div class="sidebar-auth">
                <a href="{{ route('login') }}" class="btn btn-outline sidebar-auth-btn">Login</a>
                <a href="{{ route('register') }}" class="btn btn-primary sidebar-auth-btn">Daftar</a>
            </div>
        @endauth
    </div>
    </div>
</aside>
