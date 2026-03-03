@extends('layouts.app')
@section('title', $indicator->short_name . ' — Riwayat')
@section('page-title', $indicator->code . ' — ' . $indicator->short_name)
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <div class="section-title">{{ $indicator->name }}</div>
        <div class="section-sub">Riwayat data · Target: {{ $indicator->target_label }}</div>
    </div>
    <a href="{{ route('admin.indicators.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
</div>
<div class="row g-3 mb-4">
    <div class="col-12 col-md-7">
        <div class="card h-100">
            <div class="card-header"><i class="bi bi-graph-up me-2 text-primary"></i>Tren Capaian</div>
            <div class="card-body"><div class="chart-wrap" style="height:220px;"><canvas id="trendChart"></canvas></div></div>
        </div>
    </div>
    <div class="col-12 col-md-5">
        <div class="card h-100">
            <div class="card-header">Informasi Indikator</div>
            <div class="card-body" style="font-size:.8rem;">
                <div class="mb-2"><strong>Kategori:</strong> {{ $indicator->category }}</div>
                <div class="mb-2"><strong>Target:</strong> <span class="badge bg-primary">{{ $indicator->target_label }}</span></div>
                <div class="mb-2"><strong>Formula:</strong> <em>{{ $indicator->formula }}</em></div>
                <div class="mb-2"><strong>Numerator:</strong> {{ $indicator->numerator_label }}</div>
                <div><strong>Denominator:</strong> {{ $indicator->denominator_label }}</div>
            </div>
        </div>
    </div>
</div>
<div class="card">
    <div class="card-header"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Data</div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>Periode</th><th>Numerator</th><th>Denominator</th><th>Nilai</th><th>Capaian</th><th>Status</th><th>Sumber</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse($history as $d)
                    <tr>
                        <td style="font-weight:600;font-size:.8rem;">{{ $d->period_label }}</td>
                        <td>{{ number_format($d->numerator) }}</td>
                        <td>{{ number_format($d->denominator) }}</td>
                        <td>
                            @if($d->value !== null)
                                @php $cc=$indicator->getColorClass($d->value); @endphp
                                <strong class="{{ $cc==='success'?'text-success':($cc==='danger'?'text-danger':'text-warning') }}">{{ number_format($d->value,2) }}%</strong>
                            @else <span class="text-muted">–</span>
                            @endif
                        </td>
                        <td>
                            @if($d->value !== null)
                                @if($indicator->meetsTarget($d->value))<span class="badge" style="background:rgba(6,214,160,.15);color:#059669;">✓ Tercapai</span>
                                @else <span class="badge" style="background:rgba(239,35,60,.12);color:#b91c1c;">✗ Belum</span> @endif
                            @else <span class="text-muted">–</span> @endif
                        </td>
                        <td>{!! $d->status_badge !!}</td>
                        <td style="font-size:.75rem;color:#6b7898;">{{ $d->data_source ?? '–' }}</td>
                        <td>
                            @if(in_array($d->status,['draft','rejected']))
                                <a href="{{ route('admin.indicators.edit',$d->id) }}" class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .5rem;">Edit</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada data riwayat.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $history->links() }}</div>
    </div>
</div>
@endsection
@push('scripts')
<script>
const chart = @json($chartData);
new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: chart.map(d => {
            const mn=['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
            return mn[d.period_month]+' '+d.period_year;
        }),
        datasets: [{
            label: 'Capaian (%)', data: chart.map(d => d.value),
            borderColor:'#0F4C81', backgroundColor:'rgba(15,76,129,.08)',
            fill:true, tension:.4, borderWidth:2.5, pointRadius:5, pointBackgroundColor:'#0F4C81'
        },{
            label: 'Target', data: chart.map(() => {{ $indicator->target_value }}),
            borderColor:'#EF233C', borderWidth:1.5, borderDash:[5,4], pointRadius:0
        }]
    },
    options: { responsive:true, maintainAspectRatio:false,
        plugins:{legend:{position:'bottom',labels:{font:{size:10},boxWidth:12}}},
        scales:{y:{min:0,max:105,ticks:{callback:v=>v+'%',font:{size:10}},grid:{color:'#f0f3f8'}},
                x:{ticks:{font:{size:10}},grid:{display:false}}}
    }
});
</script>
@endpush
