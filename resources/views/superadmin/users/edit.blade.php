@extends('layouts.app')

@section('content')
    <div style="max-width:480px;margin:0 auto;">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.5rem;">Edit User</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">Hanya Superadmin yang dapat mengedit user.</p>

        <form method="POST" action="{{ route('superadmin.users.update', $user) }}" class="card">
            @csrf
            @method('PUT')
            <div style="display:flex;flex-direction:column;gap:0.75rem;">
                <div>
                    <label class="form-label" for="name">Nama</label>
                    <input id="name" type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required />
                    @error('name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="email">Email</label>
                    <input id="email" type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required />
                    @error('email')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="password">Password (kosongkan jika tidak diubah)</label>
                    <input id="password" type="password" name="password" class="form-control" />
                    @error('password')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" />
                </div>
                <div>
                    <label class="form-label" for="role">Role</label>
                    @php
                        $currentRole = old('role', in_array($user->role, \App\Models\User::ROLE_OPTIONS) ? $user->role : \App\Models\User::ROLE_OPTIONS[0]);
                    @endphp
                    <select id="role" name="role" class="form-control" required>
                        @foreach(\App\Models\User::ROLE_OPTIONS as $roleValue)
                            <option value="{{ $roleValue }}" {{ $currentRole === $roleValue ? 'selected' : '' }}>{{ ucfirst($roleValue) }}</option>
                        @endforeach
                    </select>
                    @error('role')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div style="margin-top:1rem;display:flex;gap:0.5rem;">
                <a href="{{ route('superadmin.users.index') }}" class="btn btn-outline">Batal</a>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
@endsection
