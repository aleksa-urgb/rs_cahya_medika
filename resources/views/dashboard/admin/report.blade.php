@extends('layouts.app')
@section('title', 'Laporan Bulanan')
@section('page-title', 'Laporan Mutu Bulanan')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">Laporan Bulanan Indikator Mutu</div>
        <div class="section-sub">{{ auth()->user()->hospital_name }} · Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <form class="d-flex gap-2" method="GET">
            <select name="month" class="form-select form-select-sm" style="width:115px;">
                @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $m=>$n)
                    <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ $n }}</option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width:85px;">
                @for($y=date('Y');$y>=2022;$y--)<option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>@endfor
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <button onclick="window.print()" class="btn btn-sm btn-outline-secondary"><i class="bi bi-printer me-1"></i>Cetak</button>
    </div>
</div>

{{-- Summary Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(6,214,160,.12);"><i class="bi bi-check-circle-fill" style="color:#06D6A0;"></i></div>
            <div><div class="stat-label">Tercapai</div><div class="stat-value" style="color:#06D6A0;">{{ $summary['achieved'] }}</div><div class="stat-sub">dari 13 indikator</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,35,60,.1);"><i class="bi bi-x-circle-fill" style="color:#EF233C;"></i></div>
            <div><div class="stat-label">Belum Tercapai</div><div class="stat-value" style="color:#EF233C;">{{ $summary['not_achieved'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(15,76,129,.1);"><i class="bi bi-clipboard2-data-fill" style="color:var(--primary);"></i></div>
            <div><div class="stat-label">Terisi</div><div class="stat-value">{{ $summary['filled'] }}/13</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(255,186,8,.1);"><i class="bi bi-percent" style="color:#FFBA08;"></i></div>
            <div><div class="stat-label">Tingkat Keberhasilan</div><div class="stat-value">{{ $summary['rate'] }}<span style="font-size:1rem;">%</span></div></div>
        </div>
    </div>
</div>

{{-- Detail Table --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between">
        <span><i class="bi bi-table me-2 text-primary"></i>Detail Capaian 13 Indikator</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="reportTable">
                <thead>
                    <tr>
                        <th>No</th><th>Kode</th><th>Indikator</th><th>Numerator</th><th>Denominator</th>
                        <th>Nilai (%)</th><th>Target</th><th>Capaian</th><th>Kategori</th><th>Status Data</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($indicators as $ind)
                        @php $d = $data->get($ind->id); @endphp
                        <tr>
                            <td>{{ $ind->sort_order }}</td>
                            <td><span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-size:.65rem;font-weight:700;">{{ $ind->code }}</span></td>
                            <td style="font-size:.8rem;font-weight:600;max-width:180px;">{{ $ind->short_name }}</td>
                            <td class="text-center">{{ $d ? number_format($d->numerator) : '–' }}</td>
                            <td class="text-center">{{ $d ? number_format($d->denominator) : '–' }}</td>
                            <td class="text-center">
                                @if($d && $d->value !== null)
                                    @php $cc=$ind->getColorClass($d->value); @endphp
                                    <strong class="{{ $cc==='success'?'text-success':($cc==='danger'?'text-danger':'text-warning') }}">{{ number_format($d->value,2) }}%</strong>
                                @else <span class="text-muted">Belum diisi</span> @endif
                            </td>
                            <td class="text-center"><small>{{ $ind->target_label }}</small></td>
                            <td class="text-center">
                                @if($d && $d->value !== null)
                                    @if($ind->meetsTarget($d->value))
                                        <span class="badge" style="background:rgba(6,214,160,.15);color:#059669;">✓ TERCAPAI</span>
                                    @else
                                        <span class="badge" style="background:rgba(239,35,60,.12);color:#b91c1c;">✗ BELUM</span>
                                    @endif
                                @else <span class="badge bg-light text-secondary">–</span> @endif
                            </td>
                            <td><span class="badge bg-light text-dark" style="font-size:.65rem;">{{ $ind->category }}</span></td>
                            <td>{!! $d ? $d->status_badge : '<span class="badge bg-warning text-dark" style="font-size:.65rem;">Kosong</span>' !!}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Radar Chart --}}
<div class="card">
    <div class="card-header"><i class="bi bi-diagram-3 me-2 text-primary"></i>Visualisasi Radar Capaian Indikator</div>
    <div class="card-body"><div style="height:350px;"><canvas id="radarChart"></canvas></div></div>
</div>

<style>
@media print {
    .sidebar, .topbar, .btn, form, .no-print { display: none !important; }
    .main-wrapper { margin-left: 0 !important; }
    .card { box-shadow: none !important; border: 1px solid #ddd !important; }
    .content { padding: 0 !important; }
}
</style>
@endsection
@push('scripts')
<script>
const indCodes  = @json($indicators->pluck('code'));
const indValues = @json($data->values()->pluck('value'));
const indTargets= @json($indicators->pluck('target_value'));

new Chart(document.getElementById('radarChart'), {
    type: 'radar',
    data: {
        labels: indCodes,
        datasets: [
            { label:'Capaian (%)', data:indValues, backgroundColor:'rgba(15,76,129,.15)', borderColor:'#0F4C81', borderWidth:2, pointBackgroundColor:'#0F4C81', pointRadius:4 },
            { label:'Target (%)', data:indTargets, backgroundColor:'rgba(239,35,60,.07)', borderColor:'#EF233C', borderWidth:1.5, borderDash:[4,3], pointRadius:0 }
        ]
    },
    options: {
        responsive:true, maintainAspectRatio:false,
        plugins:{ legend:{ position:'bottom', labels:{ font:{size:11}, boxWidth:14 } } },
        scales:{ r:{ min:0, max:110, ticks:{ callback:v=>v+'%', font:{size:9}, stepSize:20 }, grid:{color:'#e5eaf2'}, pointLabels:{ font:{size:10} } } }
    }
});
</script>
@endpush
