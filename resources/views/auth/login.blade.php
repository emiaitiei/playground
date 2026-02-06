@extends('layouts.app')

@section('content')
<div class="auth-page" style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:var(--space-8) var(--space-4);">
    <div style="width:100%;max-width:420px;">
        <div style="text-align:center;margin-bottom:var(--space-8);">
            <h1 class="text-display" style="margin-bottom:var(--space-2);">Masuk</h1>
            <p class="text-caption" style="font-size:0.875rem;max-width:320px;margin:0 auto;">
                Masuk untuk mulai melakukan booking playground favorit Anda.
            </p>
        </div>

        <div class="card card-elevated" style="padding:var(--space-8);box-shadow:0 16px 48px rgba(0,0,0,0.08);">
            <form method="POST" action="{{ route('login.post') }}">
                @csrf
                <div style="display:flex;flex-direction:column;gap:var(--space-5);">
                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus placeholder="nama@email.com" />
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="password">Password</label>
                        <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••" />
                        @error('password')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <label style="display:flex;align-items:center;gap:var(--space-2);font-size:0.875rem;font-weight:500;cursor:pointer;">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} />
                        <span>Ingat saya</span>
                    </label>

                    <button type="submit" class="btn btn-primary" style="width:100%;padding:0.75rem 1.5rem;font-size:0.9375rem;margin-top:var(--space-2);">
                        Masuk
                    </button>
                </div>
            </form>
        </div>

        <p style="margin-top:var(--space-6);font-size:0.875rem;text-align:center;color:var(--color-muted);">
            Belum punya akun?
            <a href="{{ route('register') }}" class="link-primary">Daftar sekarang</a>
        </p>
    </div>
</div>
@endsection
