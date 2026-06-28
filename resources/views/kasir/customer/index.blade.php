@extends('layouts.app')

@section('title', 'Data Customer')
@section('page-title', 'Data Customer')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="mb-0 fw-bold" style="color:var(--mp-blue);">Data Customer</h6>
    <button class="btn btn-mp-primary btn-mp-sm" onclick="toggleForm()">
        <i class="bi bi-plus-lg me-1"></i> Tambah Customer
    </button>
</div>

{{-- Search --}}
<div class="mp-card mb-3 p-2">
    <form method="GET" action="{{ route('kasir.customer.index') }}">
        <div class="input-group" style="border:none;">
            <span class="input-group-text" style="background:#fff; border:none; color:#9ca3af;">
                <i class="bi bi-search"></i>
            </span>
            <input type="text" name="search" class="form-control"
                   style="border:none; box-shadow:none; font-size:0.875rem;"
                   placeholder="Cari nama customer atau no. telepon..."
                   value="{{ $search ?? '' }}"
                   oninput="this.form.submit()">
        </div>
    </form>
</div>

{{-- Tabel Customer --}}
<div class="mp-card mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Pemilik</th>
                    <th>No. Telepon</th>
                    <th>Jumlah Hewan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $c)
                <tr>
                    <td class="ps-4" style="font-weight:600;">{{ $c->nama_pemilik }}</td>
                    <td style="color:#6b7280;">{{ $c->no_telepon }}</td>
                    <td><span style="font-size:0.83rem;">{{ $c->hewan_count }} hewan</span></td>
                    <td>
                        <a href="{{ route('kasir.customer.show', $c) }}"
                           class="btn btn-sm btn-mp-sm me-1"
                           style="background:#eef1f8; color:var(--mp-blue); border:none;">Detail</a>
                        <a href="{{ route('kasir.customer.edit', $c) }}"
                           class="btn btn-sm btn-mp-sm"
                           style="background:#f3f4f6; color:#374151; border:none;">Edit</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center py-4" style="color:#9ca3af; font-size:0.85rem;">
                        <i class="bi bi-people me-1"></i> Belum ada data customer
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah Customer --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:14px 20px;">
                <h6 class="modal-title fw-bold mb-0" style="color:var(--mp-blue);">
                    <i class="bi bi-person-plus me-2"></i>Tambah Customer Baru
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('kasir.customer.store') }}" id="formCustomer">
                @csrf
                <div class="modal-body p-0">
                    <div class="row g-0">

                        {{-- KOLOM KIRI — Data Pemilik --}}
                        <div class="col-md-5" style="border-right:1px solid #e2e6f0; padding:20px;">
                            <div class="mb-3" style="color:var(--mp-blue); font-weight:600; font-size:0.855rem;">
                                <i class="bi bi-person me-1"></i> Data Pemilik
                            </div>
                            <div class="mb-2">
                                <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Nama Pemilik</label>
                                <input type="text" name="nama_pemilik"
                                       class="form-control form-control-sm @error('nama_pemilik') is-invalid @enderror"
                                       placeholder="Nama lengkap..." value="{{ old('nama_pemilik') }}">
                                @error('nama_pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-2">
                                <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">No. Telepon</label>
                                <input type="text" name="no_telepon"
                                       class="form-control form-control-sm @error('no_telepon') is-invalid @enderror"
                                       placeholder="08xxxxxxxxxx" value="{{ old('no_telepon') }}">
                                @error('no_telepon')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="mb-0">
                                <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:3px;">Alamat</label>
                                <input type="text" name="alamat" class="form-control form-control-sm"
                                       placeholder="Alamat lengkap..." value="{{ old('alamat') }}">
                            </div>
                        </div>

                        {{-- KOLOM KANAN — Data Hewan --}}
                        <div class="col-md-7" style="padding:20px;">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <div style="color:var(--mp-orange); font-weight:600; font-size:0.855rem;">
                                    <i class="bi bi-heart-pulse me-1"></i> Data Hewan
                                </div>
                                <button type="button" onclick="tambahHewan()"
                                        style="background:none; border:1px dashed #e2e6f0; border-radius:6px;
                                               color:#6b7280; font-size:0.75rem; padding:3px 10px; cursor:pointer;">
                                    <i class="bi bi-plus me-1"></i>Tambah hewan lain
                                </button>
                            </div>

                            <div id="hewanContainer" style="max-height:340px; overflow-y:auto; padding-right:4px;">
                                {{-- Hewan pertama --}}
                                <div class="hewan-item mb-3 p-2" style="background:#f9fafb; border-radius:8px;" data-index="0">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Nama Hewan</label>
                                            <input type="text" name="hewan[0][nama_hewan]"
                                                   class="form-control form-control-sm" placeholder="Nama hewan...">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Jenis Hewan</label>
                                            <select name="hewan[0][jenis_hewan]" class="form-select form-select-sm">
                                                <option value="">Pilih...</option>
                                                <option value="kucing">Kucing</option>
                                                <option value="anjing">Anjing</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Ras / Breed</label>
                                            <input type="text" name="hewan[0][ras]"
                                                   class="form-control form-control-sm" placeholder="Persia, Shih Tzu...">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Jenis Kelamin</label>
                                            <select name="hewan[0][jenis_kelamin]" class="form-select form-select-sm">
                                                <option value="">Pilih...</option>
                                                <option value="jantan">Jantan</option>
                                                <option value="betina">Betina</option>
                                            </select>
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Umur (tahun)</label>
                                            <input type="number" name="hewan[0][umur]"
                                                   class="form-control form-control-sm" placeholder="2" min="0">
                                        </div>
                                        <div class="col-6">
                                            <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">
                                                Berat (kg)
                                                <span style="color:var(--mp-orange); font-size:0.65rem;">*penting</span>
                                            </label>
                                            <input type="number" name="hewan[0][berat]"
                                                   class="form-control form-control-sm" placeholder="4" step="0.1" min="0.1">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div style="font-size:0.7rem; color:#9ca3af; margin-top:4px;">
                                * Berat hewan digunakan untuk menentukan kategori harga otomatis
                            </div>
                        </div>

                    </div>
                </div>

                <div class="modal-footer" style="border-top:1px solid #e2e6f0; padding:12px 20px;">
                    <button type="button" class="btn btn-sm btn-mp-sm"
                            style="background:#f3f4f6; color:#374151; border:none;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mp-primary btn-mp-sm">
                        <i class="bi bi-save me-1"></i> Simpan Data
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
const modal = new bootstrap.Modal(document.getElementById('modalTambah'));

function toggleForm() {
    modal.show();
}

// Tampilkan modal jika ada error validasi
@if($errors->any())
    document.addEventListener('DOMContentLoaded', () => modal.show());
@endif

let hewanIndex = 1;
function tambahHewan() {
    const i = hewanIndex++;
    const html = `
    <div class="hewan-item mb-3 p-2" style="background:#f9fafb; border-radius:8px; border:1px dashed #e2e6f0;" data-index="${i}">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span style="color:var(--mp-orange); font-size:0.78rem; font-weight:600;">
                <i class="bi bi-heart-pulse me-1"></i> Hewan ${i + 1}
            </span>
            <button type="button" onclick="hapusHewan(this)"
                    style="background:none; border:none; color:#ef4444; cursor:pointer; font-size:0.75rem;">
                <i class="bi bi-trash"></i> Hapus
            </button>
        </div>
        <div class="row g-2">
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Nama Hewan</label>
                <input type="text" name="hewan[${i}][nama_hewan]" class="form-control form-control-sm" placeholder="Nama hewan...">
            </div>
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Jenis Hewan</label>
                <select name="hewan[${i}][jenis_hewan]" class="form-select form-select-sm">
                    <option value="">Pilih...</option>
                    <option value="kucing">Kucing</option>
                    <option value="anjing">Anjing</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Ras / Breed</label>
                <input type="text" name="hewan[${i}][ras]" class="form-control form-control-sm" placeholder="Persia, Shih Tzu...">
            </div>
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Jenis Kelamin</label>
                <select name="hewan[${i}][jenis_kelamin]" class="form-select form-select-sm">
                    <option value="">Pilih...</option>
                    <option value="jantan">Jantan</option>
                    <option value="betina">Betina</option>
                </select>
            </div>
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Umur (tahun)</label>
                <input type="number" name="hewan[${i}][umur]" class="form-control form-control-sm" placeholder="2" min="0">
            </div>
            <div class="col-6">
                <label class="form-label" style="font-size:0.78rem; font-weight:600; margin-bottom:3px;">Berat (kg) <span style="color:var(--mp-orange); font-size:0.65rem;">*penting</span></label>
                <input type="number" name="hewan[${i}][berat]" class="form-control form-control-sm" placeholder="4" step="0.1" min="0.1">
            </div>
        </div>
    </div>`;
    document.getElementById('hewanContainer').insertAdjacentHTML('beforeend', html);
}

function hapusHewan(btn) {
    btn.closest('.hewan-item').remove();
}
</script>
@endpush