@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:var(--space-4);margin-bottom:var(--space-6);flex-wrap:wrap;">
        <div>
            <h1 class="text-title" style="margin-bottom:var(--space-2);">Playground Saya</h1>
            <p class="text-caption" style="font-size:0.9375rem;">Kelola playground yang Anda miliki.</p>
        </div>
        <a href="{{ route('owner.playgrounds.create') }}" class="btn btn-primary">Tambah Playground</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Gambar</th>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Harga / Jam</th>
                    <th>Booking</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($playgrounds as $playground)
                    <tr>
                        <td>@include('playgrounds._thumbnail', ['playground' => $playground])</td>
                        <td>{{ $playground->name }}</td>
                        <td class="text-caption" style="font-size:0.8125rem;">{{ $playground->address }}</td>
                        <td>Rp {{ number_format($playground->price_per_hour,0,',','.') }}</td>
                        <td>{{ $playground->bookings_count }}</td>
                        <td style="text-align:right;white-space:nowrap;">
                            <div style="display:inline-flex;gap:var(--space-2);flex-wrap:wrap;justify-content:flex-end;">
                                <a href="{{ route('playgrounds.show', $playground) }}" class="btn btn-outline" style="padding:0.4rem 0.75rem;font-size:0.8125rem;">Lihat</a>
                                <a href="{{ route('owner.playgrounds.edit', $playground) }}" class="btn btn-outline" style="padding:0.4rem 0.75rem;font-size:0.8125rem;">Edit</a>
                                <form method="POST" action="{{ route('owner.playgrounds.destroy', $playground) }}" onsubmit="return confirm('Hapus playground ini?');" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" style="padding:0.4rem 0.75rem;font-size:0.8125rem;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-caption" style="padding:var(--space-8);text-align:center;">Anda belum menambahkan playground.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection

