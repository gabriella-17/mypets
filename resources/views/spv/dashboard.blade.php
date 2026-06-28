@extends('layouts.app')
@section('title', 'Dashboard SPV')
@section('page-title', 'Dashboard')

@push('styles')
<style>
    .popular-bar-wrap { display:flex; align-items:center; gap:10px; }
    .popular-bar-bg   { flex:1; height:6px; background:#f1f1f1; border-radius:3px; overflow:hidden; }
    .popular-bar-fill { height:100%; background:var(--mp-orange); border-radius:3px; }
    .chart-bar-wrap   { display:flex; align-items:flex-end; gap:6px; height:90px; }
    .chart-bar-col    { flex:1; display:flex; flex-direction:column; align-items:center; gap:4px; }
    .chart-bar        { width:100%; background:var(--mp-blue); border-radius:4px 4px 0 0; min-height:4px; transition:.3s; }
    .chart-bar:hover  { background:var(--mp-orange); }
    .chart-lbl        { font-size:.65rem; color:#9ca3af; }
</style>
@endpush

@section('content')
{{-- Header --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="fw-bold mb-0" style="color:var(--mp-blue)">Ringkasan Hari Ini</h5>
    </div>
    <span class="text-muted" style="font-size:.83rem">{{ now()->isoFormat('dddd, D MMMM YYYY') }}</span>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eef1f8">
                <i class="bi bi-receipt" style="color:var(--mp-blue)"></i>
            </div>
            <div>
                <div class="stat-val">{{ $totalTransaksi }}</div>
                <div class="stat-label">Total transaksi hari ini</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed">
                <i class="bi bi-scissors" style="color:var(--mp-orange)"></i>
            </div>
            <div>
                <div class="stat-val">{{ $groomingHariIni }}</div>
                <div class="stat-label">Grooming ekor</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4">
                <i class="bi bi-house-heart" style="color:#16a34a"></i>
            </div>
            <div>
                <div class="stat-val">{{ $petHotelMenginap }}</div>
                <div class="stat-label">Pet Hotel menginap</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fdf4ff">
                <i class="bi bi-cash-coin" style="color:#9333ea"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.15rem">
                    Rp {{ $pendapatanHariIni >= 1000000
                        ? number_format($pendapatanHariIni/1000000,1,',','.').'jt'
                        : number_format($pendapatanHariIni/1000,0,',','.').'k' }}
                </div>
                <div class="stat-label">Pendapatan hari ini</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    {{-- Chart 7 hari --}}
    <div class="col-md-7">
        <div class="mp-card h-100">
            <div class="mp-card-header">Transaksi 7 hari terakhir</div>
            <div class="p-3">
                @php
                    $maxVal = collect($chart)->max('pendapatan') ?: 1;
                @endphp
                <div class="chart-bar-wrap">
                    @foreach($chart as $c)
                    <div class="chart-bar-col">
                        <div class="chart-bar"
                             style="height:{{ max(4, round($c['pendapatan']/$maxVal*80)) }}px"
                             title="Rp {{ number_format($c['pendapatan'],0,',','.') }}"></div>
                        <span class="chart-lbl">{{ $c['label'] }}</span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- Layanan Populer --}}
    <div class="col-md-5">
        <div class="mp-card h-100">
            <div class="mp-card-header">Layanan terpopuler</div>
            <div class="p-3">
                @php $maxCount = max(1, collect($layananPopuler)->max()); $rank=1; @endphp
                @forelse($layananPopuler as $nama => $count)
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <span style="font-size:.83rem">
                            <span class="text-muted me-2" style="font-size:.72rem">{{ $rank }}</span>
                            {{ $nama }}
                        </span>
                        <span style="font-size:.78rem; color:var(--mp-orange); font-weight:600">{{ $count }}x</span>
                    </div>
                    <div class="popular-bar-bg">
                        <div class="popular-bar-fill" style="width:{{ round($count/$maxCount*100) }}%"></div>
                    </div>
                </div>
                @php $rank++ @endphp
                @empty
                <p class="text-muted small mb-0">Belum ada transaksi minggu ini.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Transaksi Terbaru --}}
<div class="mp-card">
    <div class="mp-card-header">
        <span>Transaksi terbaru</span>
        <div class="d-flex gap-2 align-items-center">
            <select class="form-select form-select-sm" style="width:140px; font-size:.8rem"
                onchange="filterJenis(this.value)">
                <option value="">Semua layanan</option>
                <option value="grooming">Grooming</option>
                <option value="pet_hotel">Pet Hotel</option>
            </select>
            <a href="{{ route('spv.laporan.harian') }}" class="btn btn-mp-primary btn-mp-sm">
                <i class="bi bi-arrow-right me-1"></i>Lihat Laporan
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table mb-0" id="tblTransaksi">
            <thead>
                <tr>
                    <th>No. Invoice</th>
                    <th>Nama Hewan</th>
                    <th>Layanan</th>
                    <th>Total</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksiTerbaru as $t)
                <tr data-jenis="{{ $t['jenis'] }}">
                    <td class="fw-semibold" style="color:var(--mp-blue)">{{ $t['no_invoice'] }}</td>
                    <td>{{ $t['nama_hewan'] }}</td>
                    <td>
                        <span class="badge rounded-pill px-2 py-1"
                              style="font-size:.7rem; background:{{ $t['jenis']==='grooming' ? '#eef1f8' : '#f0fdf4' }}; color:{{ $t['jenis']==='grooming' ? 'var(--mp-blue)' : '#16a34a' }}">
                            {{ $t['layanan'] }}
                        </span>
                    </td>
                    <td>Rp {{ number_format($t['total'],0,',','.') }}</td>
                    <td>{{ $t['kasir'] }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi hari ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
function filterJenis(val) {
    document.querySelectorAll('#tblTransaksi tbody tr[data-jenis]').forEach(row => {
        row.style.display = (!val || row.dataset.jenis === val) ? '' : 'none';
    });
}
</script>
@endpush
