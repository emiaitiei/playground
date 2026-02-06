@extends('layouts.app')

@section('content')
<div class="show-grid" style="display:grid;grid-template-columns:minmax(0,3fr) minmax(0,1.2fr);gap:var(--space-8);align-items:flex-start;">
    <section class="card">
        @if($playground->image)
            <div style="margin-bottom:var(--space-6);border-radius:var(--radius-md);overflow:hidden;aspect-ratio:16/9;background:var(--color-border);">
                <img src="{{ Storage::url($playground->image) }}" alt="{{ $playground->name }}" style="width:100%;height:100%;object-fit:cover;" />
            </div>
        @endif
        <h1 class="text-title" style="margin-bottom:var(--space-2);">{{ $playground->name }}</h1>
        <p class="text-caption" style="font-size:0.9375rem;margin-bottom:var(--space-5);">{{ $playground->address }}</p>

        <div style="display:flex;flex-wrap:wrap;gap:var(--space-2);margin-bottom:var(--space-6);">
            <span class="badge">Rp {{ number_format($playground->price_per_hour,0,',','.') }} / jam</span>
            <span class="badge">Jam: {{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}</span>
            @if($playground->type)<span class="badge">{{ $playground->type }}</span>@endif
            @if($playground->is_featured)<span class="badge">Highlight</span>@endif
            @php $avg = $playground->reviews->avg('rating'); @endphp
            @if($avg)<span class="badge">⭐ {{ number_format($avg,1) }}</span>@endif
        </div>

        <h2 class="text-subtitle" style="font-size:0.9375rem;margin-bottom:var(--space-2);">Deskripsi</h2>
        <p class="text-body" style="color:var(--color-muted);margin-bottom:var(--space-6);">{{ $playground->description ?: 'Belum ada deskripsi.' }}</p>

        <h2 class="text-subtitle" style="font-size:0.9375rem;margin-bottom:var(--space-4);">Review Pengunjung</h2>
        @if($playground->reviews->isEmpty())
            <p class="text-caption">Belum ada review.</p>
        @else
            <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:var(--space-3);">
                @foreach($playground->reviews as $review)
                    <li class="card" style="padding:var(--space-4);">
                        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:var(--space-2);">
                            <strong style="font-size:0.875rem;">{{ $review->user->name }}</strong>
                            <span class="badge">⭐ {{ $review->rating }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-body" style="margin:0;font-size:0.875rem;color:var(--color-muted);">{{ $review->comment }}</p>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @auth
            @if($canReview && auth()->user()->isCustomer())
                <div style="margin-top:var(--space-6);padding-top:var(--space-6);border-top:1px solid var(--color-border);">
                    <h3 class="text-subtitle" style="font-size:0.875rem;margin-bottom:var(--space-4);">Tulis Review</h3>
                    <form method="POST" action="{{ route('customer.playgrounds.reviews.store', $playground) }}">
                        @csrf
                        <div style="display:flex;flex-direction:column;gap:var(--space-4);">
                            <div style="display:flex;gap:var(--space-3);align-items:center;">
                                <label class="form-label" style="margin-bottom:0;">Rating</label>
                                <select name="rating" class="form-control" style="max-width:100px;">
                                    @for($i = 5; $i >= 1; $i--)
                                        <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="comment">Komentar (opsional)</label>
                                <textarea id="comment" name="comment" rows="3" class="form-control">{{ old('comment') }}</textarea>
                            </div>
                            <button type="submit" class="btn btn-primary" style="align-self:flex-start;">Kirim Review</button>
                        </div>
                    </form>
                </div>
            @endif
        @endauth
    </section>

    <aside>
        <div class="card" style="margin-bottom:var(--space-5);">
            <h2 class="text-subtitle" style="font-size:0.9375rem;margin-bottom:var(--space-4);">Lokasi</h2>
            <div id="playground-map" style="width:100%;height:220px;border-radius:var(--radius-md);overflow:hidden;border:2px solid var(--color-border);"></div>
            <p class="text-caption" style="font-size:0.75rem;margin-top:var(--space-3);">Koordinat latitude/longitude dari owner.</p>
        </div>
        <div class="card card-elevated">
            <h2 class="text-subtitle" style="font-size:0.9375rem;margin-bottom:var(--space-4);">Booking</h2>
            @auth
                @if(auth()->user()->isCustomer())
                    <a href="{{ route('customer.playgrounds.book', $playground) }}" class="btn btn-primary" style="width:100%;">Pilih Tanggal & Jam</a>
                @else
                    <p class="text-caption" style="font-size:0.875rem;">Login sebagai customer untuk booking.</p>
                @endif
            @else
                <a href="{{ route('login') }}" class="btn btn-primary" style="width:100%;">Login untuk Booking</a>
            @endauth
        </div>
    </aside>
</div>

@endsection

@push('head')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
@endpush

@push('scripts')
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const container = document.getElementById('playground-map');
        if (container) {
            const lat = {{ $playground->latitude ?? 'null' }};
            const lng = {{ $playground->longitude ?? 'null' }};
            const map = L.map('playground-map').setView([lat || -2.5489, lng || 118.0149], lat && lng ? 14 : 5);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 19, attribution: '&copy; OpenStreetMap contributors' }).addTo(map);
            if (lat && lng) {
                const marker = L.marker([lat, lng]).addTo(map);
                marker.bindPopup(`<strong>{{ $playground->name }}</strong><br>{{ $playground->address }}`);
            }
        }
    </script>
@endpush
