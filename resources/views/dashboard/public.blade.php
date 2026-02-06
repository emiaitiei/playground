@extends('layouts.app')

@section('content')
<div>
    <div style="margin-bottom:var(--space-8);">
        <h1 class="text-display" style="margin-bottom:var(--space-2);">Daftar Playground</h1>
        <p class="text-caption" style="font-size:0.9375rem;">
            Temukan playground terbaik di sekitar Anda. Klik Detail untuk informasi lengkap.
        </p>
    </div>

    <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:var(--space-6);">
        @forelse ($playgrounds as $playground)
            <article class="card" style="display:flex;flex-direction:column;gap:0;overflow:hidden;padding:0;">
                @if($playground->image)
                    <a href="{{ route('playgrounds.show', $playground) }}" style="display:block;aspect-ratio:16/10;background:var(--color-border);overflow:hidden;">
                        <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="width:100%;height:100%;object-fit:cover;transition:transform 0.3s ease;" onmouseover="this.style.transform='scale(1.05)'" onmouseout="this.style.transform='scale(1)'" />
                    </a>
                @endif
                <div style="padding:var(--space-5);display:flex;flex-direction:column;gap:var(--space-3);flex:1;">
                    <div>
                        <h3 style="font-weight:700;font-size:1.0625rem;letter-spacing:-0.01em;margin-bottom:var(--space-1);">
                            <a href="{{ route('playgrounds.show', $playground) }}" style="text-decoration:none;color:var(--color-text);transition:color 0.2s;" onmouseover="this.style.color='var(--color-primary)'" onmouseout="this.style.color='var(--color-text)'">
                                {{ $playground->name }}
                            </a>
                        </h3>
                        <p class="text-caption" style="font-size:0.8125rem;line-height:1.5;">{{ Str::limit($playground->address, 55) }}</p>
                    </div>
                    <p style="font-size:0.9375rem;font-weight:700;color:var(--color-text);">
                        Rp {{ number_format($playground->price_per_hour, 0, ',', '.') }} <span class="text-caption" style="font-size:0.8125rem;font-weight:500;">/ jam</span>
                    </p>
                    <div style="display:flex;gap:var(--space-2);margin-top:auto;padding-top:var(--space-3);">
                        <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-primary" style="flex:1;justify-content:center;">Detail</a>
                        @auth
                            @if(auth()->user()->isCustomer())
                                <a href="{{ route('customer.playgrounds.book', $playground) }}" class="btn btn-outline" style="flex:1;justify-content:center;">Booking</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-outline" style="flex:1;justify-content:center;">Login</a>
                        @endauth
                    </div>
                </div>
            </article>
        @empty
            <div class="card" style="grid-column:1/-1;text-align:center;padding:var(--space-12);">
                <p class="text-caption" style="font-size:1rem;">Belum ada playground.</p>
            </div>
        @endforelse
    </div>

    <div style="margin-top:var(--space-8);">
        {{ $playgrounds->links() }}
    </div>
</div>
@endsection
