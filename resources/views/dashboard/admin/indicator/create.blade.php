@extends('layouts.app')
@section('title', 'Input Data Indikator')
@section('page-title', 'Input Data Indikator Baru')
@section('content')
<div class="row justify-content-center">
<div class="col-12 col-xl-9">

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="section-title">Input Data Indikator Mutu</div>
        <div class="section-sub">{{ auth()->user()->hospital_name }}</div>
    </div>
    <a href="{{ route('admin.indicators.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>

{{-- Indicator Info Card --}}
@if($selectedIndicator)
<div class="card mb-3" style="border-left:4px solid var(--primary);">
    <div class="card-body py-3">
        <div class="row g-2">
            <div class="col-auto"><span class="badge bg-primary fs-6">{{ $selectedIndicator->code }}</span></div>
            <div class="col">
                <div style="font-weight:700;font-size:.9rem;">{{ $selectedIndicator->name }}</div>
                <div style="font-size:.75rem;color:#6b7898;">{{ $selectedIndicator->description }}</div>
            </div>
            <div class="col-auto text-end">
                <div style="font-size:.72rem;color:#6b7898;">Target</div>
                <div style="font-weight:800;color:var(--primary);">{{ $selectedIndicator->target_label }}</div>
            </div>
        </div>
        <div class="row g-3 mt-1">
            <div class="col-12 col-md-6">
                <div style="background:#f7f9fc;border-radius:8px;padding:.6rem .8rem;">
                    <div style="font-size:.68rem;font-weight:700;color:#8a94ae;text-transform:uppercase;margin-bottom:.2rem;">Formula Numerator</div>
                    <div style="font-size:.78rem;">{{ $selectedIndicator->numerator_label }}</div>
                </div>
            </div>
            <div class="col-12 col-md-6">
                <div style="background:#f7f9fc;border-radius:8px;padding:.6rem .8rem;">
                    <div style="font-size:.68rem;font-weight:700;color:#8a94ae;text-transform:uppercase;margin-bottom:.2rem;">Formula Denominator</div>
                    <div style="font-size:.78rem;">{{ $selectedIndicator->denominator_label }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

<div class="card">
    <div class="card-header"><i class="bi bi-pencil-square me-2 text-primary"></i>Form Input Data</div>
    <div class="card-body">
        <form method="POST" action="{{ route('admin.indicators.store') }}" id="indicatorForm">
            @csrf

            {{-- Pilih Indikator --}}
            <div class="mb-4">
                <label class="form-label">Pilih Indikator <span class="text-danger">*</span></label>
                <select name="indicator_id" class="form-select @error('indicator_id') is-invalid @enderror"
                    id="indicatorSelect" required onchange="loadIndicatorInfo(this)">
                    <option value="">— Pilih Indikator —</option>
                    @foreach($indicators as $ind)
                        <option value="{{ $ind->id }}"
                            data-desc="{{ $ind->description }}"
                            data-num="{{ $ind->numerator_label }}"
                            data-den="{{ $ind->denominator_label }}"
                            data-target="{{ $ind->target_label }}"
                            data-formula="{{ $ind->formula }}"
                            {{ (old('indicator_id', $selectedIndicator?->id) == $ind->id) ? 'selected' : '' }}>
                            [{{ $ind->code }}] {{ $ind->short_name }}
                        </option>
                    @endforeach
                </select>
                @error('indicator_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>

            {{-- Info Box --}}
            <div id="indicatorInfo" class="{{ $selectedIndicator ? '' : 'd-none' }} alert alert-info py-2 mb-4" style="font-size:.78rem;">
                <strong id="infoTitle"></strong>
                <div id="infoDesc" class="mt-1"></div>
                <div class="row g-2 mt-1">
                    <div class="col-12 col-md-6"><strong>Numerator:</strong> <span id="infoNum"></span></div>
                    <div class="col-12 col-md-6"><strong>Denominator:</strong> <span id="infoDen"></span></div>
                    <div class="col-12"><strong>Formula:</strong> <span id="infoFormula"></span></div>
                </div>
            </div>

            {{-- Periode --}}
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Tahun Periode <span class="text-danger">*</span></label>
                    <select name="period_year" class="form-select @error('period_year') is-invalid @enderror" required>
                        @for($y = date('Y'); $y >= 2022; $y--)
                            <option value="{{ $y }}" {{ old('period_year', date('Y')) == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                    @error('period_year')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Bulan Periode <span class="text-danger">*</span></label>
                    <select name="period_month" class="form-select @error('period_month') is-invalid @enderror" required>
                        @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $m=>$n)
                            <option value="{{ $m }}" {{ old('period_month', date('n')) == $m ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                    @error('period_month')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Data Input --}}
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-5">
                    <label class="form-label" id="numLabel">Numerator <span class="text-danger">*</span></label>
                    <input type="number" name="numerator" id="numerator"
                        class="form-control @error('numerator') is-invalid @enderror"
                        value="{{ old('numerator', 0) }}" min="0" step="any" required
                        oninput="calculateValue()">
                    <div style="font-size:.7rem;color:#8a94ae;margin-top:.2rem;" id="numHint">Jumlah kasus/kejadian yang memenuhi kriteria</div>
                    @error('numerator')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12 col-md-2 d-flex align-items-center justify-content-center" style="padding-top:1.6rem;">
                    <div style="font-size:1.5rem;color:#8a94ae;font-weight:300;">÷</div>
                </div>
                <div class="col-12 col-md-5">
                    <label class="form-label" id="denLabel">Denominator <span class="text-danger">*</span></label>
                    <input type="number" name="denominator" id="denominator"
                        class="form-control @error('denominator') is-invalid @enderror"
                        value="{{ old('denominator', 0) }}" min="0" step="any" required
                        oninput="calculateValue()">
                    <div style="font-size:.7rem;color:#8a94ae;margin-top:.2rem;" id="denHint">Total populasi/sampel observasi</div>
                    @error('denominator')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>

            {{-- Live Calculation --}}
            <div class="card mb-3" id="calcCard" style="background:linear-gradient(135deg,rgba(15,76,129,.06),rgba(0,201,167,.06));border:1.5px solid rgba(15,76,129,.15);">
                <div class="card-body py-3 text-center">
                    <div style="font-size:.75rem;color:#6b7898;font-weight:600;text-transform:uppercase;letter-spacing:.04em;">Perhitungan Otomatis</div>
                    <div style="font-size:.82rem;color:#4a5568;margin:.4rem 0;">
                        <span id="calcNumerator">0</span> ÷ <span id="calcDenominator">0</span> × 100
                    </div>
                    <div id="calcResult" style="font-size:2.5rem;font-weight:800;color:var(--primary);">0.00<span style="font-size:1.5rem;">%</span></div>
                    <div id="calcStatus" style="font-size:.8rem;margin-top:.3rem;"></div>
                </div>
            </div>

            {{-- Notes --}}
            <div class="row g-3 mb-3">
                <div class="col-12 col-md-6">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="data_source" class="form-control" value="{{ old('data_source') }}"
                        placeholder="Misal: SIMRS, Rekam Medis, Observasi langsung" maxlength="255">
                </div>
                <div class="col-12 col-md-6">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" class="form-control" rows="1" maxlength="1000"
                        placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="d-flex gap-2 justify-content-end">
                <a href="{{ route('admin.indicators.index') }}" class="btn btn-outline-secondary">Batal</a>
                <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Data</button>
                <button type="submit" name="submit_after" value="1" class="btn btn-accent"><i class="bi bi-send me-1"></i>Simpan & Ajukan</button>
            </div>
        </form>
    </div>
</div>

</div>
</div>
@endsection

@push('scripts')
<script>
const indicatorData = {};
document.querySelectorAll('#indicatorSelect option[value]').forEach(opt => {
    if (opt.value) indicatorData[opt.value] = {
        desc: opt.dataset.desc, num: opt.dataset.num, den: opt.dataset.den,
        target: opt.dataset.target, formula: opt.dataset.formula, text: opt.text
    };
});

function loadIndicatorInfo(sel) {
    const v = sel.value;
    if (!v || !indicatorData[v]) { document.getElementById('indicatorInfo').classList.add('d-none'); return; }
    const d = indicatorData[v];
    document.getElementById('infoTitle').textContent = d.text;
    document.getElementById('infoDesc').textContent   = d.desc;
    document.getElementById('infoNum').textContent    = d.num;
    document.getElementById('infoDen').textContent    = d.den;
    document.getElementById('infoFormula').textContent = d.formula;
    document.getElementById('indicatorInfo').classList.remove('d-none');
    document.getElementById('numLabel').innerHTML = d.num + ' <span class="text-danger">*</span>';
    document.getElementById('denLabel').innerHTML = d.den + ' <span class="text-danger">*</span>';
    calculateValue();
}

function calculateValue() {
    const num = parseFloat(document.getElementById('numerator').value) || 0;
    const den = parseFloat(document.getElementById('denominator').value) || 0;
    document.getElementById('calcNumerator').textContent   = num.toLocaleString('id-ID');
    document.getElementById('calcDenominator').textContent = den.toLocaleString('id-ID');
    if (den === 0) { document.getElementById('calcResult').textContent = '0.00%'; document.getElementById('calcStatus').textContent = ''; return; }
    const val = (num / den) * 100;
    document.getElementById('calcResult').textContent = val.toFixed(2) + '%';
    document.getElementById('calcResult').style.color = val >= 80 ? '#06D6A0' : (val >= 60 ? '#FFBA08' : '#EF233C');
}

// Init if indicator pre-selected
if (document.getElementById('indicatorSelect').value) {
    loadIndicatorInfo(document.getElementById('indicatorSelect'));
    calculateValue();
}
</script>
@endpush
