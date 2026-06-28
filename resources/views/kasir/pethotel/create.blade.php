@extends('layouts.app')

@section('title', 'Input Penitipan')
@section('page-title', 'Pet Hotel')

@section('content')

<nav style="font-size:0.8rem; margin-bottom:12px;">
    <a href="{{ route('kasir.pethotel.index') }}" style="color:var(--mp-blue); text-decoration:none;">Pet Hotel</a>
    <span style="color:#9ca3af; margin:0 6px;">›</span>
    <span style="color:#6b7280;">Input Penitipan / Pet Hotel</span>
</nav>

<form method="POST" action="{{ route('kasir.pethotel.store') }}" id="formHotel">
@csrf

<div class="row g-3">

    {{-- KOLOM KIRI --}}
    <div class="col-lg-5">

        {{-- Cari Customer --}}
        <div class="mp-card mb-3">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-search me-2"></i>Cari Customer</span>
            </div>
            <div class="p-3">
                <input type="text" id="searchCustomer" class="form-control mb-2"
                       placeholder="Ketik nama atau no. telepon..."
                       autocomplete="off" style="font-size:0.855rem;">
                <div id="dropdownCustomer"
                     style="display:none; position:absolute; z-index:999; background:#fff;
                            border:1px solid #e2e6f0; border-radius:8px; width:320px;
                            box-shadow:0 4px 16px rgba(0,0,0,0.08); max-height:180px; overflow-y:auto;"></div>

                <div id="customerSelected" style="display:none;">
                    <div class="d-flex align-items-center gap-2 p-2"
                         style="background:#eef1f8; border-radius:8px; border:1.5px solid var(--mp-blue);">
                        <div style="width:32px; height:32px; background:var(--mp-orange); border-radius:50%;
                                    display:flex; align-items:center; justify-content:center; color:#fff;
                                    font-weight:700; font-size:0.75rem; flex-shrink:0;" id="customerAvatar"></div>
                        <div style="flex:1; min-width:0;">
                            <div style="font-weight:600; font-size:0.855rem;" id="customerNama"></div>
                            <div style="font-size:0.72rem; color:#6b7280;" id="customerInfo"></div>
                        </div>
                        <button type="button" onclick="resetCustomer()"
                                style="background:none; border:none; color:#9ca3af; cursor:pointer; padding:0;">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                    <input type="hidden" name="customer_id" id="customer_id">
                </div>

                <div class="mt-2">
                    <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">
                        <i class="bi bi-heart-pulse me-1" style="color:var(--mp-orange);"></i> Pilih Hewan
                    </label>
                    <select name="hewan_id" id="hewan_id"
                            class="form-select @error('hewan_id') is-invalid @enderror"
                            style="font-size:0.855rem;" disabled>
                        <option value="">— Pilih customer dulu —</option>
                    </select>
                    @error('hewan_id')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>

        {{-- Syarat Penitipan --}}
        <div class="mp-card mb-3">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;">
                    <i class="bi bi-clipboard-check me-2"></i>Syarat Penitipan
                    <span style="background:#fef3c7; color:#92400e; font-size:0.65rem;
                                 padding:2px 7px; border-radius:4px; font-weight:600; margin-left:4px;">wajib</span>
                </span>
            </div>
            <div class="p-3">
                <div class="d-flex flex-column gap-2">
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:0.855rem;">
                        <input type="checkbox" name="sudah_vaksin" value="1"
                               class="form-check-input" style="width:16px; height:16px;">
                        Hewan sudah vaksin minimal 2 kali
                    </label>
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:0.855rem;">
                        <input type="checkbox" name="sudah_ttd_surat" value="1"
                               class="form-check-input" style="width:16px; height:16px;">
                        Customer sudah tanda tangan surat perjanjian
                    </label>
                    <label class="d-flex align-items-center gap-2" style="cursor:pointer; font-size:0.855rem;">
                        <input type="checkbox" name="dp_diterima" value="1"
                               class="form-check-input" style="width:16px; height:16px;">
                        DP pembayaran sudah diterima
                    </label>
                </div>
            </div>
        </div>

        {{-- Pembayaran DP --}}
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-wallet2 me-2"></i>Pembayaran DP</span>
            </div>
            <div class="p-3">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">DP Dibayar</label>
                        <input type="number" name="dp_dibayar" id="dp_dibayar"
                               class="form-control form-control-sm @error('dp_dibayar') is-invalid @enderror"
                               placeholder="0" min="0"
                               value="{{ old('dp_dibayar', 0) }}" oninput="hitungSisa()">
                        @error('dp_dibayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Metode Bayar DP</label>
                        <select name="metode_bayar_dp" class="form-select form-select-sm">
                            <option value="">Pilih...</option>
                            <option value="BCA"   {{ old('metode_bayar_dp')==='BCA'  ?'selected':'' }}>BCA</option>
                            <option value="QRIS"  {{ old('metode_bayar_dp')==='QRIS' ?'selected':'' }}>QRIS</option>
                            <option value="tunai" {{ old('metode_bayar_dp')==='tunai'?'selected':'' }}>Tunai</option>
                        </select>
                    </div>
                </div>
                <div id="sisaInfo" style="font-size:0.75rem; color:var(--mp-orange); margin-top:8px; font-weight:500;"></div>
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-lg-7">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-calendar-week me-2"></i>Jadwal & Rincian</span>
            </div>
            <div class="p-3">

                {{-- Tanggal --}}
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Tanggal Masuk</label>
                        <input type="date" name="tgl_masuk" id="tgl_masuk"
                               class="form-control form-control-sm @error('tgl_masuk') is-invalid @enderror"
                               value="{{ old('tgl_masuk', date('Y-m-d')) }}" onchange="hitungHari()">
                        @error('tgl_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Tanggal Keluar</label>
                        <input type="date" name="tgl_keluar" id="tgl_keluar"
                               class="form-control form-control-sm @error('tgl_keluar') is-invalid @enderror"
                               value="{{ old('tgl_keluar') }}" onchange="hitungHari()">
                        @error('tgl_keluar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <div id="infoHari" style="font-size:0.75rem; color:#6b7280;"></div>
                    </div>
                </div>

                {{-- Kategori otomatis --}}
                <div class="p-2 mb-3 d-flex align-items-center justify-content-between"
                     style="background:#f9fafb; border-radius:8px; border:1px solid var(--mp-border);">
                    <div>
                        <div style="font-size:0.8rem; font-weight:600;">Kategori penitipan</div>
                        <div id="kategoriLabel" style="font-size:0.72rem; color:#9ca3af;">— pilih hewan dulu —</div>
                    </div>
                    <div id="kategoriDisplay" style="font-size:0.875rem; font-weight:700; color:var(--mp-blue);"></div>
                </div>
                <input type="hidden" name="kategori" id="kategori">
                <input type="hidden" name="tarif_per_malam" id="tarif_per_malam">

                {{-- Rincian Harga --}}
                <div class="p-3" style="background:#eef1f8; border-radius:8px; border:1px solid #c7d2fe;">
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.835rem;">
                        <span style="color:#6b7280;">Tarif per malam</span>
                        <span id="displayTarif" style="font-weight:600;">—</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2" style="font-size:0.835rem;">
                        <span style="color:#6b7280;">Jumlah hari</span>
                        <span id="displayHari" style="font-weight:600;">—</span>
                    </div>
                    <div class="d-flex justify-content-between pt-2" style="border-top:1px solid #c7d2fe;">
                        <span style="font-weight:600; font-size:0.875rem; color:var(--mp-blue);">
                            Total
                            <span style="background:#d1fae5; color:#065f46; font-size:0.62rem;
                                         padding:2px 6px; border-radius:4px; margin-left:4px;">otomatis</span>
                        </span>
                        <span style="font-weight:700; font-size:1.2rem; color:var(--mp-blue);" id="displayTotal">Rp 0</span>
                    </div>
                </div>
                <input type="hidden" name="total_harga" id="total_harga" value="0">

            </div>
        </div>
    </div>

</div>

{{-- Tombol Aksi --}}
<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('kasir.pethotel.index') }}"
       class="btn btn-sm btn-mp-sm" style="background:#f3f4f6; color:#374151; border:none;">
        Batal
    </a>
    <button type="submit" class="btn btn-mp-primary btn-mp-sm">
        <i class="bi bi-save me-1"></i> Simpan & Buat Invoice
    </button>
</div>

</form>

@endsection

@push('scripts')
<script>
const allCustomers = @json($customers);
const tarifMap = { small: 70000, medium: 100000, large: 150000 };

document.getElementById('searchCustomer').addEventListener('input', function() {
    const q  = this.value.trim().toLowerCase();
    const dd = document.getElementById('dropdownCustomer');
    if (q.length < 2) { dd.style.display = 'none'; return; }
    const filtered = allCustomers.filter(c =>
        c.nama_pemilik.toLowerCase().includes(q) || c.no_telepon.includes(q));
    if (!filtered.length) { dd.style.display = 'none'; return; }
    dd.innerHTML = filtered.map(c => `
        <div onclick="pilihCustomer(${c.id})"
             style="padding:9px 14px; cursor:pointer; border-bottom:1px solid #f3f4f6; font-size:0.835rem;"
             onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='#fff'">
            <div style="font-weight:600;">${c.nama_pemilik}</div>
            <div style="font-size:0.72rem; color:#6b7280;">${c.no_telepon} · ${c.hewan.length} hewan</div>
        </div>`).join('');
    dd.style.display = 'block';
});

function pilihCustomer(id) {
    const c = allCustomers.find(x => x.id == id);
    if (!c) return;
    document.getElementById('dropdownCustomer').style.display = 'none';
    document.getElementById('searchCustomer').style.display   = 'none';
    document.getElementById('customerSelected').style.display = 'block';
    document.getElementById('customer_id').value  = c.id;
    document.getElementById('customerAvatar').textContent = c.nama_pemilik.substring(0,2).toUpperCase();
    document.getElementById('customerNama').textContent   = c.nama_pemilik;
    document.getElementById('customerInfo').textContent   = c.no_telepon + ' · ' + c.hewan.length + ' hewan';

    const sel = document.getElementById('hewan_id');
    sel.disabled  = false;
    sel.innerHTML = '<option value="">— Pilih hewan —</option>' +
        c.hewan.map(h => `<option value="${h.id}" data-berat="${h.berat}">${h.nama_hewan} — ${h.jenis_hewan}, ${h.berat} kg</option>`).join('');
    if (c.hewan.length === 1) { sel.value = c.hewan[0].id; setKategori(c.hewan[0].berat); }
    sel.addEventListener('change', function() {
        const opt = this.selectedOptions[0];
        if (opt?.dataset.berat) setKategori(parseFloat(opt.dataset.berat));
    });
}

function setKategori(berat) {
    let kat = 'small';
    if (berat > 15) kat = 'large'; else if (berat > 8) kat = 'medium';
    const t = tarifMap[kat];
    document.getElementById('kategori').value         = kat;
    document.getElementById('tarif_per_malam').value  = t;
    document.getElementById('kategoriLabel').textContent = kat==='small'  ? 'Small (1–8 kg) — Rp 70.000/malam'
                                                         : kat==='medium' ? 'Medium (8–15 kg) — Rp 100.000/malam'
                                                         :                  'Large (>15 kg) — Rp 150.000/malam';
    document.getElementById('kategoriDisplay').textContent = kat.charAt(0).toUpperCase() + kat.slice(1);
    document.getElementById('displayTarif').textContent    = 'Rp ' + t.toLocaleString('id-ID');
    hitungHari();
}

function hitungHari() {
    const masuk  = document.getElementById('tgl_masuk').value;
    const keluar = document.getElementById('tgl_keluar').value;
    const t      = parseInt(document.getElementById('tarif_per_malam').value) || 0;
    if (!masuk || !keluar || !t) return;
    const hari = Math.round((new Date(keluar) - new Date(masuk)) / 86400000);
    if (hari <= 0) { document.getElementById('infoHari').textContent = '⚠ Tanggal keluar harus setelah tanggal masuk'; return; }
    const total = hari * t;
    document.getElementById('infoHari').textContent     = '✓ ' + hari + ' hari menginap';
    document.getElementById('displayHari').textContent  = hari + ' hari';
    document.getElementById('displayTotal').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total_harga').value        = total;
    hitungSisa();
}

function hitungSisa() {
    const total = parseInt(document.getElementById('total_harga').value) || 0;
    const dp    = parseInt(document.getElementById('dp_dibayar').value)  || 0;
    const sisa  = total - dp;
    document.getElementById('sisaInfo').textContent = total > 0
        ? 'Sisa Rp ' + sisa.toLocaleString('id-ID') + ' dilunasi saat penjemputan'
        : '';
}

function resetCustomer() {
    document.getElementById('searchCustomer').style.display   = 'block';
    document.getElementById('searchCustomer').value           = '';
    document.getElementById('customerSelected').style.display = 'none';
    document.getElementById('customer_id').value              = '';
    const sel = document.getElementById('hewan_id');
    sel.innerHTML = '<option value="">— Pilih customer dulu —</option>';
    sel.disabled  = true;
}

document.addEventListener('click', e => {
    if (!e.target.closest('#searchCustomer') && !e.target.closest('#dropdownCustomer'))
        document.getElementById('dropdownCustomer').style.display = 'none';
});
</script>
@endpush