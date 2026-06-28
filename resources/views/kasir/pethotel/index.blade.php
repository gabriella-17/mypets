@extends('layouts.app')

@section('title', 'Daftar Pet Hotel')
@section('page-title', 'Pet Hotel')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="mb-0 fw-bold" style="color:var(--mp-blue);">Daftar Pet Hotel</h6>
    <a href="{{ route('kasir.pethotel.create') }}" class="btn btn-mp-primary btn-mp-sm">
        <i class="bi bi-plus-lg me-1"></i> Input Penitipan Baru
    </a>
</div>

<div class="mp-card mb-3">
    {{-- Tab --}}
    <div style="border-bottom:1px solid var(--mp-border);">
        <div class="d-flex">
            <a href="{{ route('kasir.pethotel.index', array_merge(request()->except('tab','page'), ['tab'=>'menginap'])) }}"
               style="padding:12px 20px; font-size:0.875rem; font-weight:600; text-decoration:none;
                      border-bottom:2px solid {{ $tab==='menginap' ? 'var(--mp-orange)' : 'transparent' }};
                      color:{{ $tab==='menginap' ? 'var(--mp-orange)' : '#6b7280' }};">
                Sedang Menginap
            </a>
            <a href="{{ route('kasir.pethotel.index', array_merge(request()->except('tab','page'), ['tab'=>'semua'])) }}"
               style="padding:12px 20px; font-size:0.875rem; font-weight:600; text-decoration:none;
                      border-bottom:2px solid {{ $tab==='semua' ? 'var(--mp-orange)' : 'transparent' }};
                      color:{{ $tab==='semua' ? 'var(--mp-orange)' : '#6b7280' }};">
                Semua Riwayat
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="p-3" style="border-bottom:1px solid var(--mp-border);">
        <form method="GET" action="{{ route('kasir.pethotel.index') }}" class="d-flex gap-2 flex-wrap align-items-center">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <div class="input-group" style="max-width:260px;">
                <span class="input-group-text" style="background:#fff; border-color:#e2e6f0; color:#9ca3af; font-size:0.85rem;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control"
                       style="border-color:#e2e6f0; font-size:0.855rem;"
                       placeholder="Cari nama hewan atau pemilik..."
                       value="{{ $search ?? '' }}">
            </div>
            <select name="kategori" class="form-select" style="max-width:150px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua kategori</option>
                <option value="small"  {{ $kategori==='small' ?'selected':'' }}>Small (1–8 kg)</option>
                <option value="medium" {{ $kategori==='medium'?'selected':'' }}>Medium (8–15 kg)</option>
                <option value="large"  {{ $kategori==='large' ?'selected':'' }}>Large (>15 kg)</option>
            </select>
            <select name="status" class="form-select" style="max-width:140px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua status</option>
                <option value="dp"    {{ $status==='dp'   ?'selected':'' }}>DP</option>
                <option value="lunas" {{ $status==='lunas'?'selected':'' }}>Lunas</option>
            </select>
            <button type="submit" class="btn btn-mp-primary btn-mp-sm">Tampilkan</button>
            @if($search||$kategori||$status)
                <a href="{{ route('kasir.pethotel.index',['tab'=>$tab]) }}"
                   style="font-size:0.8rem; color:#6b7280; text-decoration:none;">Reset</a>
            @endif
        </form>
    </div>

    {{-- Tabel --}}
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Nama Hewan</th>
                    <th>Pemilik</th>
                    <th>Kategori</th>
                    <th>Tgl Masuk</th>
                    <th>Tgl Keluar</th>
                    <th>Status Bayar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hotels as $h)
                <tr>
                    <td class="ps-4" style="font-weight:600;">{{ $h->hewan->nama_hewan }}</td>
                    <td style="color:#6b7280;">{{ $h->customer->nama_pemilik }}</td>
                    <td>
                        <span class="badge"
                              style="background:{{ $h->kategori==='small' ? '#eef1f8' : ($h->kategori==='medium' ? '#fff4ed' : '#fef3c7') }};
                                     color:{{ $h->kategori==='small' ? 'var(--mp-blue)' : ($h->kategori==='medium' ? 'var(--mp-orange)' : '#92400e') }};
                                     font-size:0.72rem; padding:3px 8px; border-radius:4px; text-transform:capitalize;">
                            {{ ucfirst($h->kategori) }}
                        </span>
                    </td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($h->tgl_masuk)->format('d M Y') }}</td>
                    <td style="font-size:0.82rem;">{{ \Carbon\Carbon::parse($h->tgl_keluar)->format('d M Y') }}</td>
                    <td>
                        @if($h->status_bayar==='lunas')
                            <span class="badge-lunas">Lunas</span>
                        @else
                            <span class="badge-dp">DP</span>
                        @endif
                    </td>
                    <td>
                        @if($h->status_bayar==='lunas')
                            <a href="{{ route('kasir.invoice.show', $h->id) }}"
                               class="btn btn-mp-orange btn-mp-sm">Invoice</a>
                        @else
                            <button class="btn btn-mp-sm"
                                    style="background:#eef1f8; color:var(--mp-blue); border:none;"
                                    onclick="bukaDetail({{ $h->id }})">Detail</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center py-5" style="color:#9ca3af;">
                        <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                        {{ $tab==='menginap' ? 'Tidak ada hewan yang sedang menginap' : 'Belum ada data penitipan' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($hotels->hasPages())
    <div class="p-3 d-flex justify-content-end">
        {{ $hotels->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:16px 20px;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" style="color:var(--mp-blue);">Detail Penitipan</h6>
                    <div id="d-invoice" style="font-size:0.75rem; color:#9ca3af; font-family:monospace;"></div>
                </div>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-borderless mb-0" style="font-size:0.875rem;">
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:11px 20px; width:42%;">Tanggal Keluar</td>
                        <td style="padding:11px 20px; text-align:right; font-weight:600;" id="d-tgl-keluar"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:11px 20px;">Jumlah Hari</td>
                        <td style="padding:11px 20px; text-align:right;" id="d-hari"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6; background:#f9fafb;">
                        <td colspan="2" style="padding:8px 20px; font-size:0.75rem; color:#6b7280; font-weight:600;">
                            RINCIAN PEMBAYARAN
                        </td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:11px 20px;">Tarif per malam</td>
                        <td style="padding:11px 20px; text-align:right;" id="d-tarif"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:11px 20px;">Total</td>
                        <td style="padding:11px 20px; text-align:right; font-weight:700; color:var(--mp-blue);" id="d-total"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:11px 20px;">DP dibayar</td>
                        <td style="padding:11px 20px; text-align:right;" id="d-dp"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280; padding:11px 20px;">Sisa pembayaran</td>
                        <td style="padding:11px 20px; text-align:right; font-weight:600; color:#e8611a;" id="d-sisa"></td>
                    </tr>
                </table>
            </div>
            {{-- Update Tanggal Keluar --}}
            <div class="p-3" style="border-top:1px solid #e2e6f0; background:#f9fafb; border-radius:0 0 12px 12px;">
                <div style="font-size:0.75rem; color:#6b7280; margin-bottom:8px; font-weight:600;">
                    Perpanjang / ubah tanggal keluar:
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <input type="date" id="inputTglKeluar" class="form-control form-control-sm"
                           style="max-width:160px; font-size:0.855rem; border-color:#e2e6f0;">
                    <button onclick="updateTanggal()"
                            class="btn btn-mp-primary btn-mp-sm">
                        Simpan
                    </button>
                </div>
                <div id="updateInfo" style="font-size:0.75rem; color:#9ca3af; margin-top:6px;"></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentId = null;
const modal   = new bootstrap.Modal(document.getElementById('modalDetail'));
const dataMap = @json($hotels->keyBy('id'));

function fmt(n) { return 'Rp ' + Number(n).toLocaleString('id-ID'); }

function bukaDetail(id) {
    const item = dataMap[id];
    if (!item) return;
    currentId = id;

    document.getElementById('d-invoice').textContent    = item.no_invoice;
    document.getElementById('d-tgl-keluar').textContent = item.tgl_keluar;
    document.getElementById('d-tarif').textContent      = fmt(item.tarif_per_malam);
    document.getElementById('d-total').textContent      = fmt(item.total_harga);
    document.getElementById('d-dp').textContent         = fmt(item.dp_dibayar);

    const hari = Math.round((new Date(item.tgl_keluar) - new Date(item.tgl_masuk)) / 86400000);
    document.getElementById('d-hari').textContent = hari + ' hari';
    document.getElementById('d-sisa').textContent = fmt(item.total_harga - item.dp_dibayar);
    document.getElementById('inputTglKeluar').value = item.tgl_keluar;
    document.getElementById('updateInfo').textContent   = '';

    modal.show();
}

function updateTanggal() {
    const tgl = document.getElementById('inputTglKeluar').value;
    if (!tgl) return;

    fetch(`/kasir/pethotel/${currentId}/tanggal`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
        },
        body: JSON.stringify({ tgl_keluar: tgl })
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            document.getElementById('d-tgl-keluar').textContent = tgl;
            document.getElementById('d-hari').textContent       = res.jumlah_hari + ' hari';
            document.getElementById('d-total').textContent      = fmt(res.total_harga);
            const dp = dataMap[currentId].dp_dibayar;
            document.getElementById('d-sisa').textContent       = fmt(res.total_harga - dp);
            document.getElementById('updateInfo').textContent   = '✓ Tanggal berhasil diperbarui';
        }
    })
    .catch(() => alert('Gagal update tanggal.'));
}
</script>
@endpush
