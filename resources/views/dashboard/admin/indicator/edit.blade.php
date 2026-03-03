@extends('layouts.app')
@section('title', 'Edit Data Indikator')
@section('page-title', 'Edit Data — ' . $indicatorData->indicator->short_name)
@section('content')
<div class="row justify-content-center">
<div class="col-12 col-xl-9">
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="section-title">Edit Data Indikator</div>
        <div class="section-sub">Periode: {{ $indicatorData->period_label }} · {{ auth()->user()->hospital_name }}</div>
    </div>
    <a href="{{ route('admin.indicators.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

@if($indicatorData->status === 'rejected')
<div class="alert alert-danger mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Data ini ditolak. Silakan perbaiki dan ajukan ulang.</div>
@endif

<div class="card mb-3" style="border-left:4px solid var(--primary);">
    <div class="card-body py-3">
        <div class="d-flex justify-content-between">
            <div>
                <span class="badge bg-primary me-2">{{ $indicatorData->indicator->code }}</span>
                <strong>{{ $indicatorData->indicator->name }}</strong>
            </div>
            <span class="badge bg-secondary">Target: {{ $indicatorData->indicator->target_label }}</span>
        </div>
        <div class="row g-2 mt-2" style="font-size:.78rem;">
            <div class="col-12 col-md-6"><strong>Numerator:</strong> {{ $indicatorData->indicator->numerator_label }}</div>
            <div class="col-12 col-md-6"><strong>Denominator:</strong> {{ $indicatorData->indicator->denominator_label }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Form Edit Data</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.indicators.update', $indicatorData->id) }}">
            @csrf @method('PUT')
            <input type="hidden" name="indicator_id" value="{{ $indicatorData->indicator_id }}">
            <input type="hidden" name="period_year"  value="{{ $indicatorData->period_year }}">
            <input type="hidden" name="period_month" value="{{ $indicatorData->period_month }}">

            <div class="alert alert-light mb-3" style="font-size:.78rem;">
                <i class="bi bi-info-circle me-1 text-primary"></i>
                Periode: <strong>{{ $indicatorData->period_label }}</strong>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-5">
                    <label class="form-label">Numerator <span class="text-danger">*</span></label>
                    <input type="number" name="numerator" id="numerator"
                        class="form-control @error('numerator') is-invalid @enderror"
                        value="{{ old('numerator', $indicatorData->numerator) }}"
                        min="0" step="any" required oninput="calculateValue()">
                    <div style="font-size:.7rem;color:#8a94ae;margin-top:.2rem;">{{ $indicatorData->indicator->numerator_label }}</div>
                    @error('numerator')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-2 d-flex align-items-center justify-content-center" style="padding-top:1.6rem;">
                    <div style="font-size:1.5rem;color:#8a94ae;font-weight:300;">÷</div>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label">Denominator <span class="text-danger">*</span></label>
                    <input type="number" name="denominator" id="denominator"
                        class="form-control @error('denominator') is-invalid @enderror"
                        value="{{ old('denominator', $indicatorData->denominator) }}"
                        min="0" step="any" required oninput="calculateValue()">
                    <div style="font-size:.7rem;color:#8a94ae;margin-top:.2rem;">{{ $indicatorData->indicator->denominator_label }}</div>
                    @error('denominator')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            <div class="card mb-3" style="background:linear-gradient(135deg,rgba(15,76,129,.06),rgba(0,201,167,.06));border:1.5px solid rgba(15,76,129,.15);">
                <div class="card-body py-3 text-center">
                    <div style="font-size:.72rem;color:#6b7898;font-weight:600;text-transform:uppercase;">Hasil Perhitungan</div>
                    <div style="font-size:.82rem;color:#4a5568;margin:.3rem 0;"><span id="calcNumerator">{{ $indicatorData->numerator }}</span> ÷ <span id="calcDenominator">{{ $indicatorData->denominator }}</span> × 100</div>
                    <div id="calcResult" style="font-size:2.2rem;font-weight:800;color:var(--primary);">{{ number_format($indicatorData->value,2) }}<span style="font-size:1.2rem;">%</span></div>
                    <div id="calcStatus"></div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="data_source" class="form-control" maxlength="255"
                        value="{{ old('data_source', $indicatorData->data_source) }}" placeholder="Sumber data">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="1" maxlength="1000">{{ old('notes', $indicatorData->notes) }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.indicators.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
</div>
</div>
@endsection
@push('scripts')
<script>
function calculateValue() {
    const num = parseFloat(document.getElementById('numerator').value)||0;
    const den = parseFloat(document.getElementById('denominator').value)||0;
    document.getElementById('calcNumerator').textContent=num.toLocaleString('id-ID');
    document.getElementById('calcDenominator').textContent=den.toLocaleString('id-ID');
    if(den===0){document.getElementById('calcResult').innerHTML='0.00<span style="font-size:1.2rem;">%</span>';return;}
    const val=(num/den)*100;
    document.getElementById('calcResult').innerHTML=val.toFixed(2)+'<span style="font-size:1.2rem;">%</span>';
    document.getElementById('calcResult').style.color=val>=80?'#06D6A0':(val>=60?'#FFBA08':'#EF233C');
}
calculateValue();
</script>
@endpush
