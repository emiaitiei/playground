@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Kelola Playground</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Lihat semua playground yang terdaftar.</p>
        </div>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Owner</th>
                    <th>Alamat</th>
                    <th>Harga / Jam</th>
                </tr>
            </thead>
            <tbody>
                @forelse($playgrounds as $playground)
                    <tr>
                        <td>{{ $playground->name }}</td>
                        <td>{{ $playground->owner?->name ?? '-' }}</td>
                        <td style="font-size:0.8rem;color:#6b7280;">{{ $playground->address }}</td>
                        <td>Rp {{ number_format($playground->price_per_hour,0,',','.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="font-size:0.85rem;color:#6b7280;">Belum ada playground.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection

