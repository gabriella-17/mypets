@extends('layouts.app')
@section('title', 'Laporan Harian')
@section('page-title', 'Laporan Harian')

@section('content')

{{-- Header + Filter dalam satu baris --}}
<div class="mp-card mb-3">
    <div class="p-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <form method="GET" action="{{ route('spv.laporan.harian') }}"
                  class="d-flex gap-2 align-items-center flex-wrap">
                <input type="date" name="tanggal" value="{{ $tanggal }}"
                       class="form-control form-control-sm" style="font-size:.83rem; max-width:150px;">
                <select name="jenis" class="form-select form-select-sm" style="font-size:.83rem; max-width:150px;">
                    <option value="">Semua layanan</option>
                    <option value="grooming"  {{ $jenis==='grooming' ?'selected':'' }}>Grooming</option>
                    <option value="pet_hotel" {{ $jenis==='pet_hotel'?'selected':'' }}>Pet Hotel</option>
                </select>
                <select name="kasir_id" class="form-select form-select-sm" style="font-size:.83rem; max-width:150px;">
                    <option value="">Semua kasir</option>
                    @foreach($kasirList as $k)
                    <option value="{{ $k->id }}" {{ $kasirId==$k->id?'selected':'' }}>{{ $k->nama_lengkap }}</option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-mp-primary btn-mp-sm">
                    <i class="bi bi-funnel me-1"></i>Tampilkan
                </button>
            </form>
            <a href="{{ route('spv.laporan.harian.export', ['tanggal'=>$tanggal,'jenis'=>$jenis,'kasir_id'=>$kasirId]) }}"
               class="btn btn-mp-sm" style="background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0;">
                <i class="bi bi-download me-1"></i>Export Excel
            </a>
        </div>
    </div>
</div>

{{-- Stat Cards compact --}}
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#eef1f8; width:38px; height:38px;">
                <i class="bi bi-receipt" style="color:var(--mp-blue); font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.3rem;">{{ $totalTransaksi }}</div>
                <div class="stat-label">Total transaksi</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#fff7ed; width:38px; height:38px;">
                <i class="bi bi-scissors" style="color:var(--mp-orange); font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.3rem;">{{ $totalGrooming }}</div>
                <div class="stat-label">Grooming ekor</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#f0fdf4; width:38px; height:38px;">
                <i class="bi bi-house-heart" style="color:#16a34a; font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.3rem;">{{ $totalPetHotel }}</div>
                <div class="stat-label">Pet Hotel</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-card" style="padding:14px 16px;">
            <div class="stat-icon" style="background:#fdf4ff; width:38px; height:38px;">
                <i class="bi bi-cash-coin" style="color:#9333ea; font-size:1rem;"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1.1rem;">
                    Rp {{ $totalPendapatan >= 1000000
                        ? number_format($totalPendapatan/1000,0,',','.').'k'
                        : number_format($totalPendapatan,0,',','.') }}
                </div>
                <div class="stat-label">Total pendapatan</div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel + Rekap dalam 2 kolom --}}
<div class="row g-3">

    {{-- Detail Transaksi --}}
    <div class="col-lg-8">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;">Detail Transaksi</span>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">No. Invoice</th>
                            <th>Nama Hewan</th>
                            <th>Layanan</th>
                            <th>Total</th>
                            <th>Kasir</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rows as $row)
                        <tr>
                            <td class="ps-3" style="font-family:monospace; font-size:0.78rem; color:var(--mp-blue);">
                                {{ $row['no_invoice'] }}
                            </td>
                            <td style="font-size:0.855rem;">{{ $row['nama_hewan'] }}</td>
                            <td>
                                <span class="badge rounded-pill px-2"
                                      style="font-size:.7rem;
                                             background:{{ $row['jenis']==='grooming' ? '#eef1f8' : '#f0fdf4' }};
                                             color:{{ $row['jenis']==='grooming' ? 'var(--mp-blue)' : '#16a34a' }}">
                                    {{ $row['layanan'] }}
                                </span>
                            </td>
                            <td style="font-size:0.855rem; font-weight:600;">
                                Rp {{ number_format($row['total'],0,',','.') }}
                            </td>
                            <td style="font-size:0.82rem; color:#6b7280;">{{ strtok($row['kasir'],' ') }}</td>
                            <td style="font-size:0.8rem; color:#6b7280;">{{ $row['jam'] }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4" style="color:#9ca3af; font-size:0.85rem;">
                                <i class="bi bi-inbox" style="font-size:1.5rem; display:block; margin-bottom:6px;"></i>
                                Tidak ada transaksi pada tanggal ini
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Rekap Per Kasir --}}
    <div class="col-lg-4">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;">Rekap Per Kasir</span>
            </div>
            <div>
                @forelse($rekapKasir as $rekap)
                <div class="px-3 py-3" style="border-bottom:1px solid var(--mp-border);">
                    <div style="font-size:0.855rem; font-weight:600; color:#1f2937; margin-bottom:2px;">
                        {{ $rekap['nama'] }}
                    </div>
                    <div class="d-flex justify-content-between align-items-center">
                        <span style="font-size:0.78rem; color:#6b7280;">{{ $rekap['jumlah'] }} transaksi</span>
                        <span style="font-size:0.875rem; font-weight:700; color:var(--mp-blue);">
                            Rp {{ number_format($rekap['pendapatan'],0,',','.') }}
                        </span>
                    </div>
                </div>
                @empty
                <div class="px-3 py-3" style="color:#9ca3af; font-size:0.855rem;">Tidak ada data.</div>
                @endforelse

                {{-- Total --}}
                <div class="px-3 py-3 d-flex justify-content-between align-items-center"
                     style="background:#eef1f8; border-radius:0 0 10px 10px;">
                    <span style="font-size:0.855rem; font-weight:600; color:var(--mp-blue);">Total keseluruhan</span>
                    <span style="font-size:0.9rem; font-weight:700; color:var(--mp-blue);">
                        Rp {{ number_format($totalPendapatan,0,',','.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

</div>

@endsection