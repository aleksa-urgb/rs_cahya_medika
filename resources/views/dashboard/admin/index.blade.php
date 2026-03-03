@extends('layouts.app')
@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard Admin RS — ' . auth()->user()->hospital_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">{{ auth()->user()->hospital_name }}</div>
        <div class="section-sub">Kode: {{ auth()->user()->hospital_code }} · Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <form class="d-flex gap-2" method="GET" action="{{ route('admin.dashboard') }}">
            <select name="month" class="form-select form-select-sm" style="width:120px;">
                @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $m => $n)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $n }}</option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width:85px;">
                @for($y = date('Y'); $y >= 2022; $y--)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.indicators.create') }}" class="btn btn-sm btn-accent"><i class="bi bi-plus-lg me-1"></i>Input Data</a>
    </div>
</div>

{{-- Summary Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(6,214,160,.12);"><i class="bi bi-check-circle-fill" style="color:#06D6A0;"></i></div>
            <div>
                <div class="stat-label">Tercapai</div>
                <div class="stat-value" style="color:#06D6A0;">{{ $summary['achieved'] }}<span style="font-size:1rem;color:#8a94ae;">/13</span></div>
                <div class="stat-sub">{{ $summary['rate'] }}% indikator</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,35,60,.1);"><i class="bi bi-x-circle-fill" style="color:#EF233C;"></i></div>
            <div>
                <div class="stat-label">Belum Tercapai</div>
                <div class="stat-value" style="color:#EF233C;">{{ $summary['not_achieved'] }}</div>
                <div class="stat-sub">dari {{ $summary['filled'] }} terisi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(15,76,129,.1);"><i class="bi bi-clipboard2-data-fill" style="color:var(--primary);"></i></div>
            <div>
                <div class="stat-label">Data Terisi</div>
                <div class="stat-value">{{ $summary['filled'] }}<span style="font-size:1rem;color:#8a94ae;">/13</span></div>
                <div class="stat-sub">{{ 13 - $summary['filled'] }} belum diisi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(255,186,8,.1);"><i class="bi bi-percent" style="color:#FFBA08;"></i></div>
            <div>
                <div class="stat-label">Rata-rata Nilai</div>
                <div class="stat-value">{{ $summary['avg_value'] }}<span style="font-size:1rem;">%</span></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between">
                <span><i class="bi bi-bar-chart-fill me-2 text-primary"></i>Capaian Per Indikator Bulan Ini</span>
            </div>
            <div class="card-body"><div class="chart-wrap" style="height:260px;"><canvas id="barChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Tren 6 Bulan</div>
            <div class="card-body"><div class="chart-wrap"><canvas id="trendChart"></canvas></div></div>
        </div>
    </div>
</div>

{{-- Indicator Status Table --}}
<div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-clipboard2-check me-2 text-primary"></i>Status 13 Indikator — {{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</span>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ route('admin.indicators.submit-period') }}" class="d-inline"
                  onsubmit="return confirm('Ajukan semua data draft untuk verifikasi?')">
                @csrf
                <input type="hidden" name="period_year" value="{{ $year }}">
                <input type="hidden" name="period_month" value="{{ $month }}">
                <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-send me-1"></i>Ajukan Semua Draft</button>
            </form>
            <a href="{{ route('admin.report', ['year'=>$year,'month'=>$month]) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-pdf me-1"></i>Laporan</a>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Kode</th><th>Indikator</th>
                        <th>Numerator</th><th>Denominator</th>
                        <th>Nilai (%)</th><th>Target</th>
                        <th>Status</th><th>Verif.</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($indicators as $ind)
                        @php $d = $myData->get($ind->id); @endphp
                        <tr>
                            <td>{{ $ind->sort_order }}</td>
                            <td><span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-weight:700;font-size:.65rem;">{{ $ind->code }}</span></td>
                            <td style="max-width:180px;"><strong style="font-size:.78rem;">{{ $ind->short_name }}</strong></td>
                            <td>{{ $d ? number_format($d->numerator) : '–' }}</td>
                            <td>{{ $d ? number_format($d->denominator) : '–' }}</td>
                            <td>
                                @if($d && $d->value !== null)
                                    @php $cc = $ind->getColorClass($d->value); @endphp
                                    <strong class="text-{{ $cc == 'success' ? 'success' : ($cc == 'danger' ? 'danger' : 'warning') }}">
                                        {{ number_format($d->value, 2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">–</span>
                                @endif
                            </td>
                            <td><span class="badge bg-secondary" style="font-size:.65rem;">{{ $ind->target_label }}</span></td>
                            <td>
                                @if($d && $d->value !== null)
                                    @if($ind->meetsTarget($d->value))
                                        <span class="badge" style="background:rgba(6,214,160,.15);color:#059669;font-size:.68rem;">✓ Tercapai</span>
                                    @else
                                        <span class="badge" style="background:rgba(239,35,60,.12);color:#b91c1c;font-size:.68rem;">✗ Belum</span>
                                    @endif
                                @else
                                    <span class="badge bg-light text-secondary" style="font-size:.68rem;">Kosong</span>
                                @endif
                            </td>
                            <td>{!! $d ? $d->status_badge : '<span class="badge bg-light text-muted" style="font-size:.65rem;">–</span>' !!}</td>
                            <td>
                                @if($d)
                                    @if($d->status === 'draft')
                                        <a href="{{ route('admin.indicators.edit', $d->id) }}" class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .4rem;">Edit</a>
                                        <form method="POST" action="{{ route('admin.indicators.submit', $d->id) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-xs btn-outline-info" style="font-size:.7rem;padding:.15rem .4rem;">Ajukan</button>
                                        </form>
                                    @elseif($d->status === 'submitted')
                                        <span class="text-info" style="font-size:.72rem;">Menunggu</span>
                                    @elseif($d->status === 'verified')
                                        <span class="text-success" style="font-size:.72rem;"><i class="bi bi-check2"></i> OK</span>
                                    @elseif($d->status === 'rejected')
                                        <a href="{{ route('admin.indicators.edit', $d->id) }}" class="btn btn-xs btn-outline-danger" style="font-size:.7rem;padding:.15rem .4rem;">Perbaiki</a>
                                    @endif
                                @else
                                    <a href="{{ route('admin.indicators.create', ['indicator_id'=>$ind->id]) }}" class="btn btn-xs btn-outline-success" style="font-size:.7rem;padding:.15rem .4rem;"><i class="bi bi-plus"></i> Input</a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Recent Activity --}}
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Aktivitas Terbaru</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-sm mb-0">
                <thead><tr><th>Indikator</th><th>Periode</th><th>Nilai</th><th>Status</th><th>Diperbarui</th></tr></thead>
                <tbody>
                    @forelse($recentData as $r)
                    <tr>
                        <td style="font-size:.78rem;"><strong>{{ $r->indicator->short_name }}</strong></td>
                        <td style="font-size:.75rem;">{{ $r->period_label }}</td>
                        <td style="font-size:.78rem;">{{ $r->value !== null ? number_format($r->value,2).'%' : '–' }}</td>
                        <td>{!! $r->status_badge !!}</td>
                        <td style="font-size:.73rem;color:#8a94ae;">{{ $r->updated_at->diffForHumans() }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const indicators = @json($indicators->pluck('short_name'));
const values     = @json($myData->values()->pluck('value'));
const targets    = @json($indicators->pluck('target_value'));
const colors     = values.map((v,i) => {
    if (v === null) return 'rgba(200,208,224,.5)';
    const t = targets[i];
    return v >= t ? 'rgba(6,214,160,.8)' : (v >= t*0.8 ? 'rgba(255,186,8,.8)' : 'rgba(239,35,60,.8)');
});

new Chart(document.getElementById('barChart'), {
    type: 'bar',
    data: {
        labels: @json($indicators->pluck('code')),
        datasets: [
            { label: 'Capaian (%)', data: values, backgroundColor: colors, borderRadius: 6 },
            { label: 'Target (%)', data: targets, type: 'line', borderColor: '#0F4C81', borderWidth: 1.5, borderDash: [4,3], pointRadius: 0, fill: false }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font:{size:10}, boxWidth:12 } } },
        scales: { y: { min: 0, max: 110, ticks: { callback: v => v+'%', font:{size:10} }, grid:{color:'#f0f3f8'} },
                  x: { ticks: { font:{size:9} }, grid:{display:false} } } }
});

const trendData = @json($trend);
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendData.map(d => d.label),
        datasets: [
            { label: 'Rata-rata (%)', data: trendData.map(d => d.avg), borderColor:'#0F4C81', backgroundColor:'rgba(15,76,129,.08)', fill:true, tension:.4, borderWidth:2.5, pointRadius:4 },
            { label: 'Tercapai', data: trendData.map(d => d.achieved), borderColor:'#06D6A0', tension:.4, borderWidth:2, pointRadius:3, borderDash:[3,3] }
        ]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'bottom', labels: { font:{size:9}, boxWidth:10 } } },
        scales: { y: { min:0, max:14, ticks:{font:{size:9}}, grid:{color:'#f0f3f8'} },
                  x: { ticks:{font:{size:9}}, grid:{display:false} } } }
});
</script>
@endpush
