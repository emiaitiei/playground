@extends('layouts.app')

@section('content')
<div class="card card-elevated" style="max-width:640px;">
    <h1 class="text-title" style="margin-bottom:var(--space-2);">Dashboard</h1>
    <p class="text-caption" style="font-size:0.9375rem;margin-bottom:var(--space-6);">
        Selamat datang kembali di Playground Booking App.
    </p>

    @if(auth()->user()->isCustomer())
        <p class="text-body" style="line-height:1.7;">
            Anda login sebagai <strong>customer</strong>. Mulai dengan mencari playground di
            <a href="{{ route('home') }}" class="link-primary">beranda</a> atau kelola
            <a href="{{ route('customer.bookings.index') }}" class="link-primary">booking Anda</a>.
        </p>
    @elseif(auth()->user()->isOwner())
        <p class="text-body" style="line-height:1.7;">
            Anda login sebagai <strong>owner playground</strong>. Kelola
            <a href="{{ route('owner.playgrounds.index') }}" class="link-primary">playground milik Anda</a>
            dan pantau
            <a href="{{ route('owner.bookings.index') }}" class="link-primary">booking yang masuk</a>.
        </p>
    @elseif(auth()->user()->isSuperadmin())
        <p class="text-body" style="line-height:1.7;">
            Anda login sebagai <strong>Superadmin</strong>. Buka
            <a href="{{ route('superadmin.dashboard') }}" class="link-primary">dashboard Superadmin</a>
            untuk mengelola playground, log aktivitas, dan data terhapus.
        </p>
    @elseif(auth()->user()->isAdmin())
        <p class="text-body" style="line-height:1.7;">
            Anda login sebagai <strong>admin</strong>. Buka
            <a href="{{ route('admin.dashboard') }}" class="link-primary">dashboard admin</a>
            untuk mengelola user, playground, dan booking.
        </p>
    @endif
</div>
@endsection
