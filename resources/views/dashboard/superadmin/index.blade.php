@extends('layouts.app')
@section('title', 'Dashboard Super Admin')
@section('page-title', 'Dashboard Super Admin — Monitoring Nasional')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">Monitoring Nasional — 13 Indikator Mutu RS</div>
        <div class="section-sub">Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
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
        @if($stats['pending_count'] > 0)
        <a href="{{ route('superadmin.verifications') }}" class="btn btn-sm btn-warning">
            <i class="bi bi-patch-check me-1"></i>Verifikasi ({{ $stats['pending_count'] }})
        </a>
        @endif
    </div>
</div>

{{-- Stats --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(15,76,129,.1);"><i class="bi bi-hospital2" style="color:var(--primary);"></i></div>
            <div><div class="stat-label">Total RS</div><div class="stat-value">{{ $stats['total_hospitals'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(0,201,167,.1);"><i class="bi bi-people-fill" style="color:var(--accent);"></i></div>
            <div><div class="stat-label">Total User</div><div class="stat-value">{{ $stats['total_users'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(99,102,241,.1);"><i class="bi bi-send-fill" style="color:#6366f1;"></i></div>
            <div><div class="stat-label">Laporan Masuk</div><div class="stat-value">{{ $stats['total_submissions'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(6,214,160,.1);"><i class="bi bi-patch-check-fill" style="color:#06D6A0;"></i></div>
            <div><div class="stat-label">Terverifikasi</div><div class="stat-value">{{ $stats['verified_count'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(255,186,8,.1);"><i class="bi bi-hourglass-split" style="color:#FFBA08;"></i></div>
            <div><div class="stat-label">Pending</div><div class="stat-value">{{ $stats['pending_count'] }}</div></div>
        </div>
    </div>
    <div class="col-6 col-md-2">
        <div class="stat-card">
            <div class="stat-icon" style="background:rgba(239,35,60,.1);"><i class="bi bi-award-fill" style="color:#EF233C;"></i></div>
            <div><div class="stat-label">Indikator</div><div class="stat-value">13</div></div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-12 col-md-8">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Nasional 12 Bulan</div>
            <div class="card-body"><div class="chart-wrap" style="height:230px;"><canvas id="trendChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-pie-chart me-2 text-primary"></i>Status Indikator Nasional</div>
            <div class="card-body d-flex flex-column align-items-center justify-content-center">
                @php
                    $nat_achieved   = collect($nationalData)->filter(fn($d)=>$d['meets_target']===true)->count();
                    $nat_notachieved= collect($nationalData)->filter(fn($d)=>$d['meets_target']===false)->count();
                    $nat_nodata     = collect($nationalData)->filter(fn($d)=>$d['meets_target']===null)->count();
                @endphp
                <div style="height:170px;width:100%;"><canvas id="pieChart"></canvas></div>
                <div class="d-flex gap-3 mt-2">
                    <div class="text-center"><div style="font-size:1.3rem;font-weight:800;color:#06D6A0;">{{ $nat_achieved }}</div><div style="font-size:.7rem;color:#6b7898;">Tercapai</div></div>
                    <div class="text-center"><div style="font-size:1.3rem;font-weight:800;color:#EF233C;">{{ $nat_notachieved }}</div><div style="font-size:.7rem;color:#6b7898;">Belum</div></div>
                    <div class="text-center"><div style="font-size:1.3rem;font-weight:800;color:#c8d0e0;">{{ $nat_nodata }}</div><div style="font-size:.7rem;color:#6b7898;">Kosong</div></div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- National Indicator Cards --}}
<div class="section-title mb-1">Capaian Nasional 13 Indikator</div>
<div class="section-sub mb-3">Agregat dari seluruh RS · Hanya data terverifikasi</div>
<div class="row g-3 mb-4">
    @foreach($indicators as $ind)
        @php $d=$nationalData[$ind->id]??null; $cc=$d?$d['color_class']:'secondary'; @endphp
        <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
            <div class="ind-card {{ $cc }}">
                <div class="d-flex justify-content-between mb-1">
                    <div class="ind-num">{{ $ind->sort_order }}</div>
                    <span class="ind-code">{{ $ind->code }}</span>
                </div>
                <div class="ind-title">{{ $ind->short_name }}</div>
                <div class="ind-value {{ $cc }}">{{ $d&&$d['value']!==null?number_format($d['value'],1).'%':'–' }}</div>
                <div class="ind-target">Target: {{ $ind->target_label }}</div>
                @php
                    $pct=0;
                    if($d&&$d['value']!==null){$pct=$ind->target_operator==='<='?max(0,min(100,(($ind->target_value*2)-$d['value'])/($ind->target_value*2)*100)):min(100,($d['value']/$ind->target_value)*100);}
                @endphp
                <div class="ind-progress"><div class="ind-progress-bar bg-{{ $cc }}" style="width:{{ $pct }}%;"></div></div>
                <div class="d-flex justify-content-between">
                    @if($d&&$d['meets_target']!==null)
                        <span class="ind-status {{ $cc }}">{{ $d['meets_target']?'✓ Tercapai':'✗ Belum' }}</span>
                    @else <span class="ind-status secondary">Belum Ada Data</span> @endif
                    <span style="font-size:.68rem;color:#8a94ae;">{{ $d?$d['count'].' RS':'' }}</span>
                </div>
            </div>
        </div>
    @endforeach
</div>

{{-- Hospital Compliance Ranking --}}
<div class="row g-3 mb-4">
    <div class="col-12 col-md-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-trophy me-2 text-primary"></i>Peringkat Kepatuhan RS (Bulan Ini)</div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead><tr><th>#</th><th>Rumah Sakit</th><th>Tercapai</th><th>Terisi</th><th>Tingkat</th><th>Progress</th></tr></thead>
                        <tbody>
                            @forelse($hospitalCompliance as $i => $hc)
                            <tr>
                                <td>
                                    @if($i===0)<i class="bi bi-trophy-fill text-warning"></i>
                                    @elseif($i===1)<i class="bi bi-trophy-fill text-secondary"></i>
                                    @elseif($i===2)<i class="bi bi-trophy-fill" style="color:#cd7f32;"></i>
                                    @else {{ $i+1 }} @endif
                                </td>
                                <td>
                                    <div style="font-weight:600;font-size:.8rem;">{{ $hc['hospital']->hospital_name }}</div>
                                    <div style="font-size:.68rem;color:#8a94ae;">{{ $hc['hospital']->hospital_code }}</div>
                                </td>
                                <td class="text-center"><strong class="{{ $hc['achieved']>=$hc['total']*.8?'text-success':'text-danger' }}">{{ $hc['achieved'] }}</strong>/{{ $hc['total'] }}</td>
                                <td class="text-center">{{ $hc['filled'] }}/13</td>
                                <td><strong>{{ $hc['rate'] }}%</strong></td>
                                <td style="min-width:80px;">
                                    <div style="height:6px;background:#f0f3f8;border-radius:99px;overflow:hidden;">
                                        <div style="height:100%;border-radius:99px;background:{{ $hc['rate']>=80?'#06D6A0':($hc['rate']>=60?'#FFBA08':'#EF233C') }};width:{{ $hc['rate'] }}%;"></div>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data verifikasi</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-5">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-journal-text me-2 text-primary"></i>Aktivitas Terbaru</div>
            <div class="card-body p-0">
                <div style="max-height:320px;overflow-y:auto;">
                    @forelse($auditLogs as $log)
                    <div class="d-flex gap-2 p-2 border-bottom" style="font-size:.75rem;">
                        <div class="avatar" style="width:28px;height:28px;border-radius:50%;background:var(--primary);flex-shrink:0;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:.65rem;font-weight:700;">
                            {{ $log->user ? strtoupper(substr($log->user->name,0,2)) : 'SY' }}
                        </div>
                        <div>
                            <div style="font-weight:600;">{{ $log->user?->name ?? 'System' }}</div>
                            <div style="color:#6b7898;">{{ str_replace('_',' ',$log->action) }}</div>
                            <div style="color:#a0aec0;font-size:.68rem;">{{ $log->created_at->diffForHumans() }} · {{ $log->ip_address }}</div>
                        </div>
                    </div>
                    @empty
                    <div class="p-3 text-center text-muted">Tidak ada aktivitas</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const trendData=@json($trend);
new Chart(document.getElementById('trendChart'),{
    type:'line',
    data:{labels:trendData.map(d=>d.label),datasets:[
        {label:'Rata-rata Capaian (%)',data:trendData.map(d=>d.avg),borderColor:'#0F4C81',backgroundColor:'rgba(15,76,129,.08)',fill:true,tension:.4,borderWidth:2.5,pointRadius:4},
        {label:'Jumlah Tercapai',data:trendData.map(d=>d.achieved),borderColor:'#06D6A0',borderWidth:2,tension:.4,pointRadius:3,yAxisID:'y2'}
    ]},
    options:{responsive:true,maintainAspectRatio:false,
        plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:12}}},
        scales:{y:{min:0,max:100,ticks:{callback:v=>v+'%',font:{size:10}},grid:{color:'#f0f3f8'}},
                y2:{position:'right',min:0,max:13,display:true,grid:{display:false},ticks:{font:{size:9}}},
                x:{grid:{display:false},ticks:{font:{size:10}}}}}
});
new Chart(document.getElementById('pieChart'),{
    type:'doughnut',
    data:{labels:['Tercapai','Belum','Belum Ada Data'],
          datasets:[{data:[{{ $nat_achieved }},{{ $nat_notachieved }},{{ $nat_nodata }}],backgroundColor:['#06D6A0','#EF233C','#e0e7f0'],borderWidth:0}]},
    options:{responsive:true,maintainAspectRatio:false,cutout:'65%',plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:12}}}}
});
</script>
@endpush
