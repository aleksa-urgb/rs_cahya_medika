@extends('layouts.app')
@section('title', 'Dashboard Nasional')
@section('page-title', 'Dashboard Nasional — 13 Indikator Mutu RS')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">Monitoring Nasional Indikator Mutu RS</div>
        <div class="section-sub">Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
    </div>
    <form class="d-flex gap-2 align-items-center" method="GET" action="{{ route('dashboard') }}">
        <select name="month" class="form-select form-select-sm" style="width:130px;">
            @foreach(['1'=>'Januari','2'=>'Februari','3'=>'Maret','4'=>'April','5'=>'Mei','6'=>'Juni','7'=>'Juli','8'=>'Agustus','9'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $m => $n)
                <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ $n }}</option>
            @endforeach
        </select>
        <select name="year" class="form-select form-select-sm" style="width:90px;">
            @for($y = date('Y'); $y >= 2022; $y--)
                <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
            @endfor
        </select>
        <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-search me-1"></i>Tampilkan</button>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(15,76,129,.1);"><i class="bi bi-hospital2" style="color:var(--primary);"></i></div>
            <div><div class="stat-label">Total RS</div><div class="stat-value">{{ $stats['total_hospitals'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.1);"><i class="bi bi-clipboard2-check-fill" style="color:var(--accent);"></i></div>
            <div><div class="stat-label">Laporan Masuk</div><div class="stat-value">{{ $stats['total_submissions'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(6,214,160,.1);"><i class="bi bi-graph-up-arrow" style="color:#06D6A0;"></i></div>
            <div><div class="stat-label">Rata-rata Capaian</div><div class="stat-value">{{ number_format($stats['avg_achievement'], 1) }}<span style="font-size:1rem;">%</span></div></div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(255,186,8,.1);"><i class="bi bi-award-fill" style="color:#FFBA08;"></i></div>
            <div><div class="stat-label">Indikator Aktif</div><div class="stat-value">13</div></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Capaian Nasional</div>
            <div class="card-body"><div class="chart-wrap"><canvas id="trendChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart-fill me-2 text-primary"></i>Status Indikator</div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                <div style="height:180px;width:100%;"><canvas id="pieChart"></canvas></div>
                @php
                    $achieved   = collect($aggregatedData)->filter(fn($d) => $d['meets_target'] === true)->count();
                    $notAchieved = collect($aggregatedData)->filter(fn($d) => $d['meets_target'] === false)->count();
                    $noData     = collect($aggregatedData)->filter(fn($d) => $d['meets_target'] === null)->count();
                @endphp
                <div class="d-flex gap-3 mt-2">
                    <div class="text-center"><div style="font-size:1.2rem;font-weight:800;color:#06D6A0;">{{ $achieved }}</div><div style="font-size:.7rem;color:#6b7898;">Tercapai</div></div>
                    <div class="text-center"><div style="font-size:1.2rem;font-weight:800;color:#EF233C;">{{ $notAchieved }}</div><div style="font-size:.7rem;color:#6b7898;">Belum</div></div>
                    <div class="text-center"><div style="font-size:1.2rem;font-weight:800;color:#c8d0e0;">{{ $noData }}</div><div style="font-size:.7rem;color:#6b7898;">Kosong</div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="section-title mb-1">13 Indikator Mutu Nasional</div>
<div class="section-sub mb-3">Data agregat seluruh rumah sakit</div>

<div class="row g-3 mb-4">
    @foreach($indicators as $indicator)
        @php $d = $aggregatedData[$indicator->id] ?? null; $cc = $d ? $d['color_class'] : 'secondary'; @endphp
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="ind-card {{ $cc }}">
                <div class="d-flex justify-content-between align-items-start mb-1">
                    <div class="ind-num">{{ $indicator->sort_order }}</div>
                    <span class="ind-code">{{ $indicator->code }}</span>
                </div>
                <div class="ind-title">{{ $indicator->short_name }}</div>
                <div class="ind-value {{ $cc }}">{{ $d && $d['value'] !== null ? number_format($d['value'], 1).'%' : '–' }}</div>
                <div class="ind-target">Target: {{ $indicator->target_label }}</div>
                @php
                    $pct = 0;
                    if ($d && $d['value'] !== null) {
                        $pct = $indicator->target_operator === '<='
                            ? max(0, min(100, (($indicator->target_value*2) - $d['value']) / ($indicator->target_value*2)*100))
                            : min(100, ($d['value']/$indicator->target_value)*100);
                    }
                @endphp
                <div class="ind-progress"><div class="ind-progress-bar bg-{{ $cc }}" style="width:{{ $pct }}%;"></div></div>
                <div class="d-flex justify-content-between align-items-center">
                    @if($d && $d['meets_target'] !== null)
                        <span class="ind-status {{ $cc }}">{{ $d['meets_target'] ? '✓ Tercapai' : '✗ Belum' }}</span>
                    @else
                        <span class="ind-status secondary">Belum Ada Data</span>
                    @endif
                    <span style="font-size:.68rem;color:#8a94ae;">{{ $d ? $d['count'].' RS' : '0 RS' }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header"><i class="bi bi-table me-2 text-primary"></i>Referensi Formula & Target</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Kode</th><th>Indikator</th><th>Formula Numerator</th><th>Formula Denominator</th><th>Target</th><th>Kategori</th></tr></thead>
                <tbody>
                    @foreach($indicators as $ind)
                    <tr>
                        <td>{{ $ind->sort_order }}</td>
                        <td><span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-weight:700;">{{ $ind->code }}</span></td>
                        <td style="max-width:200px;"><strong style="font-size:.8rem;">{{ $ind->short_name }}</strong></td>
                        <td style="max-width:200px;font-size:.73rem;color:#4a5568;">{{ $ind->numerator_label }}</td>
                        <td style="max-width:200px;font-size:.73rem;color:#4a5568;">{{ $ind->denominator_label }}</td>
                        <td><span class="badge bg-primary">{{ $ind->target_label }}</span></td>
                        <td><span class="badge bg-light text-dark" style="font-size:.68rem;">{{ $ind->category }}</span></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const trendData = @json($trend);
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: trendData.map(d => d.label),
        datasets: [{ label: 'Rata-rata Capaian (%)', data: trendData.map(d => d.value),
            borderColor: '#0F4C81', backgroundColor: 'rgba(15,76,129,.08)',
            borderWidth: 2.5, pointBackgroundColor: '#0F4C81', pointRadius: 5, tension: 0.4, fill: true }]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { min: 0, max: 100, grid: { color: '#f0f3f8' }, ticks: { callback: v => v+'%', font:{size:11} } },
                  x: { grid: { display: false }, ticks: { font: { size: 11 } } } } }
});
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: { labels: ['Tercapai','Belum Tercapai','Belum Ada Data'],
        datasets: [{ data: [{{ $achieved }},{{ $notAchieved }},{{ $noData }}],
            backgroundColor: ['#06D6A0','#EF233C','#e0e7f0'], borderWidth: 0 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { font:{size:10}, boxWidth:12 } } } }
});
</script>
@endpush
