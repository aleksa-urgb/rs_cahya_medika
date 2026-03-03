@extends('layouts.app')
@section('title', 'Verifikasi Data')
@section('page-title', 'Verifikasi Data Indikator')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <div class="section-title">Antrian Verifikasi Data</div>
        <div class="section-sub">Data yang diajukan RS menunggu verifikasi Anda</div>
    </div>
    <span class="badge bg-warning text-dark fs-6">{{ $pending->total() }} menunggu</span>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>Rumah Sakit</th><th>Indikator</th><th>Periode</th><th>Numerator</th><th>Denominator</th><th>Nilai</th><th>Target</th><th>Capaian</th><th>Diajukan</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($pending as $d)
                    <tr>
                        <td>
                            <div style="font-weight:600;font-size:.8rem;">{{ $d->user->hospital_name }}</div>
                            <div style="font-size:.68rem;color:#8a94ae;">{{ $d->user->hospital_code }}</div>
                        </td>
                        <td>
                            <span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-weight:700;font-size:.65rem;">{{ $d->indicator->code }}</span>
                            <div style="font-size:.78rem;font-weight:600;">{{ $d->indicator->short_name }}</div>
                        </td>
                        <td style="font-size:.8rem;">{{ $d->period_label }}</td>
                        <td>{{ number_format($d->numerator) }}</td>
                        <td>{{ number_format($d->denominator) }}</td>
                        <td>
                            @php $cc=$d->indicator->getColorClass($d->value??0); @endphp
                            <strong class="{{ $cc==='success'?'text-success':($cc==='danger'?'text-danger':'text-warning') }}">
                                {{ $d->value !== null ? number_format($d->value,2).'%' : '–' }}
                            </strong>
                        </td>
                        <td><small class="text-muted">{{ $d->indicator->target_label }}</small></td>
                        <td>
                            @if($d->value !== null)
                                @if($d->indicator->meetsTarget($d->value))
                                    <span class="badge" style="background:rgba(6,214,160,.15);color:#059669;">✓ Tercapai</span>
                                @else
                                    <span class="badge" style="background:rgba(239,35,60,.12);color:#b91c1c;">✗ Belum</span>
                                @endif
                            @endif
                        </td>
                        <td style="font-size:.73rem;color:#8a94ae;">{{ $d->updated_at->diffForHumans() }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-xs btn-success" style="font-size:.7rem;padding:.2rem .5rem;"
                                    onclick="verifyData({{ $d->id }},'verify')">
                                    <i class="bi bi-check-lg"></i> Terima
                                </button>
                                <button class="btn btn-xs btn-danger" style="font-size:.7rem;padding:.2rem .5rem;"
                                    onclick="verifyData({{ $d->id }},'reject')">
                                    <i class="bi bi-x-lg"></i> Tolak
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" class="text-center text-muted py-5">
                        <i class="bi bi-check-circle fs-2 d-block mb-2 text-success"></i>
                        Tidak ada data yang menunggu verifikasi
                    </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $pending->links() }}</div>
    </div>
</div>

{{-- Verify Modal --}}
<div class="modal fade" id="verifyModal" tabindex="-1">
    <div class="modal-dialog modal-sm">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header border-0 pb-0">
                <h6 class="modal-title fw-bold" id="verifyModalTitle">Konfirmasi</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="verifyForm" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="action" id="verifyAction">
                    <div id="verifyMsg" class="mb-3" style="font-size:.83rem;"></div>
                    <div>
                        <label class="form-label">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control" rows="2" maxlength="500" placeholder="Alasan atau catatan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm" id="verifySubmitBtn">Konfirmasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function verifyData(id, action) {
    const form  = document.getElementById('verifyForm');
    const title = document.getElementById('verifyModalTitle');
    const msg   = document.getElementById('verifyMsg');
    const btn   = document.getElementById('verifySubmitBtn');
    form.action = '/superadmin/verifications/' + id;
    document.getElementById('verifyAction').value = action;
    if (action === 'verify') {
        title.textContent = 'Terima & Verifikasi Data';
        msg.innerHTML  = '<div class="alert alert-success py-2 mb-0">Data akan ditandai sebagai <strong>Terverifikasi</strong>.</div>';
        btn.className  = 'btn btn-sm btn-success';
        btn.textContent = 'Terima';
    } else {
        title.textContent = 'Tolak Data';
        msg.innerHTML  = '<div class="alert alert-danger py-2 mb-0">Data akan dikembalikan ke Admin RS. Harap isi alasan penolakan.</div>';
        btn.className  = 'btn btn-sm btn-danger';
        btn.textContent = 'Tolak';
    }
    new bootstrap.Modal(document.getElementById('verifyModal')).show();
}
</script>
@endpush
