@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Soft Delete Playground</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Playground yang dihapus oleh Owner atau Superadmin. Pulihkan atau hapus permanen.</p>
        </div>
        <a href="{{ route('superadmin.soft-delete.index') }}" class="btn btn-outline">Kembali ke Soft Delete</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Alamat</th>
                    <th>Owner</th>
                    <th>Harga / Jam</th>
                    <th>Dihapus pada</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($playgrounds as $playground)
                    <tr>
                        <td>{{ $playground->name }}</td>
                        <td style="font-size:0.8rem;color:#6b7280;">{{ Str::limit($playground->address, 40) }}</td>
                        <td>{{ $playground->owner->name ?? '—' }}</td>
                        <td>Rp {{ number_format($playground->price_per_hour, 0, ',', '.') }}</td>
                        <td style="font-size:0.8rem;">{{ $playground->deleted_at?->format('d/m/Y H:i') }}</td>
                        <td style="white-space:nowrap;">
                            <form method="POST" action="{{ route('superadmin.playgrounds.restore', $playground->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="font-size:0.8rem;">Pulihkan</button>
                            </form>
                            <form method="POST" action="{{ route('superadmin.playgrounds.force-destroy', $playground->id) }}" style="display:inline;" onsubmit="return confirm('Hapus permanen playground ini? Data tidak dapat dikembalikan.');">
                                @csrf
                                <button type="submit" class="btn btn-danger" style="font-size:0.8rem;">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="font-size:0.85rem;color:#6b7280;">Tidak ada data terhapus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:0.75rem;">
            {{ $playgrounds->links() }}
        </div>
    </div>
@endsection
