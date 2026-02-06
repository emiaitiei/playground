@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Manajemen User</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Tambah, edit, atau soft delete user. Hanya Superadmin.</p>
        </div>
        <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">Tambah User</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td><span class="badge">{{ $user->role }}</span></td>
                        <td style="text-align:right;white-space:nowrap;">
                            <a href="{{ route('superadmin.users.edit', $user) }}" class="btn btn-outline" style="font-size:0.8rem;">Edit</a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('superadmin.users.destroy', $user) }}" style="display:inline;" onsubmit="return confirm('Soft delete user ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" style="font-size:0.8rem;">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="font-size:0.85rem;color:#6b7280;">Belum ada user.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:0.75rem;">
            {{ $users->links() }}
        </div>
    </div>

    <div style="margin-top:1rem;">
        <a href="{{ route('superadmin.soft-delete.index') }}" class="btn btn-outline">Soft Delete</a>
        <a href="{{ route('playgrounds.index') }}" class="btn btn-outline">Daftar Playground</a>
    </div>
@endsection
