@extends('layouts.app')
@section('title', 'Laporan Nasional')
@section('page-title', 'Laporan Nasional — Matriks Kepatuhan RS')
@section('content')
<div class="d-flex justify-content-between align-items-start mb-4 flex-wrap gap-2">
    <div>
        <div class="section-title">Matriks Kepatuhan Nasional</div>
        <div class="section-sub">Perbandingan capaian seluruh RS · Periode: <strong>{{ ['','Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'][$month] }} {{ $year }}</strong></div>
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

<div class="card">
    <div class="card-header">
        <i class="bi bi-grid-3x3 me-2 text-primary"></i>Matriks Capaian: Rumah Sakit × Indikator
        <small class="ms-2 text-muted" style="font-size:.7rem;">
            <span style="background:#06D6A0;display:inline-block;width:10px;height:10px;border-radius:2px;"></span> Tercapai &nbsp;
            <span style="background:#EF233C;display:inline-block;width:10px;height:10px;border-radius:2px;"></span> Belum &nbsp;
            <span style="background:#e0e7f0;display:inline-block;width:10px;height:10px;border-radius:2px;"></span> Kosong
        </small>
    </div>
    <div class="card-body p-0">
        <div style="overflow-x:auto;">
            <table class="table table-bordered mb-0" style="font-size:.72rem;min-width:900px;">
                <thead>
                    <tr style="background:#f7f9fc;">
                        <th style="min-width:160px;position:sticky;left:0;background:#f7f9fc;z-index:2;">Rumah Sakit</th>
                        @foreach($indicators as $ind)
                        <th class="text-center" style="min-width:55px;" title="{{ $ind->name }}">
                            <span class="badge" style="background:rgba(15,76,129,.1);color:var(--primary);font-size:.62rem;font-weight:700;">{{ $ind->code }}</span>
                        </th>
                        @endforeach
                        <th class="text-center" style="min-width:70px;">Skor</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($matrix as $row)
                    @php
                        $achieved=0; $filled=0;
                        foreach($indicators as $ind){
                            $d=$row['data']->get($ind->id);
                            if($d&&$d->value!==null){$filled++;if($ind->meetsTarget($d->value))$achieved++;}
                        }
                        $rate=$indicators->count()>0?round($achieved/$indicators->count()*100):0;
                    @endphp
                    <tr>
                        <td style="position:sticky;left:0;background:#fff;z-index:1;">
                            <div style="font-weight:600;">{{ $row['hospital']->hospital_name }}</div>
                            <div style="font-size:.65rem;color:#8a94ae;">{{ $row['hospital']->hospital_code }}</div>
                        </td>
                        @foreach($indicators as $ind)
                        @php $d=$row['data']->get($ind->id); @endphp
                        <td class="text-center p-1">
                            @if($d && $d->value !== null)
                                @if($ind->meetsTarget($d->value))
                                    <span title="{{ number_format($d->value,1) }}%" style="display:inline-block;width:28px;height:22px;background:#06D6A0;border-radius:4px;line-height:22px;color:#fff;font-weight:700;font-size:.62rem;">{{ number_format($d->value,0) }}</span>
                                @else
                                    <span title="{{ number_format($d->value,1) }}%" style="display:inline-block;width:28px;height:22px;background:#EF233C;border-radius:4px;line-height:22px;color:#fff;font-weight:700;font-size:.62rem;">{{ number_format($d->value,0) }}</span>
                                @endif
                            @else
                                <span style="display:inline-block;width:28px;height:22px;background:#e0e7f0;border-radius:4px;line-height:22px;color:#8a94ae;font-size:.65rem;">–</span>
                            @endif
                        </td>
                        @endforeach
                        <td class="text-center">
                            <strong style="font-size:.8rem;color:{{ $rate>=80?'#059669':($rate>=60?'#b45309':'#b91c1c') }};">{{ $rate }}%</strong>
                            <div style="font-size:.65rem;color:#8a94ae;">{{ $achieved }}/13</div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="{{ $indicators->count()+2 }}" class="text-center text-muted py-4">Belum ada data RS</td></tr>
                    @endforelse
                    {{-- National Average Row --}}
                    @if(count($matrix) > 0)
                    <tr style="background:#f7f9fc;font-weight:700;">
                        <td style="position:sticky;left:0;background:#f7f9fc;z-index:1;color:var(--primary);">RATA-RATA NASIONAL</td>
                        @foreach($indicators as $ind)
                        @php
                            $vals=collect($matrix)->map(fn($r)=>$r['data']->get($ind->id))->filter(fn($d)=>$d&&$d->value!==null)->pluck('value');
                            $avg=$vals->count()>0?round($vals->avg(),1):null;
                        @endphp
                        <td class="text-center p-1">
                            @if($avg!==null)
                                <span style="display:inline-block;width:28px;height:22px;background:{{ $ind->meetsTarget($avg)?'rgba(6,214,160,.3)':'rgba(239,35,60,.2)' }};border-radius:4px;line-height:22px;color:#1a2332;font-weight:700;font-size:.62rem;">{{ $avg }}</span>
                            @else <span style="font-size:.65rem;color:#8a94ae;">–</span>@endif
                        </td>
                        @endforeach
                        <td class="text-center" style="color:var(--primary);font-size:.8rem;">
                            @php
                                $totalAch=collect($matrix)->sum(fn($r)=>collect($indicators)->filter(fn($ind)=>($d=$r['data']->get($ind->id))&&$d->value!==null&&$ind->meetsTarget($d->value))->count());
                                $totalFilled=collect($matrix)->sum(fn($r)=>$r['data']->count());
                                $natRate=count($matrix)*13>0?round($totalAch/(count($matrix)*13)*100):0;
                            @endphp
                            {{ $natRate }}%
                        </td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
<style>@media print{.sidebar,.topbar,.btn,form{display:none!important;}.main-wrapper{margin-left:0!important;}}</style>
@endsection
