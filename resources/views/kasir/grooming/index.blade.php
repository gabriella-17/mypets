@extends('layouts.app')

@section('title', 'Daftar Grooming')
@section('page-title', 'Grooming')

@section('content')

<div class="d-flex align-items-center justify-content-between mb-3">
    <h6 class="mb-0 fw-bold" style="color:var(--mp-blue);">Daftar Grooming</h6>
    <a href="{{ route('kasir.grooming.create') }}" class="btn btn-mp-primary btn-mp-sm">
        <i class="bi bi-plus-lg me-1"></i> Input Grooming Baru
    </a>
</div>

<div class="mp-card mb-3">
    {{-- Tab --}}
    <div style="border-bottom:1px solid var(--mp-border);">
        <div class="d-flex">
            <a href="{{ route('kasir.grooming.index', array_merge(request()->except('tab','page'), ['tab'=>'hari-ini'])) }}"
               style="padding:12px 20px; font-size:0.875rem; font-weight:600; text-decoration:none;
                      border-bottom:2px solid {{ $tab==='hari-ini' ? 'var(--mp-orange)' : 'transparent' }};
                      color:{{ $tab==='hari-ini' ? 'var(--mp-orange)' : '#6b7280' }};">
                Hari Ini
            </a>
            <a href="{{ route('kasir.grooming.index', array_merge(request()->except('tab','page'), ['tab'=>'semua'])) }}"
               style="padding:12px 20px; font-size:0.875rem; font-weight:600; text-decoration:none;
                      border-bottom:2px solid {{ $tab==='semua' ? 'var(--mp-orange)' : 'transparent' }};
                      color:{{ $tab==='semua' ? 'var(--mp-orange)' : '#6b7280' }};">
                Semua Riwayat
            </a>
        </div>
    </div>

    {{-- Filter --}}
    <div class="p-3" style="border-bottom:1px solid var(--mp-border);">
        <form method="GET" action="{{ route('kasir.grooming.index') }}" class="d-flex gap-2 flex-wrap align-items-center">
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
            <select name="status" class="form-select" style="max-width:140px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua status</option>
                <option value="menunggu" {{ $status==='menunggu'?'selected':'' }}>Menunggu</option>
                <option value="sedang"   {{ $status==='sedang'  ?'selected':'' }}>Sedang</option>
                <option value="selesai"  {{ $status==='selesai' ?'selected':'' }}>Selesai</option>
            </select>
            <select name="layanan" class="form-select" style="max-width:150px; font-size:0.855rem; border-color:#e2e6f0;">
                <option value="">Semua layanan</option>
                <option value="Grooming"   {{ $layanan==='Grooming'  ?'selected':'' }}>Grooming</option>
                <option value="Cukur"      {{ $layanan==='Cukur'     ?'selected':'' }}>Cukur</option>
                <option value="Mandi Kutu" {{ $layanan==='Mandi Kutu'?'selected':'' }}>Mandi Kutu</option>
                <option value="Sisip"      {{ $layanan==='Sisip'     ?'selected':'' }}>Sisip</option>
                <option value="Kuku"       {{ $layanan==='Kuku'      ?'selected':'' }}>Kuku</option>
                <option value="Telinga"    {{ $layanan==='Telinga'   ?'selected':'' }}>Telinga</option>
            </select>
            <button type="submit" class="btn btn-mp-primary btn-mp-sm">Tampilkan</button>
            @if($search||$status||$layanan)
                <a href="{{ route('kasir.grooming.index',['tab'=>$tab]) }}"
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
                    @if($tab==='semua')<th>Tanggal</th>@endif
                    <th>Nama Hewan</th>
                    <th>Pemilik</th>
                    <th>Layanan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($groomings as $g)
                <tr>
                    <td class="ps-4" style="font-family:monospace; font-size:0.8rem;">{{ $g->no_invoice }}</td>
                    @if($tab==='semua')
                    <td style="font-size:0.82rem; color:#6b7280;">{{ $g->created_at->format('d M') }}</td>
                    @endif
                    <td style="font-weight:600;">{{ $g->hewan->nama_hewan }}</td>
                    <td style="color:#6b7280;">{{ $g->customer->nama_pemilik }}</td>
                    <td>
                        @foreach($g->layanan as $l)
                        <span class="badge me-1"
                              style="background:#eef1f8; color:var(--mp-blue); font-size:0.72rem; padding:3px 7px; border-radius:4px;">
                            {{ $l }}
                        </span>
                        @endforeach
                    </td>
                    <td>
                        @if($g->status==='menunggu') <span class="badge-menunggu">Menunggu</span>
                        @elseif($g->status==='sedang') <span class="badge-sedang">Sedang</span>
                        @else <span class="badge-selesai">Selesai</span>
                        @endif
                    </td>
                    <td>
                        @if($g->status==='selesai')
                            <a href="{{ route('kasir.invoice.show', $g->id) }}"
                               class="btn btn-mp-orange btn-mp-sm">Invoice</a>
                        @else
                            <button class="btn btn-mp-sm"
                                    style="background:#eef1f8; color:var(--mp-blue); border:none;"
                                    onclick="bukaDetail({{ $g->id }})">Detail</button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $tab==='semua' ? 7 : 6 }}" class="text-center py-5" style="color:#9ca3af;">
                        <i class="bi bi-inbox" style="font-size:2rem; display:block; margin-bottom:8px;"></i>
                        {{ $tab==='hari-ini' ? 'Belum ada transaksi grooming hari ini' : 'Belum ada data grooming' }}
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($groomings->hasPages())
    <div class="p-3 d-flex justify-content-end">
        {{ $groomings->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

{{-- Modal Detail --}}
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:12px; border:none; box-shadow:0 8px 32px rgba(0,0,0,0.12);">
            <div class="modal-header" style="border-bottom:1px solid #e2e6f0; padding:16px 20px;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" style="color:var(--mp-blue);">Detail Layanan</h6>
                    <div id="d-invoice-sub" style="font-size:0.75rem; color:#9ca3af; font-family:monospace;"></div>
                </div>
                <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <table class="table table-borderless mb-0" style="font-size:0.875rem;">
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:12px 20px; width:42%;">Layanan</td>
                        <td style="font-weight:600; padding:12px 20px; text-align:right;" id="d-layanan"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:12px 20px;">Total Harga</td>
                        <td style="font-weight:700; padding:12px 20px; text-align:right; color:var(--mp-blue);" id="d-harga"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:12px 20px;">Metode Bayar</td>
                        <td style="padding:12px 20px; text-align:right;" id="d-bayar"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:12px 20px;">Tanggal</td>
                        <td style="padding:12px 20px; text-align:right; font-size:0.82rem; color:#6b7280;" id="d-tanggal"></td>
                    </tr>
                    <tr style="border-bottom:1px solid #f3f4f6;">
                        <td style="color:#6b7280; padding:12px 20px;">Status Saat Ini</td>
                        <td style="padding:12px 20px; text-align:right;" id="d-status"></td>
                    </tr>
                    <tr>
                        <td style="color:#6b7280; padding:12px 20px;">Catatan</td>
                        <td style="padding:12px 20px; text-align:right; font-size:0.8rem; color:#6b7280;" id="d-catatan"></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer" style="border-top:1px solid #e2e6f0; padding:12px 20px; display:block;">
                <div style="font-size:0.75rem; color:#9ca3af; margin-bottom:8px;">Update status:</div>
                <div class="d-flex gap-2">
                    <button id="btn-menunggu" class="btn btn-sm flex-fill"
                            style="background:#fef3c7; color:#92400e; border:none; border-radius:6px; padding:8px;"
                            onclick="updateStatus('menunggu')">Menunggu</button>
                    <button id="btn-sedang" class="btn btn-sm flex-fill"
                            style="background:#ffedd5; color:#9a3412; border:none; border-radius:6px; padding:8px;"
                            onclick="updateStatus('sedang')">Sedang</button>
                    <button id="btn-selesai" class="btn btn-sm flex-fill"
                            style="background:#d1fae5; color:#065f46; border:none; border-radius:6px; padding:8px;"
                            onclick="updateStatus('selesai')">Selesai</button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
let currentId = null;
const modal   = new bootstrap.Modal(document.getElementById('modalDetail'));
const dataMap = @json($groomings->keyBy('id'));

function bukaDetail(id) {
    const item = dataMap[id];
    if (!item) return;
    currentId = id;
    document.getElementById('d-invoice-sub').textContent = item.no_invoice;
    document.getElementById('d-layanan').textContent = Array.isArray(item.layanan) ? item.layanan.join(', ') : item.layanan;
    document.getElementById('d-harga').textContent   = 'Rp ' + Number(item.total_harga).toLocaleString('id-ID');
    document.getElementById('d-bayar').textContent   = item.metode_bayar;
    document.getElementById('d-tanggal').textContent = item.created_at ? item.created_at.substring(0,10) : '-';
    document.getElementById('d-catatan').textContent = item.catatan || '-';
    setStatus(item.status);
    modal.show();
}

function setStatus(s) {
    const map = {menunggu:'Menunggu', sedang:'Sedang', selesai:'Selesai'};
    const cls = {menunggu:'badge-menunggu', sedang:'badge-sedang', selesai:'badge-selesai'};
    document.getElementById('d-status').innerHTML = `<span class="${cls[s]}">${map[s]}</span>`;
    ['menunggu','sedang','selesai'].forEach(x => {
        const b = document.getElementById('btn-'+x);
        b.style.opacity    = x===s ? '1'   : '0.5';
        b.style.fontWeight = x===s ? '700' : '400';
    });
}

function updateStatus(status) {
    fetch(`/kasir/grooming/${currentId}/status`, {
        method: 'PATCH',
        headers: {'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name="csrf-token"]').content},
        body: JSON.stringify({status})
    })
    .then(r => r.json())
    .then(res => {
        if (res.success) {
            setStatus(status);
            if (status === 'selesai') { setTimeout(() => { modal.hide(); location.reload(); }, 600); }
        }
    })
    .catch(() => alert('Gagal update status.'));
}
</script>
@endpush
