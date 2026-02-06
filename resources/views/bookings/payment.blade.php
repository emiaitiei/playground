@extends('layouts.app')

@section('content')
    <div style="max-width:720px;margin:0 auto;">
        <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Pilih Metode Pembayaran</h1>
        <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
            Pilih metode pembayaran untuk booking berikut. Unggah bukti pembayaran (screenshot transfer/QRIS) agar owner dapat mengonfirmasi.
        </p>

        <div class="card" style="margin-bottom:1rem;">
            <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.25rem;">Ringkasan Booking</h2>
            <p style="font-size:0.85rem;color:#4b5563;margin-bottom:0.25rem;">
                Playground: <a href="{{ route('playgrounds.show', $booking->playground) }}" class="link-primary">{{ $booking->playground->name }}</a>
            </p>
            <p style="font-size:0.85rem;color:#4b5563;margin-bottom:0;">
                Tanggal: {{ $booking->booking_date->format('d/m/Y') }}<br>
                Jam: {{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}<br>
                Total: <strong>Rp {{ number_format($booking->total_price,0,',','.') }}</strong><br>
                Status: <strong>{{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}</strong>
            </p>
        </div>

        @if(!$booking->payment_method)
            <form method="POST" action="{{ route('customer.bookings.payment.store', $booking) }}" class="card">
                @csrf
                <div style="margin-bottom:1rem;">
                    <span class="form-label">Pilih Metode Pembayaran</span>
                    <div style="display:flex;flex-direction:column;gap:0.5rem;font-size:0.9rem;margin-top:0.25rem;">
                        @if($ownerPayment->hasQris())
                            <label style="display:flex;align-items:center;gap:0.4rem;">
                                <input type="radio" name="payment_method" value="qris" {{ old('payment_method') === 'qris' ? 'checked' : '' }}>
                                <span>QRIS</span>
                            </label>
                        @endif
                        @if($ownerPayment->hasBank())
                            <label style="display:flex;align-items:center;gap:0.4rem;">
                                <input type="radio" name="payment_method" value="bank" {{ old('payment_method') === 'bank' ? 'checked' : '' }}>
                                <span>Transfer Bank</span>
                            </label>
                        @endif
                        @if($ownerPayment->hasEwallet())
                            <label style="display:flex;align-items:center;gap:0.4rem;">
                                <input type="radio" name="payment_method" value="ewallet" {{ old('payment_method') === 'ewallet' ? 'checked' : '' }}>
                                <span>E-Wallet (OVO, Dana, GoPay, ShopeePay)</span>
                            </label>
                        @endif
                    </div>
                    @error('payment_method')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline">Kembali ke Booking Saya</a>
                    <button type="submit" class="btn btn-primary">Lanjutkan & Lihat Instruksi Pembayaran</button>
                </div>
            </form>
        @elseif($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_WAITING_CONFIRMATION && $booking->payment_proof_path)
            <div class="card">
                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Menunggu Konfirmasi Owner</h2>
                <p style="font-size:0.9rem;color:#6b7280;margin-bottom:1rem;">
                    Bukti pembayaran Anda telah diunggah. Owner akan memverifikasi dan mengonfirmasi. Anda akan melihat status terbaru di halaman Booking Saya.
                </p>
                <p style="font-size:0.85rem;margin-bottom:0.5rem;">Bukti yang diunggah:</p>
                <img src="{{ Storage::url($booking->payment_proof_path) }}" alt="Bukti pembayaran" style="max-width:280px;height:auto;border:1px solid var(--color-border);border-radius:0.5rem;" />
                <div style="margin-top:1rem;padding-top:1rem;border-top:1px solid var(--color-border);">
                    <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline">Ke Booking Saya</a>
                </div>
            </div>
        @else
            {{-- Metode sudah dipilih, wajib unggah bukti (termasuk jika status rejected - bayar ulang) --}}
            <div class="card" style="margin-bottom:1rem;">
                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Instruksi Pembayaran</h2>
                @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED && $booking->payment_rejected_reason)
                    <div style="padding:0.75rem 1rem;background:#fef2f2;border:1px solid #fecaca;border-radius:0.5rem;margin-bottom:1rem;">
                        <p style="font-size:0.85rem;font-weight:600;color:#b91c1c;margin-bottom:0.25rem;">Pembayaran sebelumnya ditolak</p>
                        <p style="font-size:0.85rem;color:#991b1b;margin:0;">Alasan: {{ $booking->payment_rejected_reason }}</p>
                        <p style="font-size:0.8rem;color:#991b1b;margin-top:0.5rem;">Silakan lakukan pembayaran ulang dan unggah bukti baru di bawah.</p>
                    </div>
                @endif
                <p style="font-size:0.85rem;color:#6b7280;margin-bottom:1rem;">
                    Lakukan pembayaran sesuai metode di bawah. Setelah transfer/scan, <strong>unggah bukti pembayaran (wajib)</strong> agar status berubah menjadi menunggu konfirmasi.
                </p>

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_QRIS && $ownerPayment->qris_image)
                    <div style="margin-bottom:1rem;">
                        <p style="font-size:0.85rem;font-weight:500;margin-bottom:0.5rem;">Scan QRIS berikut:</p>
                        <img src="{{ Storage::url($ownerPayment->qris_image) }}" alt="QRIS" style="max-width:220px;height:auto;border:1px solid var(--color-border);border-radius:0.5rem;" />
                    </div>
                @endif

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_BANK)
                    <div style="margin-bottom:1rem;padding:0.75rem 1rem;background:var(--color-bg);border-radius:0.5rem;border:1px solid var(--color-border);">
                        <p style="font-size:0.85rem;font-weight:500;margin-bottom:0.25rem;">Transfer ke rekening berikut:</p>
                        <p style="font-size:0.9rem;margin:0;"><strong>Bank:</strong> {{ $ownerPayment->bank_name }}</p>
                        <p style="font-size:0.9rem;margin:0.25rem 0 0;"><strong>Nomor Rekening:</strong> {{ $ownerPayment->bank_account_number }}</p>
                        <p style="font-size:0.9rem;margin:0.25rem 0 0;"><strong>Atas Nama:</strong> {{ $ownerPayment->bank_account_holder }}</p>
                    </div>
                @endif

                @if($booking->payment_method === \App\Models\Booking::PAYMENT_METHOD_EWALLET && $ownerPayment->ewallet_phone)
                    <div style="padding:0.75rem 1rem;background:var(--color-bg);border-radius:0.5rem;border:1px solid var(--color-border);margin-bottom:1rem;">
                        <p style="font-size:0.85rem;font-weight:500;margin-bottom:0.25rem;">Nomor telepon untuk OVO, Dana, GoPay, ShopeePay:</p>
                        <p style="font-size:1.1rem;font-weight:600;margin:0;">{{ $ownerPayment->ewallet_phone }}</p>
                    </div>
                @endif
            </div>

            <div class="card">
                <h2 style="font-size:1rem;font-weight:600;margin-bottom:0.5rem;">Unggah Bukti Pembayaran (wajib)</h2>
                <p style="font-size:0.85rem;color:#6b7280;margin-bottom:1rem;">
                    Upload screenshot bukti transfer atau QRIS. Tanpa bukti, booking tidak akan masuk ke daftar konfirmasi owner.
                </p>
                <form method="POST" action="{{ route('customer.bookings.payment-proof.store', $booking) }}" enctype="multipart/form-data">
                    @csrf
                    <div style="margin-bottom:1rem;">
                        <label class="form-label" for="payment_proof">File gambar bukti pembayaran</label>
                        <input id="payment_proof" type="file" name="payment_proof" class="form-control" accept="image/jpeg,image/jpg,image/png,image/gif,image/webp" required />
                        <p style="font-size:0.75rem;color:#6b7280;margin-top:0.25rem;">Format: JPG, PNG, GIF, WebP. Maks. 5 MB.</p>
                        @error('payment_proof')
                            <div class="form-error">{{ $message }}</div>
                        @enderror
                    </div>
                    <div style="display:flex;justify-content:space-between;gap:0.5rem;">
                        <a href="{{ route('customer.bookings.index') }}" class="btn btn-outline">Kembali ke Booking Saya</a>
                        <button type="submit" class="btn btn-primary">Kirim Bukti & Menunggu Konfirmasi</button>
                    </div>
                </form>
            </div>
        @endif
    </div>
@endsection
