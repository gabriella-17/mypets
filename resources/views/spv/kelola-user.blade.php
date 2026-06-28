@extends('layouts.app')
@section('title', 'Kelola User')
@section('page-title', 'Kelola User')

@push('styles')
<style>
    .role-badge { padding:3px 10px; border-radius:20px; font-size:.7rem; font-weight:700; text-transform:uppercase; }
    .role-kasir  { background:#eef1f8; color:var(--mp-blue); }
    .role-spv    { background:#d1fae5; color:#065f46; }
    .role-admin  { background:#fdf4ff; color:#7e22ce; }
    .status-dot  { width:8px; height:8px; border-radius:50%; display:inline-block; }
    .dot-aktif   { background:#22c55e; }
    .dot-nonaktif{ background:#d1d5db; }
</style>
@endpush

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h5 class="fw-bold mb-0" style="color:var(--mp-blue)">Kelola User</h5>
    <button class="btn btn-mp-primary btn-mp-sm" onclick="bukaModalTambah()">
        <i class="bi bi-plus me-1"></i>Tambah User
    </button>
</div>

{{-- Tabel User --}}
<div class="mp-card mb-4">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama</th>
                    <th>Username</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td class="ps-4 fw-semibold" style="color:var(--mp-blue)">{{ $u->nama_lengkap }}</td>
                    <td class="text-muted" style="font-family:monospace; font-size:.83rem">{{ $u->username }}</td>
                    <td><span class="role-badge role-{{ $u->role }}">{{ strtoupper($u->role) }}</span></td>
                    <td>
                        <span class="status-dot {{ $u->is_active ? 'dot-aktif' : 'dot-nonaktif' }} me-1"></span>
                        <span style="font-size:.83rem">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-mp-sm"
                                    style="background:#eef1f8; color:var(--mp-blue); border:none;"
                                    onclick="bukaEdit({{ $u->id }}, '{{ addslashes($u->nama_lengkap) }}', '{{ $u->username }}', '{{ $u->role }}')">
                                Edit
                            </button>
                            @if($u->id !== auth()->id())
                            <form method="POST" action="{{ route('spv.users.toggle', $u->id) }}"
                                  onsubmit="return confirm('{{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }} user ini?')">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-mp-sm"
                                        style="background:{{ $u->is_active ? '#fef2f2' : '#f0fdf4' }};
                                               color:{{ $u->is_active ? '#ef4444' : '#16a34a' }}; border:none;">
                                    {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada user.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Modal Tambah User --}}
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:14px 20px;">
                <h6 class="modal-title fw-bold mb-0" style="color:var(--mp-blue);">
                    <i class="bi bi-person-plus me-2"></i>Tambah User Baru
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('spv.users.store') }}">
                @csrf
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap"
                                   class="form-control form-control-sm @error('nama_lengkap') is-invalid @enderror"
                                   value="{{ old('nama_lengkap') }}" placeholder="Nama karyawan..." required>
                            @error('nama_lengkap')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Username</label>
                            <input type="text" name="username"
                                   class="form-control form-control-sm @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" placeholder="contoh: kasir_nama" required>
                            @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Role</label>
                            <select name="role" class="form-select form-select-sm @error('role') is-invalid @enderror" required>
                                <option value="">Pilih role...</option>
                                <option value="kasir" {{ old('role')==='kasir'?'selected':'' }}>Kasir</option>
                                <option value="spv"   {{ old('role')==='spv'  ?'selected':'' }}>SPV</option>
                                <option value="admin" {{ old('role')==='admin'?'selected':'' }}>Admin</option>
                            </select>
                            @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Password Awal</label>
                            <input type="password" name="password"
                                   class="form-control form-control-sm @error('password') is-invalid @enderror"
                                   placeholder="Masukkan password awal..." required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div style="font-size:0.72rem; color:#9ca3af; margin-top:4px;">
                                <i class="bi bi-info-circle me-1"></i>
                                User akan diminta ganti password saat login pertama kali
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e6f0; padding:12px 20px;">
                    <button type="button" class="btn btn-sm btn-mp-sm"
                            style="background:#f3f4f6; color:#374151; border:none;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mp-primary btn-mp-sm">
                        <i class="bi bi-save me-1"></i> Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edit User --}}
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:14px 20px;">
                <h6 class="modal-title fw-bold mb-0" style="color:var(--mp-blue);">
                    <i class="bi bi-pencil me-2"></i>Edit Data User
                </h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="formEdit">
                @csrf @method('PUT')
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Nama Lengkap</label>
                            <input type="text" name="nama_lengkap" id="editNama"
                                   class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Username</label>
                            <input type="text" name="username" id="editUsername"
                                   class="form-control form-control-sm" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">Role</label>
                            <select name="role" id="editRole" class="form-select form-select-sm" required>
                                <option value="kasir">Kasir</option>
                                <option value="spv">SPV</option>
                                <option value="admin">Admin</option>
                            </select>
                        </div>
                        <div class="col-12">
                            <label class="form-label" style="font-size:.82rem; font-weight:600; margin-bottom:4px;">
                                Password Baru
                                <span style="color:#9ca3af; font-weight:400;">(kosongkan jika tidak diganti)</span>
                            </label>
                            <input type="password" name="password"
                                   class="form-control form-control-sm"
                                   placeholder="Masukkan password baru...">
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #e2e6f0; padding:12px 20px;">
                    <button type="button" class="btn btn-sm btn-mp-sm"
                            style="background:#f3f4f6; color:#374151; border:none;"
                            data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-mp-primary btn-mp-sm">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
function bukaModalTambah() {
    new bootstrap.Modal(document.getElementById('modalTambah')).show();
}

function bukaEdit(id, nama, username, role) {
    document.getElementById('formEdit').action = `/spv/users/${id}`;
    document.getElementById('editNama').value     = nama;
    document.getElementById('editUsername').value = username;
    document.getElementById('editRole').value     = role;
    new bootstrap.Modal(document.getElementById('modalEdit')).show();
}

// Auto-buka modal jika ada error validasi
@if($errors->any() && old('nama_lengkap'))
    document.addEventListener('DOMContentLoaded', () => bukaModalTambah());
@endif
</script>
@endpush