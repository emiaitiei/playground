@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Booking Saya</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Daftar semua booking playground yang Anda buat.</p>
        </div>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Playground</th>
                    <th>Tanggal</th>
                    <th>Jam</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Pembayaran</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse($bookings as $booking)
                    <tr>
                        <td>
                            <a href="{{ route('playgrounds.show', $booking->playground) }}" class="link-primary">
                                {{ $booking->playground->name }}
                            </a>
                        </td>
                        <td>{{ $booking->booking_date->format('d/m/Y') }}</td>
                        <td>{{ \Illuminate\Support\Str::of($booking->start_time)->limit(5,'') }} - {{ \Illuminate\Support\Str::of($booking->end_time)->limit(5,'') }}</td>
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
                        <td>
                            @if(!$booking->payment_method)
                                <span style="font-size:0.8rem;color:#9ca3af;">Belum dipilih</span>
                            @else
                                <span style="font-size:0.8rem;">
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
                                    <br><span style="color:{{ $booking->payment_status === 'rejected' ? '#dc2626' : '#6b7280' }};">{{ str_replace('_', ' ', $booking->payment_status ?? 'pending') }}</span>
                                    @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED && $booking->payment_rejected_reason)
                                        <div style="font-size:0.75rem;color:#b91c1c;margin-top:0.25rem;">Alasan: {{ $booking->payment_rejected_reason }}</div>
                                    @endif
                                </span>
                            @endif
                        </td>
                        <td style="text-align:right;white-space:nowrap;">
                            @if(!in_array($booking->status, [\App\Models\Booking::STATUS_CANCELED, \App\Models\Booking::STATUS_CONFIRMED], true))
                                <a href="{{ route('customer.bookings.payment', $booking) }}" class="btn btn-outline" style="font-size:0.8rem;">
                                    @if($booking->payment_status === \App\Models\Booking::PAYMENT_STATUS_REJECTED)
                                        Bayar ulang
                                    @else
                                        {{ $booking->payment_method ? 'Lihat / Upload Bukti' : 'Pilih Metode Pembayaran' }}
                                    @endif
                                </a>
                            @endif

                            @if($booking->status !== \App\Models\Booking::STATUS_CANCELED)
                                <form method="POST" action="{{ route('customer.bookings.cancel', $booking) }}" style="display:inline;" onsubmit="return confirm('Batalkan booking ini?');">
                                    @csrf
                                    <button type="submit" class="btn btn-danger" style="font-size:0.8rem;">Batalkan</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="font-size:0.85rem;color:#6b7280;">Belum ada booking.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div style="margin-top:0.75rem;">
            {{ $bookings->links() }}
        </div>
    </div>
@endsection

