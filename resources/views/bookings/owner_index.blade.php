@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Booking Masuk</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Daftar booking untuk playground yang Anda kelola. Verifikasi bukti pembayaran lalu Konfirmasi atau Reject.</p>
        </div>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Detail Booking</th>
                    <th>Customer</th>
                    <th>Tanggal & Jam</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Metode / Status Bayar</th>
                    <th>Bukti</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <strong>{{ $booking->playground->name }}</strong>
                            <div style="font-size:0.8rem;color:#6b7280;">{{ $booking->playground->address }}</div>
                        </td>
                        <td>
                            {{ $booking->user->name }}
                            <div style="font-size:0.8rem;color:#6b7280;">{{ $booking->user->email }}</div>
                        </td>
                        <td style="font-size:0.85rem;">
                            {{ $booking->booking_date->format('d/m/Y') }}<br>
                            {{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}
                        </td>
                        <td>Rp {{ number_format($booking->total_price,0,',','.') }}</td>
                        <td>
                            @php
                                $statusColors = [
                                    'pending' => '#f97316',
                                    'confirmed' => '#16a34a',
                                    'canceled' => '#dc2626',
                                ];
                            @endphp
                            <span class="badge" style="background-color:#f3f4f6;color:{{ $statusColors[$booking->status] ?? '#111827' }};text-transform:capitalize;">
                                {{ str_replace('_', ' ', $booking->status) }}
                            </span>
                        </td>
                        <td style="font-size:0.8rem;">
                            @if($booking->payment_method)
                                @switch($booking->payment_method)
                                    @case(\App\Models\Booking::PAYMENT_METHOD_BANK)
                                        Transfer Bank
                                        @break
                                    @case(\App\Models\Booking::PAYMENT_METHOD_QRIS)
                                        QRIS
                                        @break
                                    @case(\App\Models\Booking::PAYMENT_METHOD_EWALLET)
                                        E-Wallet
                                        @break
                                    @default
                                        {{ $booking->payment_method }}
                                @endswitch
                                <br>
                                <span style="color:{{ $booking->payment_status === 'paid' ? '#16a34a' : ($booking->payment_status === 'waiting_confirmation' ? '#eab308' : ($booking->payment_status === 'rejected' ? '#dc2626' : '#6b7280')) }};">
                                    {{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}
                                </span>
                            @else
                                <span style="color:#9ca3af;">Belum pilih metode</span>
                            @endif
                        </td>
                        <td>
                            @if($booking->payment_proof_path)
                                <a href="{{ Storage::url($booking->payment_proof_path) }}" target="_blank" rel="noopener" style="font-size:0.8rem;">Lihat bukti</a>
                            @else
                                <span style="font-size:0.8rem;color:#9ca3af;">—</span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            @if($booking->payment_status === 'waiting_confirmation')
                                <form method="POST" action="{{ route('owner.bookings.update-status', $booking) }}" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="payment_status" value="paid" />
                                    <input type="hidden" name="status" value="confirmed" />
                                    <button type="submit" class="btn btn-primary" style="font-size:0.8rem;">Konfirmasi</button>
                                </form>
                                <button type="button" class="btn btn-danger" style="font-size:0.8rem;" data-reject-url="{{ route('owner.bookings.reject-payment', $booking) }}" data-reject-trigger>
                                    Reject Pembayaran
                                </button>
                            @else
                                <form method="POST" action="{{ route('owner.bookings.update-status', $booking) }}" style="display:inline;">
                                    @csrf
                                    @method('PUT')
                                    <select name="status" class="form-control" style="max-width:120px;font-size:0.8rem;padding:0.25rem 0.5rem;display:inline-block;vertical-align:middle;">
                                        @foreach(['pending','confirmed','canceled'] as $s)
                                            <option value="{{ $s }}" {{ $booking->status === $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                                        @endforeach
                                    </select>
                                    <button type="submit" class="btn btn-outline" style="font-size:0.8rem;">Update</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="font-size:0.85rem;color:#6b7280;">Belum ada booking masuk.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $bookings->links() }}
        </div>
    </div>

    {{-- Modal Reject: wajib isi alasan --}}
    <div id="reject-modal" style="display:none;position:fixed;inset:0;background:rgba(0,0,0,0.5);z-index:50;align-items:center;justify-content:center;padding:1rem;">
        <div class="card" style="max-width:420px;width:100%;">
            <h3 style="font-size:1.1rem;font-weight:600;margin-bottom:0.5rem;">Tolak Pembayaran</h3>
            <p style="font-size:0.85rem;color:#6b7280;margin-bottom:1rem;">Alasan penolakan wajib diisi agar customer mengetahui penyebab ditolak.</p>
            <form id="reject-form" method="POST" action="">
                @csrf
                <div style="margin-bottom:1rem;">
                    <label class="form-label" for="rejection_reason">Alasan penolakan</label>
                    <textarea id="rejection_reason" name="rejection_reason" rows="3" class="form-control" placeholder="Contoh: Nominal kurang, Bukti tidak jelas, Salah metode" required maxlength="500"></textarea>
                    @error('rejection_reason')
                        <div class="form-error">{{ $message }}</div>
                    @enderror
                </div>
                <div style="display:flex;justify-content:flex-end;gap:0.5rem;">
                    <button type="button" id="reject-modal-cancel" class="btn btn-outline">Batal</button>
                    <button type="submit" class="btn btn-danger">Simpan & Tolak Pembayaran</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('reject-modal');
    const form = document.getElementById('reject-form');
    const reasonInput = document.getElementById('rejection_reason');
    const cancelBtn = document.getElementById('reject-modal-cancel');

    document.querySelectorAll('[data-reject-trigger]').forEach(function(btn) {
        btn.addEventListener('click', function() {
            form.action = this.getAttribute('data-reject-url');
            reasonInput.value = '';
            modal.style.display = 'flex';
        });
    });

    cancelBtn.addEventListener('click', function() {
        modal.style.display = 'none';
    });

    modal.addEventListener('click', function(e) {
        if (e.target === modal) modal.style.display = 'none';
    });
});
</script>
@endpush
