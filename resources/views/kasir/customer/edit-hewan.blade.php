@extends('layouts.app')

@section('title', 'Edit Hewan')
@section('page-title', 'Data Customer')

@section('content')

{{-- Breadcrumb + Header --}}
<div class="d-flex align-items-center justify-content-between mb-3">
    <nav style="font-size:0.8rem;">
        <a href="{{ route('kasir.customer.index') }}" style="color:var(--mp-blue); text-decoration:none;">Data Customer</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <a href="{{ route('kasir.customer.show', $customer) }}" style="color:var(--mp-blue); text-decoration:none;">{{ $customer->nama_pemilik }}</a>
        <span style="color:#9ca3af; margin:0 6px;">›</span>
        <span style="color:#6b7280;">Edit Hewan</span>
    </nav>
    <span style="background:#eef1f8; color:var(--mp-blue); font-size:0.72rem;
                 border-radius:4px; padding:4px 10px; font-weight:600;">Mode Edit</span>
</div>

<form method="POST" action="{{ route('kasir.customer.hewan.update', [$customer, $hewan]) }}">
@csrf
@method('PUT')

<div class="row g-3">

    {{-- KOLOM KIRI — Info Pemilik + Peringatan --}}
    <div class="col-lg-4">

        {{-- Info Pemilik --}}
        <div class="mp-card mb-3">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-person me-2"></i>Pemilik</span>
            </div>
            <div class="p-3">
                <div class="d-flex align-items-center gap-2">
                    <div style="width:36px; height:36px; background:var(--mp-orange); border-radius:50%;
                                display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        <span style="color:#fff; font-weight:700; font-size:0.8rem;">
                            {{ strtoupper(substr($customer->nama_pemilik, 0, 2)) }}
                        </span>
                    </div>
                    <div>
                        <div style="font-weight:600; font-size:0.875rem;">{{ $customer->nama_pemilik }}</div>
                        <div style="font-size:0.72rem; color:#9ca3af;">{{ $customer->no_telepon }}</div>
                    </div>
                </div>
                <div style="font-size:0.72rem; color:#9ca3af; margin-top:10px;">
                    <i class="bi bi-info-circle me-1"></i>
                    Info pemilik tidak bisa diubah di halaman ini
                </div>
            </div>
        </div>

        {{-- Peringatan --}}
        <div class="p-3" style="background:#fffbeb; border-radius:8px; border:1px solid #fcd34d;">
            <div style="font-size:0.8rem; color:#92400e; font-weight:600; margin-bottom:4px;">
                <i class="bi bi-exclamation-triangle me-1"></i> Perhatian
            </div>
            <div style="font-size:0.78rem; color:#92400e; line-height:1.5;">
                Perubahan data hewan tidak akan mengubah transaksi yang sudah tercatat — hanya berlaku untuk transaksi baru.
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN — Form Data Hewan --}}
    <div class="col-lg-8">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:11px 16px;">
                <span style="font-size:0.875rem;">
                    <i class="bi bi-heart-pulse me-2" style="color:var(--mp-orange);"></i>
                    Data Hewan — {{ $hewan->nama_hewan }}
                </span>
            </div>
            <div class="p-3">
                <div class="row g-2">
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Nama Hewan</label>
                        <input type="text" name="nama_hewan"
                               class="form-control form-control-sm @error('nama_hewan') is-invalid @enderror"
                               value="{{ old('nama_hewan', $hewan->nama_hewan) }}">
                        @error('nama_hewan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Jenis Hewan</label>
                        <select name="jenis_hewan" class="form-select form-select-sm">
                            <option value="kucing" {{ $hewan->jenis_hewan === 'kucing' ? 'selected' : '' }}>Kucing</option>
                            <option value="anjing" {{ $hewan->jenis_hewan === 'anjing' ? 'selected' : '' }}>Anjing</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Ras / Breed</label>
                        <input type="text" name="ras" class="form-control form-control-sm"
                               value="{{ old('ras', $hewan->ras) }}" placeholder="Persia, Shih Tzu, dll">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select form-select-sm">
                            <option value="jantan" {{ $hewan->jenis_kelamin === 'jantan' ? 'selected' : '' }}>Jantan</option>
                            <option value="betina" {{ $hewan->jenis_kelamin === 'betina' ? 'selected' : '' }}>Betina</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Umur (tahun)</label>
                        <input type="number" name="umur" class="form-control form-control-sm" min="0"
                               value="{{ old('umur', $hewan->umur) }}" placeholder="contoh: 2">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">
                            Berat (kg)
                            <span style="color:var(--mp-orange); font-size:0.65rem;">*penting</span>
                        </label>
                        <input type="number" name="berat" class="form-control form-control-sm" step="0.1" min="0.1"
                               value="{{ old('berat', $hewan->berat) }}" placeholder="contoh: 4">
                        <div style="font-size:0.7rem; color:#9ca3af; margin-top:3px;">
                            Mempengaruhi kategori harga transaksi berikutnya
                        </div>
                    </div>
                </div>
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