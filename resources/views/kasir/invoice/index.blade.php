@extends('layouts.app')

@section('title', 'Daftar Invoice')
@section('page-title', 'Invoice')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="mb-0 fw-bold" style="color:var(--mp-blue);">Daftar Invoice</h6>
</div>

<div class="mp-card mb-3">
    {{-- Filter --}}
    <div class="p-3" style="border-bottom:1px solid var(--mp-border);">
        <form method="GET" action="{{ route('kasir.invoice.index') }}" class="d-flex gap-2 flex-wrap align-items-center">
            <div class="input-group" style="max-width:280px;">
                <span class="input-group-text" style="background:#fff; border-color:#e2e6f0; color:#9ca3af; font-size:0.85rem;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control"
                       style="border-color:#e2e6f0; font-size:0.855rem;"
                       placeholder="Cari no. invoice atau nama pemilik..."
                       value="{{ $search ?? '' }}">
            </div>
            <input type="date" name="tanggal" class="form-control"
                   style="max-width:160px; font-size:0.855rem; border-color:#e2e6f0;"
                   value="{{ $tanggal ?? '' }}">
            <select name="jenis" class="form-select" style="max-width:150px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua jenis</option>
                <option value="grooming"  {{ ($jenis ?? '')==='grooming' ?'selected':'' }}>Grooming</option>
                <option value="pet_hotel" {{ ($jenis ?? '')==='pet_hotel'?'selected':'' }}>Pet Hotel</option>
            </select>
            <select name="status" class="form-select" style="max-width:140px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua status</option>
                <option value="lunas" {{ ($status ?? '')==='lunas'?'selected':'' }}>Lunas</option>
                <option value="dp"    {{ ($status ?? '')==='dp'   ?'selected':'' }}>DP</option>
            </select>
            <button type="submit" class="btn btn-mp-primary btn-mp-sm">Tampilkan</button>
            @if($search || $tanggal || $jenis || $status)
                <a href="{{ route('kasir.invoice.index') }}"
                   style="font-size:0.8rem; color:#6b7280; text-decoration:none;">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">No. Invoice</th>
                    <th>Nama Pemilik</th>
                    <th>Nama Hewan</th>
                    <th>Jenis</th>
                    <th>Total</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $inv)
                <tr>
                    <td class="ps-4" style="font-family:monospace; font-size:0.8rem;">
                        {{ $inv['no_invoice'] }}
                        <div style="font-size:0.7rem; color:#9ca3af; font-family:inherit;">
                            {{ $inv['tanggal']->format('d M Y') }}
                        </div>
                    </td>
                    <td style="font-weight:600;">{{ $inv['nama_pemilik'] }}</td>
                    <td>{{ $inv['nama_hewan'] }}</td>
                    <td>
                        <span class="badge"
                              style="background:{{ $inv['jenis']==='grooming' ? '#eef1f8' : '#fff4ed' }};
                                     color:{{ $inv['jenis']==='grooming' ? 'var(--mp-blue)' : 'var(--mp-orange)' }};
                                     font-size:0.72rem; padding:3px 8px; border-radius:4px;">
                            {{ $inv['tipe_label'] }}
                        </span>
                    </td>
                    <td style="font-weight:600;">Rp {{ number_format($inv['total'], 0, ',', '.') }}</td>
                    <td>
                        @if($inv['status_bayar']==='lunas')
                            <span class="badge-lunas">Lunas</span>
                        @else
                            <span class="badge-dp">DP</span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex gap-1">
                            <a href="{{ route('kasir.invoice.show', $inv['id']) }}"
                               class="btn btn-sm btn-mp-sm"
                               style="background:#eef1f8; color:var(--mp-blue); border:none;">
                                Lihat
                            </a>
                            <a href="{{ route('kasir.invoice.pdf', $inv['id']) }}" target="_blank"
                               class="btn btn-sm btn-mp-orange btn-mp-sm">
                                Cetak
                            </a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5" style="color:#9ca3af;">
                        <i class="bi bi-receipt" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                        Belum ada invoice yang dapat ditampilkan
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($invoices->hasPages())
    <div class="p-3 d-flex justify-content-end">
        {{ $invoices->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

@endsection
