@extends('layouts.app')

@section('content')
<div class="card card-elevated">
    <h1 class="text-title" style="margin-bottom:var(--space-2);">Dashboard Superadmin</h1>
    <p class="text-caption" style="font-size:0.9375rem;margin-bottom:var(--space-6);">
        Anda login sebagai <strong>Superadmin</strong>. Kelola playground seperti Owner, tanpa akses Pengaturan Pembayaran.
    </p>
    <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:var(--space-3);">
            <li><a href="{{ route('owner.playgrounds.index') }}" class="link-primary">Playground Saya</a> — Kelola playground</li>
        <li><a href="{{ route('owner.bookings.index') }}" class="link-primary">Booking Masuk</a> — Konfirmasi booking</li>
        <li><a href="{{ route('superadmin.activity-logs.index') }}" class="link-primary">Log Aktivitas</a> — Riwayat aksi</li>
        <li><a href="{{ route('superadmin.playgrounds.trashed') }}" class="link-primary">Playground Terhapus</a> — Pulihkan data</li>
    </ul>
</div>
@endsection
