@extends('layouts.app')
@section('title', 'Data Customer')
@section('page-title', 'Data Customer')

@push('styles')
<style>
    .riwayat-panel {
        background:#f8faff; border:1px solid var(--mp-border);
        border-radius:8px; padding:16px;
        display:none;
    }
    .riwayat-panel.show { display:block; }
    .riwayat-item {
        display:flex; justify-content:space-between; align-items:flex-start;
        padding:10px 0; border-bottom:1px solid var(--mp-border);
    }
    .riwayat-item:last-child { border-bottom:none; }
</style>
@endpush

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="fw-bold mb-0" style="color:var(--mp-blue)">Data Customer</h5>
    <span class="badge rounded-pill px-3 py-2"
          style="background:#eef1f8; color:var(--mp-blue); font-size:.78rem">
        <i class="bi bi-eye me-1"></i>Mode lihat saja
    </span>
</div>

{{-- Search --}}
<div class="mp-card mb-4">
    <div class="p-3">
        <form method="GET" action="{{ route('spv.customer.index') }}">
            <div class="input-group" style="max-width:420px">
                <span class="input-group-text" style="background:#fff; border-right:none">
                    <i class="bi bi-search text-muted" style="font-size:.85rem"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}"
                       class="form-control form-control-sm" style="border-left:none; font-size:.855rem"
                       placeholder="Cari nama customer atau no. telepon...">
                @if($search)
                <a href="{{ route('spv.customer.index') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-x"></i>
                </a>
                @endif
            </div>
        </form>
    </div>
</div>

{{-- Tabel Customer --}}
<div class="mp-card mb-3">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nama Pemilik</th>
                    <th>No. Telepon</th>
                    <th>Jumlah Hewan</th>
                    <th>Total Transaksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td class="fw-semibold" style="color:var(--mp-blue)">{{ $c->nama_pemilik }}</td>
                    <td>{{ substr($c->no_telepon, 0, 4) . 'xxxxx' }}</td>
                    <td>{{ $c->hewan->count() }} hewan</td>
                    <td>{{ $c->total_transaksi }} transaksi</td>
                    <td>
                        <a href="{{ route('spv.customer.riwayat', $c->id) }}"
                           class="btn btn-mp-primary btn-mp-sm">
                            Lihat Riwayat
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        @if($search)
                            Tidak ada customer dengan kata kunci <strong>{{ $search }}</strong>
                        @else
                            Belum ada data customer.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Pagination --}}
@if($customers->hasPages())
<div class="d-flex justify-content-end">
    {{ $customers->links('pagination::bootstrap-5') }}
</div>
@endif
@endsection