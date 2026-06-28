@extends('layouts.app')

@section('title', 'Edit Customer')
@section('page-title', 'Data Customer')

@section('content')

{{-- Breadcrumb + Header --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <nav style="font-size:0.8rem;">
        <a href="{{ route('kasir.customer.index') }}" style="color:var(--mp-blue); text-decoration:none;">Data Customer</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <a href="{{ route('kasir.customer.show', $customer) }}" style="color:var(--mp-blue); text-decoration:none;">{{ $customer->nama_pemilik }}</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <span style="color:#6b7280;">Edit</span>
    </nav>
    <span style="background:#eef1f8; color:var(--mp-blue); font-size:0.72rem;
                 border-radius:4px; padding:4px 10px; font-weight:600;">
        Mode Edit
    </span>
</div>

<form method="POST" action="{{ route('kasir.customer.update', $customer) }}">
@csrf
@method('PUT')

<div class="row g-3">

    {{-- KOLOM KIRI — Data Pemilik --}}
    <div class="col-lg-5">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-person me-2"></i>Data Pemilik</span>
            </div>
            <div class="p-3">
                <div style="font-size:0.72rem; color:#9ca3af; margin-bottom:12px;">
                    Data lama sudah terisi — ubah bagian yang perlu dikoreksi saja
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Nama Pemilik</label>
                    <input type="text" name="nama_pemilik"
                           class="form-control form-control-sm @error('nama_pemilik') is-invalid @enderror"
                           value="{{ old('nama_pemilik', $customer->nama_pemilik) }}">
                    @error('nama_pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-2">
                    <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">No. Telepon</label>
                    <input type="text" name="no_telepon"
                           class="form-control form-control-sm @error('no_telepon') is-invalid @enderror"
                           value="{{ old('no_telepon', $customer->no_telepon) }}">
                    @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-0">
                    <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Alamat</label>
                    <input type="text" name="alamat" class="form-control form-control-sm"
                           value="{{ old('alamat', $customer->alamat) }}">
                </div>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN — Hewan Peliharaan --}}
    <div class="col-lg-7">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;">
                    <i class="bi bi-heart-pulse me-2"></i>Hewan Peliharaan
                </span>
                <span style="font-size:0.72rem; color:#9ca3af; font-weight:400;">
                    Klik Edit untuk ubah data hewan secara terpisah
                </span>
            </div>
            <div class="p-2">
                @foreach($customer->hewan as $hewan)
                <div class="d-flex align-items-center justify-content-between p-2 mb-1"
                     style="background:#f9fafb; border-radius:7px; border:1px solid var(--mp-border);">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width:32px; height:32px; background:#fff4ed; border-radius:7px;
                                    display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                            <i class="bi bi-{{ $hewan->jenis_hewan === 'kucing' ? 'heart-pulse' : 'star' }}"
                               style="color:var(--mp-orange); font-size:0.9rem;"></i>
                        </div>
                        <div>
                            <div style="font-weight:600; font-size:0.855rem;">{{ $hewan->nama_hewan }}</div>
                            <div style="font-size:0.72rem; color:#6b7280;">
                                {{ ucfirst($hewan->jenis_hewan) }}@if($hewan->ras) · {{ $hewan->ras }}@endif · {{ $hewan->berat }} kg
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('kasir.customer.hewan.edit', [$customer, $hewan]) }}"
                       class="btn btn-sm btn-mp-sm"
                       style="background:#eef1f8; color:var(--mp-blue); border:none; font-size:0.75rem; padding:3px 10px;">
                        <i class="bi bi-pencil me-1"></i> Edit
                    </a>
                </div>
                @endforeach
            </div>
        </div>
    </div>

</div>

{{-- Tombol Aksi --}}
<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('kasir.customer.show', $customer) }}"
       class="btn btn-sm btn-mp-sm" style="background:#f3f4f6; color:#374151; border:none;">
        Batal
    </a>
    <button type="submit" class="btn btn-mp-primary btn-mp-sm">
        <i class="bi bi-save me-1"></i> Simpan Perubahan
    </button>
</div>

</form>

@endsection