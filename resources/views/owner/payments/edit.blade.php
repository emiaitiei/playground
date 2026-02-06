@extends('layouts.app')

@section('content')
    <div style="max-width:640px;margin:0 auto;">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Pengaturan Pembayaran</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Isi data pembayaran Anda. Minimal satu metode harus lengkap agar playground Anda dapat menerima booking.
        </p>

        <form method="POST" action="{{ route('owner.payments.update') }}" enctype="multipart/form-data" class="card">
            @csrf
            @method('PUT')

            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Transfer Bank</h2>
            <div style="display:flex;flex-direction:column;gap:0.75rem;margin-bottom:1.25rem;">
                <div>
                    <label class="form-label" for="bank_name">Nama Bank</label>
                    <input id="bank_name" type="text" name="bank_name" class="form-control" value="{{ old('bank_name', $payment->bank_name) }}" placeholder="Contoh: BCA, BRI, Mandiri" />
                    @error('bank_name')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="bank_account_number">Nomor Rekening</label>
                    <input id="bank_account_number" type="text" name="bank_account_number" class="form-control" value="{{ old('bank_account_number', $payment->bank_account_number) }}" placeholder="Hanya angka" />
                    @error('bank_account_number')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div>
                    <label class="form-label" for="bank_account_holder">Nama Pemilik Rekening</label>
                    <input id="bank_account_holder" type="text" name="bank_account_holder" class="form-control" value="{{ old('bank_account_holder', $payment->bank_account_holder) }}" />
                    @error('bank_account_holder')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">E-Wallet (OVO, Dana, GoPay, ShopeePay)</h2>
            <div style="margin-bottom:1.25rem;">
                <label class="form-label" for="ewallet_phone">Nomor Telepon untuk E-Wallet</label>
                <input id="ewallet_phone" type="text" name="ewallet_phone" class="form-control" value="{{ old('ewallet_phone', $payment->ewallet_phone) }}" placeholder="Contoh: 08123456789" />
                @error('ewallet_phone')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">QRIS</h2>
            <div style="margin-bottom:1rem;">
                <label class="form-label" for="qris_image">Upload Gambar QRIS</label>
                <input id="qris_image" type="file" name="qris_image" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" />
                <p style="font-size:0.75rem;color:#6b7280;margin-top:0.25rem;">Format: JPG, PNG, GIF, WebP. Maks. 2 MB.</p>
                @if($payment->qris_image ?? null)
                    <div style="margin-top:0.5rem;">
                        <p style="font-size:0.8rem;margin-bottom:0.25rem;">QRIS saat ini:</p>
                        <img src="{{ Storage::url($payment->qris_image) }}" alt="QRIS" style="max-width:180px;height:auto;border:1px solid var(--color-border);border-radius:0.5rem;" />
                    </div>
                @endif
                @error('qris_image')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                <a href="{{ route('owner.playgrounds.index') }}" class="btn btn-outline">Kembali</a>
                <button type="submit" class="btn btn-primary">Simpan Pengaturan Pembayaran</button>
            </div>
        </form>
    </div>
@endsection
