@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Kelola User</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Ubah role user sesuai kebutuhan.</p>
        </div>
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
                        <td style="text-transform:capitalize;">{{ $user->role }}</td>
                        <td style="text-align:right;">
                            <form method="POST" action="{{ route('admin.users.update-role', $user) }}" style="display:flex;gap:0.25rem;justify-content:flex-end;">
                                @csrf
                                @method('PUT')
                                <select name="role" class="form-control" style="max-width:150px;font-size:0.8rem;padding:0.25rem 0.5rem;">
                                    @foreach(['customer','owner','admin'] as $role)
                                        <option value="{{ $role }}" {{ $user->role === $role ? 'selected' : '' }}>
                                            {{ ucfirst($role) }}
                                        </option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-primary" style="font-size:0.8rem;">Simpan</button>
                            </form>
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
@endsection

