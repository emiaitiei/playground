@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Soft Delete User</h1>
            <p style="font-size:0.9rem;color:#6b7280;">User yang di-soft delete oleh Superadmin. Anda dapat memulihkannya.</p>
        </div>
        <a href="{{ route('superadmin.soft-delete.index') }}" class="btn btn-outline">Kembali ke Soft Delete</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Dihapus pada</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge">{{ $user->role }}</span></td>
                        <td style="font-size:0.8rem;">{{ $user->deleted_at?->format('d/m/Y H:i') }}</td>
                        <td style="white-space:nowrap;">
                            <form method="POST" action="{{ route('superadmin.users.restore', $user->id) }}" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-primary" style="font-size:0.8rem;">Pulihkan</button>
                            </form>
                            <form method="POST" action="{{ route('superadmin.users.force-destroy', $user->id) }}" style="display:inline;" onsubmit="return confirm('Hapus permanen user ini? Data tidak dapat dikembalikan.');">
                                @csrf
                                <button type="submit" class="btn btn-danger" style="font-size:0.8rem;">Hapus Permanen</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="font-size:0.85rem;color:#6b7280;">Tidak ada user terhapus.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:0.75rem;">
            {{ $users->links() }}
        </div>
    </div>
@endsection
