@extends('layouts.app')

@section('content')
    <div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-bottom:1rem;">
        <div>
            <h1 style="font-size:1.4rem;font-weight:600;margin-bottom:0.25rem;">Log Aktivitas</h1>
            <p style="font-size:0.9rem;color:#6b7280;">Riwayat aktivitas penting yang dilakukan Superadmin.</p>
        </div>
        <a href="{{ route('playgrounds.index') }}" class="btn btn-outline">Daftar Playground</a>
    </div>

    <div class="card">
        <table class="table">
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>User</th>
                    <th>Role</th>
                    <th>Aksi</th>
                    <th>Deskripsi</th>
                    <th>Data</th>
                </tr>
            </thead>
            <tbody>
                @forelse($logs as $log)
                    <tr>
                        <td style="font-size:0.8rem;white-space:nowrap;">{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->user->name ?? '—' }}</td>
                        <td><span class="badge">{{ $log->role }}</span></td>
                        <td style="font-size:0.85rem;">{{ $log->action }}</td>
                        <td style="font-size:0.85rem;">{{ $log->description ?? '—' }}</td>
                        <td style="font-size:0.75rem;max-width:200px;">
                            @if($log->new_values || $log->old_values)
                                @if($log->old_values)
                                    <span style="color:#6b7280;">Lama: {{ json_encode($log->old_values) }}</span>
                                @endif
                                @if($log->new_values)
                                    <br><span style="color:#166534;">Baru: {{ json_encode($log->new_values) }}</span>
                                @endif
                            @else
                                —
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="font-size:0.85rem;color:#6b7280;">Belum ada log aktivitas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="margin-top:0.75rem;">
            {{ $logs->links() }}
        </div>
    </div>
@endsection
