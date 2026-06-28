@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Greeting + Tanggal --}}
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h5 class="mb-0 fw-bold" style="color:var(--mp-blue);">
            Selamat datang, {{ Auth::user()->nama_lengkap }}
        </h5>
    </div>
    <div style="font-size:0.82rem; color:#6b7280;">
        <i class="bi bi-person-circle me-1"></i>
        {{ now()->translatedFormat('l, d F Y') }}
    </div>
</div>

{{-- Stat Cards --}}
<div class="row g-3 mb-3">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#eef1f8;">
                <i class="bi bi-scissors" style="color:var(--mp-blue);"></i>
            </div>
            <div>
                <div class="stat-val">{{ $groomingHariIni }}</div>
                <div class="stat-label" style="font-weight:600; color:#374151;">Grooming hari ini</div>
                <div class="stat-label">ekor ditangani</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#fff4ed;">
                <i class="bi bi-house-heart" style="color:var(--mp-orange);"></i>
            </div>
            <div>
                <div class="stat-val">{{ $petHotelAktif }}</div>
                <div class="stat-label" style="font-weight:600; color:#374151;">Pet Hotel aktif</div>
                <div class="stat-label">hewan menginap</div>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-icon" style="background:#f0fdf4;">
                <i class="bi bi-receipt" style="color:#16a34a;"></i>
            </div>
            <div>
                <div class="stat-val">{{ $transaksiHariIni }}</div>
                <div class="stat-label" style="font-weight:600; color:#374151;">Transaksi hari ini</div>
                <div class="stat-label">total transaksi</div>
            </div>
        </div>
    </div>
</div>

{{-- Shortcut Input --}}
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <a href="{{ route('kasir.grooming.create') }}" class="text-decoration-none">
            <div class="mp-card p-3 d-flex align-items-center justify-content-center gap-2"
                 style="border: 1.5px dashed #c7d2fe; border-radius:10px; min-height:60px;
                        color:var(--mp-blue); transition:all 0.15s;"
                 onmouseover="this.style.background='#eef1f8'"
                 onmouseout="this.style.background='#fff'">
                <i class="bi bi-plus-circle" style="font-size:1.1rem;"></i>
                <span style="font-size:0.9rem; font-weight:600;">Input Grooming</span>
            </div>
        </a>
    </div>
    <div class="col-md-6">
        <a href="{{ route('kasir.pethotel.create') }}" class="text-decoration-none">
            <div class="mp-card p-3 d-flex align-items-center justify-content-center gap-2"
                 style="border: 1.5px dashed #fed7aa; border-radius:10px; min-height:60px;
                        color:var(--mp-orange); transition:all 0.15s;"
                 onmouseover="this.style.background='#fff4ed'"
                 onmouseout="this.style.background='#fff'">
                <i class="bi bi-plus-circle" style="font-size:1.1rem;"></i>
                <span style="font-size:0.9rem; font-weight:600;">Input Pet Hotel</span>
            </div>
        </a>
    </div>
</div>

