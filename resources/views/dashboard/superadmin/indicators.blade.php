@extends('layouts.app')
@section('title', 'Kelola Indikator')
@section('page-title', 'Kelola 13 Indikator Mutu Nasional')
@section('content')
<div class="section-title mb-1">Manajemen Indikator Mutu</div>
<div class="section-sub mb-4">Ubah target capaian dan informasi indikator</div>

<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Kode</th><th>Nama Indikator</th><th>Formula</th><th>Target Saat Ini</th><th>Operator</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($indicators as $ind)
                    <tr>
                        <td>{{ $ind->sort_order }}</td>
                        <td><span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-weight:700;">{{ $ind->code }}</span></td>
                        <td style="max-width:200px;">
                            <strong style="font-size:.8rem;">{{ $ind->short_name }}</strong>
                            <div style="font-size:.68rem;color:#8a94ae;line-height:1.3;max-width:200px;" class="text-truncate">{{ $ind->description }}</div>
                        </td>
                        <td style="font-size:.73rem;max-width:150px;color:#4a5568;">{{ Str::limit($ind->formula, 80) }}</td>
                        <td><span class="badge bg-primary">{{ $ind->target_label }}</span></td>
                        <td><code style="font-size:.75rem;">{{ $ind->target_operator }}</code></td>
                        <td><span class="badge bg-light text-dark" style="font-size:.65rem;">{{ $ind->category }}</span></td>
                        <td>
                            @if($ind->is_active)<span class="badge" style="background:rgba(6,214,160,.15);color:#059669;font-size:.65rem;">Aktif</span>
                            @else<span class="badge bg-light text-muted font-size:.65rem;">Nonaktif</span>@endif
                        </td>
                        <td>
                            <button class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.2rem .5rem;"
                                onclick="openEditTarget({{ $ind->id }},'{{ $ind->code }}','{{ $ind->short_name }}',{{ $ind->target_value }},'{{ $ind->target_operator }}','{{ $ind->target_label }}')">
                                <i class="bi bi-pencil"></i> Edit Target
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Edit Target Modal --}}
<div class="modal fade" id="editTargetModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content" style="border-radius:14px;">
            <div class="modal-header border-0">
                <div>
                    <h6 class="modal-title fw-bold">Edit Target Indikator</h6>
                    <small id="modalIndTitle" class="text-muted"></small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="editTargetForm" method="POST">
                @csrf @method('PUT')
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-12 col-md-5">
                            <label class="form-label">Nilai Target (%)</label>
                            <input type="number" name="target_value" id="targetValue" class="form-control" min="0" max="100" step="0.01" required>
                        </div>
                        <div class="col-12 col-md-4">
                            <label class="form-label">Operator</label>
                            <select name="target_operator" id="targetOperator" class="form-select" required>
                                <option value=">=">≥ (minimal)</option>
                                <option value="<=">≤ (maksimal)</option>
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label">Label</label>
                            <input type="text" name="target_label" id="targetLabel" class="form-control" maxlength="50" required placeholder="≥ 80%">
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 py-2" style="font-size:.78rem;">
                        <i class="bi bi-exclamation-triangle me-1"></i>Perubahan target akan mempengaruhi seluruh perhitungan capaian historis.
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-save me-1"></i>Simpan Target</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
function openEditTarget(id,code,name,val,op,label){
    document.getElementById('editTargetForm').action='/superadmin/indicators/'+id+'/target';
    document.getElementById('modalIndTitle').textContent='['+code+'] '+name;
    document.getElementById('targetValue').value=val;
    document.getElementById('targetOperator').value=op;
    document.getElementById('targetLabel').value=label;
    new bootstrap.Modal(document.getElementById('editTargetModal')).show();
}
</script>
@endpush
