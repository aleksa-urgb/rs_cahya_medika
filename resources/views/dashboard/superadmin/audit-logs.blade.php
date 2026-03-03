@extends('layouts.app')
@section('title', 'Audit Log')
@section('page-title', 'Audit Log Aktivitas Sistem')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><div class="section-title">Audit Log</div><div class="section-sub">Rekam jejak semua aktivitas pengguna dalam sistem</div></div>
</div>
<div class="card mb-3">
    <div class="card-body py-2">
        <form class="row g-2" method="GET">
            <div class="col-12 col-md-3">
                <select name="user_id" class="form-select form-select-sm">
                    <option value="">Semua Pengguna</option>
                    @foreach($users as $u)<option value="{{ $u->id }}" {{ request('user_id')==$u->id?'selected':'' }}>{{ $u->name }}</option>@endforeach
                </select>
            </div>
            <div class="col-12 col-md-2">
                <input type="text" name="action" class="form-control form-control-sm" placeholder="Filter aksi..." value="{{ request('action') }}">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_from" class="form-control form-control-sm" value="{{ request('date_from') }}">
            </div>
            <div class="col-6 col-md-2">
                <input type="date" name="date_to" class="form-control form-control-sm" value="{{ request('date_to') }}">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button>
                <a href="{{ route('superadmin.audit-logs') }}" class="btn btn-sm btn-outline-secondary ms-1">Reset</a>
            </div>
        </form>
    </div>
</div>
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Waktu</th><th>Pengguna</th><th>Aksi</th><th>Model</th><th>IP Address</th><th>Detail</th></tr></thead>
                <tbody>
                    @forelse($logs as $log)
                    <tr>
                        <td style="font-size:.72rem;white-space:nowrap;color:#6b7898;">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>
                            @if($log->user)
                            <div style="font-weight:600;font-size:.78rem;">{{ $log->user->name }}</div>
                            <div style="font-size:.67rem;color:#8a94ae;">{{ $log->user->role }}</div>
                            @else <span class="text-muted" style="font-size:.75rem;">System</span> @endif
                        </td>
                        <td>
                            @php
                                $color = match(true) {
                                    str_contains($log->action,'LOGIN')    => 'bg-info text-white',
                                    str_contains($log->action,'LOGOUT')   => 'bg-secondary text-white',
                                    str_contains($log->action,'CREATE')   => 'bg-success text-white',
                                    str_contains($log->action,'UPDATE')   => 'bg-warning text-dark',
                                    str_contains($log->action,'DELETE')   => 'bg-danger text-white',
                                    str_contains($log->action,'VERIFY')   => 'bg-primary text-white',
                                    str_contains($log->action,'REJECT')   => 'bg-danger text-white',
                                    str_contains($log->action,'SUBMIT')   => 'bg-info text-white',
                                    str_contains($log->action,'UNAUTHORIZED') => 'bg-danger text-white',
                                    default => 'bg-light text-dark',
                                };
                            @endphp
                            <span class="badge {{ $color }}" style="font-size:.65rem;">{{ str_replace('_',' ',$log->action) }}</span>
                        </td>
                        <td style="font-size:.73rem;">{{ $log->model_type ? class_basename($log->model_type).' #'.$log->model_id : '–' }}</td>
                        <td style="font-size:.72rem;font-family:monospace;">{{ $log->ip_address }}</td>
                        <td>
                            @if($log->new_values)
                            <button class="btn btn-xs btn-outline-secondary" style="font-size:.65rem;padding:.1rem .4rem;"
                                data-bs-toggle="tooltip" title="{{ json_encode($log->new_values) }}">
                                <i class="bi bi-eye"></i>
                            </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada log ditemukan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $logs->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(el=>new bootstrap.Tooltip(el));</script>
@endpush