{{-- Tabel Antrian --}}
<div class="mp-card">
    <div class="mp-card-header">
        <span>Antrian hari ini</span>
        <a href="{{ route('kasir.grooming.index') }}" style="font-size:0.78rem; color:var(--mp-blue); font-weight:400;">
            Lihat semua →
        </a>
    </div>
    <div>
        @if($antrian->isEmpty())
            <div class="text-center py-5" style="color:#9ca3af;">
                <i class="bi bi-inbox" style="font-size:2rem;"></i>
                <p class="mt-2 mb-0" style="font-size:0.85rem;">Belum ada antrian grooming hari ini</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Nama Hewan</th>
                            <th>Layanan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($antrian as $item)
                        <tr>
                            <td class="ps-4">
                                <div style="font-weight:600;">{{ $item->hewan->nama_hewan }}</div>
                                <small style="color:#6b7280;">{{ $item->customer->nama_pemilik }}</small>
                            </td>
                            <td>
                                @foreach($item->layanan as $l)
                                    <span class="badge bg-light text-dark border me-1" style="font-size:0.72rem;">{{ $l }}</span>
                                @endforeach
                            </td>
                            <td>
                                <span class="badge-{{ $item->status }}">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                @if($item->status === 'selesai')
                                    <a href="{{ route('kasir.invoice.show', $item->id) }}"
                                       class="btn btn-sm btn-mp-orange btn-mp-sm">Invoice</a>
                                @else
                                    <button class="btn btn-sm btn-mp-sm"
                                            style="background:#eef1f8; color:var(--mp-blue); border:none;"
                                            onclick="bukaDetail({{ $item->id }})">
                                        Detail
                                    </button>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; border:none;">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:16px 20px;">
                <h6 class="modal-title fw-bold" style="color:var(--mp-blue);">Detail Layanan</h6>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px;">
                <table class="table table-borderless mb-0" style="font-size:0.875rem;">
                    <tr>
                        <td style="color:#6b7280; width:40%;">No. Invoice</td>
                        <td class="fw-600" id="d-invoice"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;">Layanan</td>
                        <td id="d-layanan"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;">Total Harga</td>
                        <td class="fw-bold" id="d-harga"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;">Metode Bayar</td>
                        <td id="d-bayar"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280;">Status Saat Ini</td>
                        <td id="d-status"></td>
                    </tr>
                    <tr id="d-catatan-row">
                        <td style="color:#6b7280;">Catatan</td>
                        <td id="d-catatan" style="font-size:0.8rem; color:#6b7280;"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer" style="border-top:1px solid #e2e6f0; padding:12px 20px;">
                <div class="d-flex gap-2 w-100">
                    <button id="btn-menunggu" class="btn btn-sm flex-fill"
                            style="background:#fef3c7; color:#92400e; border:none; border-radius:6px;"
                            onclick="updateStatus('menunggu')">Menunggu</button>
                    <button id="btn-sedang" class="btn btn-sm flex-fill"
                            style="background:#ffedd5; color:#9a3412; border:none; border-radius:6px;"
                            onclick="updateStatus('sedang')">Sedang</button>
                    <button id="btn-selesai" class="btn btn-sm flex-fill"
                            style="background:#d1fae5; color:#065f46; border:none; border-radius:6px;"
                            onclick="updateStatus('selesai')">Selesai</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentId  = null;
let currentUrl = null;
const modal    = new bootstrap.Modal(document.getElementById('modalDetail'));

const data = @json($antrian->keyBy('id'));

function bukaDetail(id) {
    const item = data[id];
    if (!item) return;

    currentId  = id;
    currentUrl = `/kasir/grooming/${id}/status`;

    document.getElementById('d-invoice').textContent  = item.no_invoice;
    document.getElementById('d-layanan').textContent  = Array.isArray(item.layanan) ? item.layanan.join(', ') : item.layanan;
    document.getElementById('d-harga').textContent    = 'Rp ' + Number(item.total_harga).toLocaleString('id-ID');
    document.getElementById('d-bayar').textContent    = item.metode_bayar;
    document.getElementById('d-catatan').textContent  = item.catatan || '-';

    setStatusLabel(item.status);
    highlightActiveBtn(item.status);
    modal.show();
}

function setStatusLabel(status) {
    const map = { menunggu: 'Menunggu', sedang: 'Sedang', selesai: 'Selesai' };
    const cls = { menunggu: 'badge-menunggu', sedang: 'badge-sedang', selesai: 'badge-selesai' };
    document.getElementById('d-status').innerHTML =
        `<span class="${cls[status]}">${map[status]}</span>`;
}

function highlightActiveBtn(status) {
    ['menunggu','sedang','selesai'].forEach(s => {
        const btn = document.getElementById('btn-' + s);
        btn.style.opacity  = s === status ? '1' : '0.5';
        btn.style.fontWeight = s === status ? '700' : '400';
    });
}

function updateStatus(status) {
    fetch(`/kasir/grooming/${currentId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ status })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            setStatusLabel(status);
            highlightActiveBtn(status);
            // Update badge di tabel
            const rows = document.querySelectorAll('tbody tr');
            rows.forEach(row => {
                const btn = row.querySelector('[onclick*="' + currentId + '"]');
                if (btn) {
                    const badge = row.querySelector('.badge-menunggu, .badge-sedang, .badge-selesai');
                    if (badge) {
                        badge.className = 'badge-' + status;
                        badge.textContent = status.charAt(0).toUpperCase() + status.slice(1);
                    }
                    if (status === 'selesai') {
                        const invoiceUrl = btn.closest('td').querySelector('a')?.href
                            ?? `/kasir/invoice/${currentId}`;
                        btn.closest('td').innerHTML =
                            `<a href="/kasir/invoice/${currentId}" class="btn btn-sm btn-mp-orange btn-mp-sm">Invoice</a>`;
                        modal.hide();
                    }
                }
            });
        }
    })
    .catch(() => alert('Gagal update status.'));
}
</script>
@endpush