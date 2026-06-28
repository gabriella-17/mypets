@extends('layouts.app')

@section('title', 'Detail Customer')
@section('page-title', 'Data Customer')

@section('content')

{{-- Breadcrumb + Header --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <nav style="font-size:0.8rem;">
        <a href="{{ route('kasir.customer.index') }}" style="color:var(--mp-blue); text-decoration:none;">Data Customer</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <span style="color:#6b7280;">{{ $customer->nama_pemilik }}</span>
    </nav>
    <a href="{{ route('kasir.customer.edit', $customer) }}" class="btn btn-mp-primary btn-mp-sm">
        <i class="bi bi-pencil me-1"></i> Edit Data
    </a>
</div>

<div class="row g-3">

    {{-- KOLOM KIRI — Info Pemilik + Hewan --}}
    <div class="col-lg-4">

        {{-- Info Pemilik --}}
        <div class="mp-card mb-3">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-person me-2"></i>Informasi Pemilik</span>
            </div>
            <div class="p-0">
                <table class="table table-borderless mb-0" style="font-size:0.855rem;">
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#9ca3af; padding:9px 16px; width:45%;">Nama</td>
                        <td style="font-weight:600; padding:9px 16px; color:#1f2937;">{{ $customer->nama_pemilik }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#9ca3af; padding:9px 16px;">Telepon</td>
                        <td style="padding:9px 16px;">{{ $customer->no_telepon }}</td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#9ca3af; padding:9px 16px;">Alamat</td>
                        <td style="padding:9px 16px; font-size:0.82rem;">{{ $customer->alamat ?? '-' }}</td>
                    </tr>
                    <tr>
                        <td style="color:#9ca3af; padding:9px 16px;">Transaksi</td>
                        <td style="padding:9px 16px; font-weight:700; color:var(--mp-blue);">
                            {{ $customer->totalTransaksi() }}x
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Hewan Peliharaan --}}
        <div class="mp-card">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-heart-pulse me-2"></i>Hewan Peliharaan</span>
            </div>
            <div class="p-2">
                @forelse($customer->hewan as $hewan)
                <div class="d-flex align-items-center justify-content-between p-2 mb-1"
                     style="background:#f9fafb; border-radius:7px; border:1px solid var(--mp-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px; height:32px; background:#fff4ed; border-radius:7px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-{{ $hewan->jenis_hewan === 'kucing' ? 'heart-pulse' : 'star' }}"
                               style="color:var(--mp-orange); font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:0.855rem; color:#1f2937;">{{ $hewan->nama_hewan }}</div>
                            <div style="font-size:0.72rem; color:#6b7280;">
                                {{ ucfirst($hewan->jenis_hewan) }}@if($hewan->ras) · {{ $hewan->ras }}@endif · {{ $hewan->berat }} kg
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('kasir.customer.hewan.edit', [$customer, $hewan]) }}"
                       class="btn btn-sm btn-mp-sm"
                       style="background:#eef1f8; color:var(--mp-blue); border:none; font-size:0.75rem; padding:3px 10px;">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
                @empty
                <div class="text-center py-3" style="color:#9ca3af; font-size:0.83rem;">Belum ada data hewan</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN — Riwayat Transaksi --}}
    <div class="col-lg-8">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-clock-history me-2"></i>Riwayat Transaksi</span>
            </div>
            <div class="table-responsive">
                @php
                    $grooming = $customer->grooming->map(fn($g) => [
                        'no_invoice' => $g->no_invoice,
                        'jenis'      => 'Grooming',
                        'layanan'    => is_array($g->layanan) ? implode(', ', $g->layanan) : $g->layanan,
                        'total'      => $g->total_harga,
                        'tanggal'    => $g->created_at,
                        'id'         => $g->id,
                    ]);
                    $hotel = $customer->petHotel->map(fn($h) => [
                        'no_invoice' => $h->no_invoice,
                        'jenis'      => 'Pet Hotel',
                        'layanan'    => 'Penitipan ' . ucfirst($h->kategori) . ' (' . $h->jumlah_hari . ' hari)',
                        'total'      => $h->total_harga,
                        'tanggal'    => $h->created_at,
                        'id'         => $h->id,
                    ]);
                    $semua = $grooming->concat($hotel)->sortByDesc('tanggal');
                @endphp

                @if($semua->isEmpty())
                    <div class="text-center py-5" style="color:#9ca3af; font-size:0.85rem;">
                        <i class="bi bi-inbox" style="font-size:1.8rem; display:block; margin-bottom:8px;"></i>
                        Belum ada riwayat transaksi
                    </div>
                @else
                    <table class="table mb-0">
                        <thead>
                            <tr>
                                <th class="ps-3">No. Invoice</th>
                                <th>Layanan</th>
                                <th>Total</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($semua as $t)
                            <tr>
                                <td class="ps-3" style="font-family:monospace; font-size:0.78rem; color:var(--mp-blue);">
                                    {{ $t['no_invoice'] }}
                                </td>
                                <td>
                                    <span class="badge"
                                          style="background:{{ $t['jenis']==='Grooming' ? '#eef1f8' : '#fff4ed' }};
                                                 color:{{ $t['jenis']==='Grooming' ? 'var(--mp-blue)' : 'var(--mp-orange)' }};
                                                 font-size:0.7rem; padding:2px 7px; border-radius:4px;">
                                        {{ $t['jenis'] }}
                                    </span>
                                    <span style="font-size:0.82rem; color:#374151; margin-left:4px;">{{ $t['layanan'] }}</span>
                                </td>
                                <td style="font-weight:600; font-size:0.855rem;">
                                    Rp {{ number_format($t['total'], 0, ',', '.') }}
                                </td>
                                <td style="font-size:0.8rem; color:#6b7280;">
                                    {{ \Carbon\Carbon::parse($t['tanggal'])->format('d M Y') }}
                                </td>
                                <td>
                                    <a href="{{ route('kasir.invoice.show', $t['id']) }}"
                                       class="btn btn-sm btn-mp-sm"
                                       style="background:#eef1f8; color:var(--mp-blue); border:none; font-size:0.75rem;">
                                        Invoice
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        {{-- Kembali --}}
        <div class="mt-3">
            <a href="{{ route('kasir.customer.index') }}"
               style="font-size:0.82rem; color:var(--mp-blue); text-decoration:none;">
                ← Kembali ke Daftar Customer
            </a>
        </div>
    </div>

</div>

@endsection