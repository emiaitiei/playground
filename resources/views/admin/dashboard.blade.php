@extends('layouts.app')

@section('content')
<div class="card card-elevated">
    <h1 class="text-title" style="margin-bottom:var(--space-2);">Admin Dashboard</h1>
    <p class="text-caption" style="font-size:0.9375rem;margin-bottom:var(--space-8);">Ringkasan data Playground Booking App.</p>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:var(--space-6);">
        <div class="card" style="border:2px dashed var(--color-border);background:var(--color-bg);">
            <div class="text-caption" style="font-size:0.6875rem;margin-bottom:var(--space-2);">Total User</div>
            <div style="font-size:2rem;font-weight:800;letter-spacing:-0.02em;">{{ $usersCount }}</div>
        </div>
        <div class="card" style="border:2px dashed var(--color-border);background:var(--color-bg);">
            <div class="text-caption" style="font-size:0.6875rem;margin-bottom:var(--space-2);">Total Playground</div>
            <div style="font-size:2rem;font-weight:800;letter-spacing:-0.02em;">{{ $playgroundsCount }}</div>
        </div>
        <div class="card" style="border:2px dashed var(--color-border);background:var(--color-bg);">
            <div class="text-caption" style="font-size:0.6875rem;margin-bottom:var(--space-2);">Total Booking</div>
            <div style="font-size:2rem;font-weight:800;letter-spacing:-0.02em;">{{ $bookingsCount }}</div>
        </div>
    </div>
</div>
@endsection

