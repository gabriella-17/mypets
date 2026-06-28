@extends('layouts.app')
@section('title', 'Riwayat Customer')
@section('page-title', 'Data Customer')

@section('content')
<div class="d-flex align-items-center gap-3 mb-4">
    <a href="{{ route('spv.customer.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali
    </a>
    <h5 class="fw-bold mb-0" style="color:var(--mp-blue)">
        Riwayat Transaksi — {{ $customer->nama_pemilik }}
    </h5>
</div>

{{-- Info Customer --}}
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eef1f8">
                <i class="bi bi-person" style="color:var(--mp-blue)"></i>
            </div>
            <div>
                <div class="stat-val" style="font-size:1rem">{{ $customer->nama_pemilik }}</div>
                <div class="stat-label">{{ $customer->no_telepon }}</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff7ed">
                <i class="bi bi-hearts" style="color:var(--mp-orange)"></i>
            </div>
            <div>
                <div class="stat-val">{{ $customer->hewan->count() }}</div>
                <div class="stat-label">Hewan terdaftar</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4">
                <i class="bi bi-receipt" style="color:#16a34a"></i>
            </div>
            <div>
                <div class="stat-val">{{ $riwayat->count() }}</div>
                <div class="stat-label">Total transaksi</div>
            </div>
        </div>
    </div>
</div>

{{-- Riwayat Transaksi --}}
<div class="mp-card">
    <div class="mp-card-header">
        Riwayat Transaksi — {{ $customer->nama_pemilik }}
    </div>
    <div>
        @forelse($riwayat as $r)
        <div class="d-flex justify-content-between align-items-start px-4 py-3"
             style="border-bottom:1px solid var(--mp-border)">
            <div>
                <div class="fw-semibold" style="font-size:.875rem; color:var(--mp-blue)">
                    {{ $r['layanan'] }}
                </div>
                <div class="text-muted mt-1" style="font-size:.77rem">
                    {{ $r['tanggal']->isoFormat('D MMMM YYYY') }} &bull; Kasir: {{ $r['kasir'] }}
                </div>
            </div>
            <div class="text-end">
                <div class="fw-bold" style="font-size:.875rem; color:var(--mp-blue)">
                    Rp {{ number_format($r['total'],0,',','.') }}
                </div>
                <span class="badge rounded-pill px-2 mt-1"
                      style="font-size:.66rem;
                             background:{{ $r['jenis']==='grooming' ? '#eef1f8' : '#f0fdf4' }};
                             color:{{ $r['jenis']==='grooming' ? 'var(--mp-blue)' : '#16a34a' }}">
                    {{ $r['jenis']==='grooming' ? 'Grooming' : 'Pet Hotel' }}
                </span>
            </div>
        </div>
        @empty
        <div class="px-4 py-5 text-center text-muted">Belum ada riwayat transaksi.</div>
        @endforelse
    </div>
</div>
@endsection
