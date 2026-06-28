@extends('layouts.app')

@section('title', 'Detail Invoice')
@section('page-title', 'Invoice')

@push('styles')
<style>
@media print {
    #sidebar, #topbar, .no-print { display:none !important; }
    #main { margin-left:0 !important; }
    #content { padding:0 !important; }
    .invoice-card { box-shadow:none !important; border:none !important; max-width:100% !important; }
}
</style>
@endpush

@section('content')

{{-- Header --}}
<div class="no-print d-flex align-items-center justify-content-between mb-3">
    <nav style="font-size:0.8rem;">
        <a href="{{ route('kasir.invoice.index') }}" style="color:var(--mp-blue); text-decoration:none;">Invoice</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <span style="color:#6b7280;">{{ $invoice['no_invoice'] }}</span>
    </nav>
    @if($invoice['status_bayar']==='lunas')
        <span class="badge-lunas" style="padding:5px 14px;">LUNAS</span>
    @else
        <span class="badge-dp" style="padding:5px 14px;">BELUM LUNAS</span>
    @endif
</div>

<div class="row g-3">

    {{-- KIRI — Invoice --}}
    <div class="col-lg-8">
        <div class="mp-card invoice-card">
            <div class="p-3">

                {{-- Header Toko --}}
                <div class="d-flex justify-content-between align-items-start pb-3 mb-3"
                     style="border-bottom:1px solid var(--mp-border);">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ asset('logo.png') }}" alt="MYpets" style="height:40px; object-fit:contain;">
                        <div style="font-size:0.72rem; color:#6b7280; line-height:1.6;">
                            Pet Salon & Pet Hotel<br>
                            Jl. T. Amir Hamzah No. 55A, Medan
                        </div>
                    </div>
                    <div class="text-end">
                        <div style="font-family:monospace; font-weight:700; color:#1f2937; font-size:0.9rem;">
                            {{ $invoice['no_invoice'] }}
                        </div>
                        <div style="font-size:0.72rem; color:#9ca3af;">
                            {{ $invoice['tanggal']->format('d F Y') }}
                        </div>
                    </div>
                </div>

                {{-- Info Pemilik & Hewan --}}
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Nama Pemilik</div>
                        <div style="font-weight:600; font-size:0.875rem;">{{ $invoice['nama_pemilik'] }}</div>
                        <div style="font-size:0.75rem; color:#6b7280;">{{ $invoice['no_telepon'] }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Data Hewan</div>
                        <div style="font-weight:600; font-size:0.875rem;">{{ $invoice['nama_hewan'] }}</div>
                        <div style="font-size:0.75rem; color:#6b7280;">
                            {{ ucfirst($invoice['jenis_hewan']) }}
                            @if($invoice['ras']) · {{ $invoice['ras'] }} @endif
                            · {{ $invoice['berat'] }} kg
                        </div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Kasir</div>
                        <div style="font-size:0.855rem; font-weight:600;">{{ $invoice['kasir'] }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Metode Bayar</div>
                        <div style="font-size:0.855rem; font-weight:600;">{{ $invoice['metode_bayar'] ?? '-' }}</div>
                    </div>
                    @if($invoice['jenis']==='pet_hotel')
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Tgl Masuk</div>
                        <div style="font-size:0.855rem; font-weight:600;">{{ \Carbon\Carbon::parse($invoice['tgl_masuk'])->format('d M Y') }}</div>
                    </div>
                    <div class="col-6">
                        <div style="font-size:0.68rem; color:#9ca3af; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:2px;">Tgl Keluar</div>
                        <div style="font-size:0.855rem; font-weight:600;">
                            {{ \Carbon\Carbon::parse($invoice['tgl_keluar'])->format('d M Y') }}
                            <span style="color:#6b7280; font-weight:400; font-size:0.75rem;">({{ $invoice['jumlah_hari'] }} malam)</span>
                        </div>
                    </div>
                    @endif
                </div>

                {{-- Tabel Item --}}
                <div style="border:1px solid var(--mp-border); border-radius:8px; overflow:hidden;" class="mb-3">
                    <table class="table mb-0">
                        <thead style="background:#f9fafb;">
                            <tr>
                                <th class="ps-3" style="font-size:0.72rem;">Item Name</th>
                                <th style="font-size:0.72rem;">Description</th>
                                <th class="text-end pe-3" style="font-size:0.72rem;">Harga</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invoice['items'] as $item)
                            <tr>
                                <td class="ps-3" style="font-weight:600; font-size:0.855rem;">{{ $item['nama'] }}</td>
                                <td style="color:#6b7280; font-size:0.8rem;">{{ $item['deskripsi'] }}</td>
                                <td class="text-end pe-3" style="font-weight:600; font-size:0.855rem;">
                                    {{ $item['harga'] !== null ? 'Rp '.number_format($item['harga'],0,',','.') : '—' }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Footer --}}
                <div class="text-center pt-2" style="font-size:0.75rem; color:#9ca3af;">
                    Terima kasih telah mempercayakan perawatan hewan kesayangan Anda kepada MyPets Smart
                </div>

            </div>
        </div>
    </div>

    {{-- KANAN — Ringkasan + Aksi --}}
    <div class="col-lg-4">

        {{-- Ringkasan Pembayaran --}}
        <div class="mp-card mb-3">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-wallet2 me-2"></i>Ringkasan</span>
            </div>
            <div class="p-3">
                <div class="d-flex justify-content-between py-2" style="font-size:0.855rem; border-bottom:1px solid #f3f4f6;">
                    <span style="color:#6b7280;">Subtotal</span>
                    <span>Rp {{ number_format($invoice['subtotal'],0,',','.') }}</span>
                </div>
                <div class="d-flex justify-content-between py-2" style="font-size:0.855rem; border-bottom:1px solid #f3f4f6;">
                    <span style="color:#6b7280;">Diskon</span>
                    <span>{{ $invoice['diskon'] > 0 ? 'Rp '.number_format($invoice['diskon'],0,',','.') : '-' }}</span>
                </div>
                <div class="d-flex justify-content-between py-2"
                     style="font-weight:700; font-size:1rem; color:var(--mp-blue);">
                    <span>Total</span>
                    <span>Rp {{ number_format($invoice['total'],0,',','.') }}</span>
                </div>

                @if($invoice['jenis']==='pet_hotel')
                <div style="border-top:1px solid #f3f4f6; margin-top:4px; padding-top:8px;">
                    <div class="d-flex justify-content-between py-1" style="font-size:0.82rem;">
                        <span style="color:#6b7280;">DP dibayar</span>
                        <span>Rp {{ number_format($invoice['dp_dibayar'],0,',','.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between py-1"
                         style="font-size:0.855rem; font-weight:600;
                                color:{{ $invoice['sisa_bayar'] > 0 ? 'var(--mp-orange)' : '#16a34a' }};">
                        <span>Sisa pembayaran</span>
                        <span>Rp {{ number_format($invoice['sisa_bayar'],0,',','.') }}</span>
                    </div>
                </div>
                @endif

                @if($invoice['catatan'])
                <div class="mt-2 p-2" style="background:#f9fafb; border-radius:6px; font-size:0.78rem; color:#6b7280;">
                    <i class="bi bi-sticky me-1"></i> {{ $invoice['catatan'] }}
                </div>
                @endif
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="mp-card no-print">
            <div class="p-3 d-flex flex-column gap-2">
                <button onclick="window.print()"
                        class="btn btn-mp-primary btn-mp-sm w-100">
                    <i class="bi bi-printer me-1"></i> Cetak Invoice
                </button>
                <a href="{{ route('kasir.invoice.pdf', $invoice['id']) }}" target="_blank"
                   class="btn btn-mp-sm w-100"
                   style="background:#eef1f8; color:var(--mp-blue); border:none; text-align:center;"
                   onclick="event.preventDefault(); window.print();">
                    <i class="bi bi-download me-1"></i> Download PDF
                </a>
                <a href="{{ url()->previous() }}"
                   class="btn btn-mp-sm w-100"
                   style="background:#f3f4f6; color:#374151; border:none; text-align:center;">
                    <i class="bi bi-arrow-left me-1"></i> Kembali
                </a>
            </div>
        </div>

    </div>

</div>

@endsection