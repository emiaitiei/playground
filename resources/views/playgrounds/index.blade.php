@extends('layouts.app')

@section('content')
<div>
    <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:var(--space-4);margin-bottom:var(--space-6);flex-wrap:wrap;">
        <div>
            <h1 class="text-title" style="margin-bottom:var(--space-2);">Semua Playground</h1>
            <p class="text-caption" style="font-size:0.9375rem;">Daftar playground yang tersedia di sistem.</p>
        </div>
    </div>

    <div class="card">
        <div style="overflow-x:auto;">
            <table class="table">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama</th>
                        <th>Alamat</th>
                        <th>Harga / Jam</th>
                        <th>Jam Operasional</th>
                        <th>Rating</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($playgrounds as $playground)
                        <tr>
                            <td>@include('playgrounds._thumbnail', ['playground' => $playground])</td>
                            <td style="font-weight:600;">{{ $playground->name }}</td>
                            <td class="text-caption" style="font-size:0.8125rem;">{{ $playground->address }}</td>
                            <td>Rp {{ number_format($playground->price_per_hour,0,',','.') }}</td>
                            <td>{{ \Illuminate\Support\Str::of($playground->open_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($playground->close_time)->limit(5,'') }}</td>
                            <td>
                                @if($playground->avg_rating)
                                    ⭐ {{ number_format($playground->avg_rating,1) }}
                                @else
                                    <span class="text-caption" style="font-size:0.8125rem;">—</span>
                                @endif
                            </td>
                            <td style="text-align:right;">
                                <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-outline" style="padding:0.4rem 1rem;font-size:0.8125rem;">Detail</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-caption" style="padding:var(--space-8);text-align:center;">Belum ada playground.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div style="margin-top:var(--space-5);">
            {{ $playgrounds->links() }}
        </div>
    </div>
</div>
@endsection
