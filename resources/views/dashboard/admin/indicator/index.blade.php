@extends('layouts.app')
@section('title', 'Input Data Indikator')
@section('page-title', 'Input & Kelola Data Indikator')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">Data Indikator Mutu</div>
        <div class="section-sub">{{ auth()->user()->hospital_name }} · Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
    </div>
    <div class="d-flex gap-2 flex-wrap align-items-center">
        <form class="d-flex gap-2" method="GET">
            <select name="month" class="form-select form-select-sm" style="width:115px;">
                @foreach(['1'=>'Jan','2'=>'Feb','3'=>'Mar','4'=>'Apr','5'=>'Mei','6'=>'Jun','7'=>'Jul','8'=>'Agu','9'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'] as $m=>$n)
                    <option value="{{ $m }}" {{ $month==$m?'selected':'' }}>{{ $n }}</option>
                @endforeach
            </select>
            <select name="year" class="form-select form-select-sm" style="width:85px;">
                @for($y=date('Y');$y>=2022;$y--)<option value="{{ $y }}" {{ $year==$y?'selected':'' }}>{{ $y }}</option>@endfor
            </select>
            <button type="submit" class="btn btn-sm btn-outline-primary"><i class="bi bi-search"></i></button>
        </form>
        <a href="{{ route('admin.indicators.create') }}" class="btn btn-sm btn-primary"><i class="bi bi-plus-lg me-1"></i>Input Baru</a>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-table me-2 text-primary"></i>13 Indikator Mutu — Kelengkapan Data</span>
        <form method="POST" action="{{ route('admin.indicators.submit-period') }}" onsubmit="return confirm('Ajukan semua data draft?')">
            @csrf
            <input type="hidden" name="period_year" value="{{ $year }}">
            <input type="hidden" name="period_month" value="{{ $month }}">
            <button type="submit" class="btn btn-sm btn-outline-info"><i class="bi bi-send me-1"></i>Ajukan Semua Draft</button>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th><th>Kode</th><th>Nama Indikator</th>
                        <th>Numerator</th><th>Denominator</th>
                        <th>Nilai</th><th>Target</th><th>Capaian</th>
                        <th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($indicators as $ind)
                        @php $d = $data->get($ind->id); @endphp
                        <tr class="{{ !$d ? 'table-warning' : '' }}">
                            <td>{{ $ind->sort_order }}</td>
                            <td><span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-weight:700;font-size:.65rem;">{{ $ind->code }}</span></td>
                            <td>
                                <a href="{{ route('admin.indicators.show', $ind->id) }}" class="text-decoration-none" style="font-size:.8rem;font-weight:600;color:#1a2332;">
                                    {{ $ind->short_name }}
                                </a>
                                <div style="font-size:.68rem;color:#8a94ae;">{{ $ind->category }}</div>
                            </td>
                            <td class="text-center">{{ $d ? number_format($d->numerator) : '<span class="text-muted">–</span>' }}</td>
                            <td class="text-center">{{ $d ? number_format($d->denominator) : '<span class="text-muted">–</span>' }}</td>
                            <td class="text-center">
                                @if($d && $d->value !== null)
                                    @php $cc=$ind->getColorClass($d->value); @endphp
                                    <strong class="{{ $cc==='success'?'text-success':($cc==='danger'?'text-danger':'text-warning') }}">
                                        {{ number_format($d->value,2) }}%
                                    </strong>
                                @else
                                    <span class="text-muted">–</span>
                                @endif
                            </td>
                            <td class="text-center"><small class="text-muted">{{ $ind->target_label }}</small></td>
                            <td class="text-center">
                                @if($d && $d->value !== null)
                                    @if($ind->meetsTarget($d->value))
                                        <i class="bi bi-check-circle-fill text-success"></i>
                                    @else
                                        <i class="bi bi-x-circle-fill text-danger"></i>
                                    @endif
                                @else
                                    <i class="bi bi-dash-circle text-muted"></i>
                                @endif
                            </td>
                            <td>{!! $d ? $d->status_badge : '<span class="badge bg-warning text-dark" style="font-size:.65rem;">Kosong</span>' !!}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                @if($d)
                                    @if(in_array($d->status,['draft','rejected']))
                                        <a href="{{ route('admin.indicators.edit', $d->id) }}" class="btn btn-xs btn-outline-primary" style="font-size:.7rem;padding:.15rem .5rem;">Edit</a>
                                        <form method="POST" action="{{ route('admin.indicators.submit', $d->id) }}" class="d-inline">
                                            @csrf <button type="submit" class="btn btn-xs btn-outline-info" style="font-size:.7rem;padding:.15rem .5rem;">Ajukan</button>
                                        </form>
                                    @endif
                                @else
                                    <a href="{{ route('admin.indicators.create', ['indicator_id'=>$ind->id,'year'=>$year,'month'=>$month]) }}" class="btn btn-xs btn-success" style="font-size:.7rem;padding:.15rem .5rem;"><i class="bi bi-plus"></i> Input</a>
                                @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3 d-flex gap-3 flex-wrap">
    <small><span class="badge bg-success">✓</span> Tercapai</small>
    <small><span class="badge bg-danger">✗</span> Belum Tercapai</small>
    <small><span class="badge bg-warning text-dark">Kosong</span> Data belum diinput</small>
    <small><span class="badge bg-secondary">Draft</span> Belum diajukan</small>
    <small><span class="badge bg-info">Diajukan</span> Menunggu verifikasi</small>
    <small><span class="badge bg-success">Terverifikasi</span></small>
</div>
@endsection
