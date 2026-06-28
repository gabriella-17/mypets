@extends('layouts.app')
@section('title', 'Rekap Transaksi')
@section('page-title', 'Rekap Transaksi')

@push('styles')
<style>
    .tab-rekap { display:flex; border-bottom:2px solid var(--mp-border); }
    .tab-rekap a {
        padding:10px 20px; font-size:.855rem; font-weight:500; color:#6b7280;
        text-decoration:none; border-bottom:2px solid transparent; margin-bottom:-2px; transition:.15s;
    }
    .tab-rekap a:hover  { color:var(--mp-blue); }
    .tab-rekap a.active { color:var(--mp-orange); border-bottom-color:var(--mp-orange); font-weight:600; }
    .info-box {
        background:#eef1f8; border-radius:6px; padding:7px 12px;
        font-size:.8rem; color:var(--mp-blue); display:flex; align-items:center; gap:6px;
    }
    .chart-bar-wrap { display:flex; align-items:flex-end; gap:4px; height:80px; overflow-x:auto; padding-bottom:4px; }
    .chart-bar-col  { flex:0 0 auto; min-width:20px; display:flex; flex-direction:column; align-items:center; gap:3px; }
    .chart-bar      { width:100%; background:var(--mp-blue); border-radius:3px 3px 0 0; min-height:3px; transition:.3s; }
    .chart-bar:hover{ background:var(--mp-orange); }
    .chart-lbl      { font-size:.56rem; color:#9ca3af; white-space:nowrap; }
    .persen-bar-bg  { flex:1; height:5px; background:#f1f1f1; border-radius:3px; overflow:hidden; }
    .persen-bar-fill{ height:100%; background:var(--mp-blue); border-radius:3px; }
</style>
@endpush

@section('content')

{{-- Tab + Filter + Export dalam satu card --}}
<div class="mp-card mb-3">
    {{-- Tab --}}
    <div class="tab-rekap px-2 pt-1">
        <a href="{{ route('spv.rekap.index', array_merge(request()->query(), ['periode'=>'bulanan'])) }}"
           class="{{ $periode==='bulanan'?'active':'' }}">Bulanan</a>
        <a href="{{ route('spv.rekap.index', array_merge(request()->query(), ['periode'=>'mingguan'])) }}"
           class="{{ $periode==='mingguan'?'active':'' }}">Mingguan</a>
        <a href="{{ route('spv.rekap.index', array_merge(request()->query(), ['periode'=>'custom'])) }}"
           class="{{ $periode==='custom'?'active':'' }}">Custom</a>
    </div>

    {{-- Filter --}}
    <div class="p-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <form method="GET" action="{{ route('spv.rekap.index') }}"
                  class="d-flex gap-2 align-items-center flex-wrap">
                <input type="hidden" name="periode" value="{{ $periode }}">

                @if($periode === 'bulanan')
                    <input type="month" name="bulan"
                           value="{{ request('bulan', now()->format('Y-m')) }}"
                           class="form-control form-control-sm" style="font-size:.83rem; max-width:150px;">

                @elseif($periode === 'mingguan')
                    <input type="month" name="bulan"
                           value="{{ request('bulan', now()->format('Y-m')) }}"
                           class="form-control form-control-sm" style="font-size:.83rem; max-width:140px;">
                    <select name="minggu" class="form-select form-select-sm" style="font-size:.83rem; max-width:150px;">
                        @foreach($mingguList as $m)
                        <option value="{{ $m['ke'] }}" {{ request('minggu',1)==$m['ke']?'selected':'' }}>
                            {{ $m['label'] }}
                        </option>
                        @endforeach
                    </select>

                @else
                    <input type="date" name="dari"
                           value="{{ request('dari', now()->subDays(6)->toDateString()) }}"
                           class="form-control form-control-sm" style="font-size:.83rem; max-width:140px;">
                    <span style="color:#9ca3af; font-size:0.85rem;">→</span>
                    <input type="date" name="sampai"
                           value="{{ request('sampai', now()->toDateString()) }}"
                           class="form-control form-control-sm" style="font-size:.83rem; max-width:140px;">
                @endif

                <select name="jenis" class="form-select form-select-sm" style="font-size:.83rem; max-width:150px;">
                    <option value="">Semua layanan</option>
                    <option value="grooming"  {{ $jenis==='grooming' ?'selected':'' }}>Grooming</option>
                    <option value="pet_hotel" {{ $jenis==='pet_hotel'?'selected':'' }}>Pet Hotel</option>
                </select>
                <button type="submit" class="btn btn-mp-primary btn-mp-sm">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </form>

            <a href="{{ route('spv.rekap.export', request()->query()) }}"
               class="btn btn-mp-sm" style="background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0;">
                <i class="bi bi-download me-1"></i>Export Excel
            </a>
        </div>

        {{-- Info rentang --}}
        @if(isset($filterMeta['rentang']))
        <div class="info-box mt-2">
            <i class="bi bi-calendar-range"></i>
            Menampilkan:
            <strong>{{ $filterMeta['rentang'] }}</strong>
            @if(isset($filterMeta['label'])) — {{ $filterMeta['label'] }} @endif
            @if(isset($filterMeta['jumlah_hari'])) ({{ $filterMeta['jumlah_hari'] }} hari) @endif
        </div>
        @endif
    </div>
</div>

{{-- Stat Cards compact --}}
<div class="row g-2 mb-3">
    <div class="col-4">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#eef1f8; width:38px; height:38px;">
                <i class="bi bi-receipt" style="color:var(--mp-blue); font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.3rem;">{{ number_format($totalTransaksi,0,',','.') }}</div>
                <div class="stat-label">Total transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#fdf4ff; width:38px; height:38px;">
                <i class="bi bi-cash-coin" style="color:#9333ea; font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.1rem;">
                    Rp {{ $totalPendapatan >= 1000000
                        ? number_format($totalPendapatan/1000000,1,',','.').' jt'
                        : number_format($totalPendapatan/1000,0,',','.').' rb' }}
                </div>
                <div class="stat-label">Total pendapatan</div>
            </div>
        </div>
    </div>
    <div class="col-4">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#f0fdf4; width:38px; height:38px;">
                <i class="bi bi-graph-up" style="color:#16a34a; font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.1rem;">
                    Rp {{ $rataHarian >= 1000000
                        ? number_format($rataHarian/1000000,1,',','.').' jt'
                        : number_format($rataHarian/1000,0,',','.').' rb' }}
                </div>
                <div class="stat-label">Rata-rata harian</div>
            </div>
        </div>
    </div>
</div>

{{-- Chart + Rekap Per Layanan dalam 2 kolom --}}
<div class="row g-3">

    {{-- Chart Tren --}}
    <div class="col-lg-7">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;">
                    Tren Pendapatan — {{ $filterMeta['label'] ?? $filterMeta['rentang'] ?? '' }}
                </span>
            </div>
            <div class="p-3">
                @php $maxVal = collect($chartTren)->max('pendapatan') ?: 1; @endphp
                @if(collect($chartTren)->sum('pendapatan') > 0)
                    <div class="chart-bar-wrap">
                        @foreach($chartTren as $c)
                        <div class="chart-bar-col">
                            <div class="chart-bar"
                                 style="height:{{ max(3, round($c['pendapatan']/$maxVal*70)) }}px"
                                 title="Rp {{ number_format($c['pendapatan'],0,',','.') }}"></div>
                            <span class="chart-lbl">{{ $c['label'] }}</span>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4" style="color:#9ca3af; font-size:0.85rem;">
                        <i class="bi bi-bar-chart" style="font-size:1.5rem; display:block; margin-bottom:6px;"></i>
                        Belum ada data pada periode ini
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Rekap Per Layanan --}}
    <div class="col-lg-5">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;">Rekap Per Layanan</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">Layanan</th>
                            <th>Jumlah</th>
                            <th>Pendapatan</th>
                            <th>%</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rekapLayanan as $nama => $data)
                        <tr>
                            <td class="ps-3" style="font-size:0.835rem;">{{ $nama }}</td>
                            <td style="font-size:0.835rem;">{{ $data['jumlah'] }} {{ $data['satuan'] }}</td>
                            <td style="font-size:0.835rem; font-weight:600;">
                                Rp {{ number_format($data['pendapatan'],0,',','.') }}
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-1">
                                    <div class="persen-bar-bg" style="width:50px">
                                        <div class="persen-bar-fill" style="width:{{ $data['persen'] }}%"></div>
                                    </div>
                                    <span style="font-size:.78rem; font-weight:600;">{{ $data['persen'] }}%</span>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center py-4" style="color:#9ca3af; font-size:0.85rem;">
                                Tidak ada data pada periode ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

@endsection