<footer style="background:var(--color-text);color:#a1a1aa;margin-top:auto;flex-shrink:0;">
    <div class="container" style="padding-top:var(--space-8);padding-bottom:var(--space-8);">
        <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:var(--space-6);">
            <div style="display:flex;align-items:center;gap:var(--space-2);">
                <div style="width:32px;height:32px;border-radius:8px;background:var(--color-primary);display:flex;align-items:center;justify-content:center;color:white;font-weight:800;font-size:0.75rem;letter-spacing:-0.03em;">PB</div>
                <span style="font-size:0.875rem;font-weight:600;color:white;">Playground Booking</span>
            </div>
            <nav style="display:flex;gap:var(--space-6);">
                <a href="{{ route('home') }}" style="font-size:0.8125rem;font-weight:500;color:#a1a1aa;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#a1a1aa'">Beranda</a>
                <a href="{{ route('playgrounds.index') }}" style="font-size:0.8125rem;font-weight:500;color:#a1a1aa;text-decoration:none;transition:color 0.2s;" onmouseover="this.style.color='white'" onmouseout="this.style.color='#a1a1aa'">Playground</a>
            </nav>
        </div>
        <div style="margin-top:var(--space-6);padding-top:var(--space-6);border-top:1px solid rgba(255,255,255,0.1);font-size:0.75rem;color:#71717a;">
            © {{ date('Y') }} Playground Booking. Marketplace playground berbasis lokasi.
        </div>
    </div>
</footer>
