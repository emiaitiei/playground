@extends('layouts.app')

@section('content')
    <div style="max-width:640px;margin:0 auto;">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.5rem;">Soft Delete</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1.5rem;">
            Kelola seluruh data yang di-soft delete dari satu tempat. Pilih kategori di bawah.
        </p>

        <div style="display:grid;gap:1rem;">
            <a href="{{ route('superadmin.playgrounds.trashed') }}" class="card" style="display:block;text-decoration:none;color:inherit;padding:1.25rem;">
                <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:0.25rem;">Soft Delete Playground</h2>
                <p style="font-size:0.85rem;color:#6b7280;margin:0;">Lihat dan pulihkan playground yang dihapus oleh Superadmin.</p>
            </a>
            <a href="{{ route('superadmin.users.trashed') }}" class="card" style="display:block;text-decoration:none;color:inherit;padding:1.25rem;">
                <h2 style="font-size:1.1rem;font-weight:600;margin-bottom:0.25rem;">Soft Delete User</h2>
                <p style="font-size:0.85rem;color:#6b7280;margin:0;">Lihat dan pulihkan user yang dihapus oleh Superadmin.</p>
            </a>
        </div>

        <div style="margin-top:1rem;">
            <a href="{{ route('playgrounds.index') }}" class="btn btn-outline">Kembali ke Daftar Playground</a>
        </div>
    </div>
@endsection
