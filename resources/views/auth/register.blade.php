@extends('layouts.app')

@section('content')
<div class="auth-page" style="min-height:60vh;display:flex;align-items:center;justify-content:center;padding:var(--space-8) var(--space-4);">
    <div style="width:100%;max-width:480px;">
        <div style="text-align:center;margin-bottom:var(--space-8);">
            <h1 class="text-display" style="margin-bottom:var(--space-2);">Daftar Akun</h1>
            <p class="text-caption" style="font-size:0.875rem;max-width:360px;margin:0 auto;">
                Daftar gratis dan temukan playground terbaik di sekitar Anda.
            </p>
        </div>

        <div class="card card-elevated" style="padding:var(--space-8);box-shadow:0 16px 48px rgba(0,0,0,0.08);">
            <form method="POST" action="{{ route('register.post') }}">
                @csrf
                <div style="display:flex;flex-direction:column;gap:var(--space-5);">
                    <div>
                        <label class="form-label" for="name">Nama Lengkap</label>
                        <input id="name" type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="John Doe" />
                        @error('name')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@email.com" />
                        @error('email')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>

                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:var(--space-4);" class="register-password-grid">
                        <div>
                            <label class="form-label" for="password">Password</label>
                            <input id="password" type="password" name="password" class="form-control" required placeholder="••••••••" />
                            @error('password')
                                <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>
                        <div>
                            <label class="form-label" for="password_confirmation">Konfirmasi</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required placeholder="••••••••" />
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary" style="width:100%;padding:0.75rem 1.5rem;font-size:0.9375rem;margin-top:var(--space-2);">
                        Daftar
                    </button>
                </div>
            </form>
        </div>

        <p style="margin-top:var(--space-6);font-size:0.875rem;text-align:center;color:var(--color-muted);">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="link-primary">Masuk</a>
        </p>
    </div>
</div>
@endsection
