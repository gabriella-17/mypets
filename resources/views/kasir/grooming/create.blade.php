@extends('layouts.app')

@section('title', 'Input Grooming')
@section('page-title', 'Grooming')

@section('content')

<nav style="font-size:0.8rem; margin-bottom:12px;">
    <a href="{{ route('kasir.grooming.index') }}" style="color:var(--mp-blue); text-decoration:none;">Grooming</a>
    <span style="color:#9ca3af; margin:0 6px;">›</span>
    <span style="color:#6b7280;">Input Transaksi Grooming</span>
</nav>

<form method="POST" action="{{ route('kasir.grooming.store') }}" id="formGrooming">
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
                            border:1px solid #e2e6f0; border-radius:8px; width:340px;
                            box-shadow:0 4px 16px rgba(0,0,0,0.08); max-height:180px; overflow-y:auto;"></div>

                <div id="customerSelected" style="display:none;">
                    <div class="d-flex align-items-center gap-2 p-2"
                         style="background:#eef1f8; border-radius:8px; border:1.5px solid var(--mp-blue);">
                        <div style="width:32px; height:32px; background:var(--mp-orange); border-radius:50%;
                                    display:flex; align-items:center; justify-content:center; color:#fff;
                                    font-weight:700; font-size:0.75rem; flex-shrink:0;" id="customerAvatar"></div>
                        <div style="flex:1; min-width:0;">
                            <div style="font-weight:600; font-size:0.855rem; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" id="customerNama"></div>
                            <div style="font-size:0.72rem; color:#6b7280;" id="customerInfo"></div>
                        </div>
                        <button type="button" onclick="resetCustomer()"
                                style="background:none; border:none; color:#9ca3af; cursor:pointer; padding:0;">
                            <i class="bi bi-x-circle"></i>
                        </button>
                    </div>
                    <input type="hidden" name="customer_id" id="customer_id">
                </div>

                {{-- Pilih Hewan --}}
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

        {{-- Pembayaran --}}
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-wallet2 me-2"></i>Pembayaran</span>
            </div>
            <div class="p-3">
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Metode Bayar</label>
                        <select name="metode_bayar" class="form-select form-select-sm @error('metode_bayar') is-invalid @enderror">
                            <option value="">Pilih...</option>
                            <option value="BCA"   {{ old('metode_bayar')==='BCA'  ?'selected':'' }}>BCA</option>
                            <option value="QRIS"  {{ old('metode_bayar')==='QRIS' ?'selected':'' }}>QRIS</option>
                            <option value="tunai" {{ old('metode_bayar')==='tunai'?'selected':'' }}>Tunai</option>
                        </select>
                        @error('metode_bayar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Status</label>
                        <select name="status" class="form-select form-select-sm @error('status') is-invalid @enderror">
                            <option value="menunggu" {{ old('status','menunggu')==='menunggu'?'selected':'' }}>Menunggu</option>
                            <option value="sedang"   {{ old('status')==='sedang'  ?'selected':'' }}>Sedang</option>
                            <option value="selesai"  {{ old('status')==='selesai' ?'selected':'' }}>Selesai</option>
                        </select>
                        @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">
                            Catatan <span style="color:#9ca3af; font-weight:400;">(opsional)</span>
                        </label>
                        <input type="text" name="catatan" class="form-control form-control-sm"
                               placeholder="Misal: hewan sensitif..."
                               value="{{ old('catatan') }}">
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- KOLOM KANAN --}}
    <div class="col-lg-7">
        <div class="mp-card">
            <div class="mp-card-header" style="padding:12px 16px;">
                <span style="font-size:0.875rem;"><i class="bi bi-scissors me-2"></i>Pilih Layanan</span>
            </div>
            <div class="p-3">

                {{-- Layanan Pills --}}
                <div style="font-size:0.78rem; color:#6b7280; margin-bottom:8px;">Bisa pilih lebih dari 1 sekaligus</div>
                <div class="d-flex gap-2 flex-wrap mb-3" id="layananPills">
                    @foreach(['Grooming','Cukur','Mandi Kutu','Sisip','Kuku','Telinga'] as $lyr)
                    <label class="layanan-pill" style="cursor:pointer;">
                        <input type="checkbox" name="layanan[]" value="{{ $lyr }}"
                               class="layanan-cb" style="display:none;"
                               {{ is_array(old('layanan')) && in_array($lyr, old('layanan')) ? 'checked' : '' }}>
                        <span class="pill-label" style="display:inline-block; padding:5px 14px; border-radius:20px;
                              border:1.5px solid #e2e6f0; font-size:0.82rem; transition:all 0.15s;
                              background:#fff; color:#374151; user-select:none;">{{ $lyr }}</span>
                    </label>
                    @endforeach
                </div>
                @error('layanan')<div class="text-danger mb-2" style="font-size:0.78rem;">{{ $message }}</div>@enderror

                {{-- Jenis Bulu & Ukuran --}}
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Jenis Bulu</label>
                        <select name="jenis_bulu" id="jenis_bulu" class="form-select form-select-sm">
                            <option value="">Short / Long Hair</option>
                            <option value="short_hair" {{ old('jenis_bulu')==='short_hair'?'selected':'' }}>Short Hair</option>
                            <option value="long_hair"  {{ old('jenis_bulu')==='long_hair' ?'selected':'' }}>Long Hair</option>
                        </select>
                    </div>
                    <div class="col-6">
                        <label class="form-label" style="font-size:0.8rem; font-weight:600; margin-bottom:4px;">Ukuran</label>
                        <select name="ukuran" id="ukuran" class="form-select form-select-sm">
                            <option value="">S / M / L / XL / XXL</option>
                            <option value="S"   {{ old('ukuran')==='S'  ?'selected':'' }}>S (1–4 kg)</option>
                            <option value="M"   {{ old('ukuran')==='M'  ?'selected':'' }}>M (4–8 kg)</option>
                            <option value="L"   {{ old('ukuran')==='L'  ?'selected':'' }}>L (8–15 kg)</option>
                            <option value="XL"  {{ old('ukuran')==='XL' ?'selected':'' }}>XL (15–25 kg)</option>
                            <option value="XXL" {{ old('ukuran')==='XXL'?'selected':'' }}>XXL (>25 kg)</option>
                        </select>
                    </div>
                </div>

                {{-- Total Harga --}}
                <div class="d-flex align-items-center justify-content-between p-3"
                     style="background:#eef1f8; border-radius:8px; border:1px solid #c7d2fe;">
                    <div>
                        <div style="font-size:0.82rem; font-weight:600; color:var(--mp-blue);">
                            Total Harga
                            <span style="background:#d1fae5; color:#065f46; font-size:0.65rem;
                                         padding:2px 6px; border-radius:4px; margin-left:4px;">otomatis</span>
                        </div>
                        <div style="font-size:0.7rem; color:#6b7280;">layanan + ukuran + jenis bulu</div>
                    </div>
                    <div style="font-size:1.4rem; font-weight:700; color:var(--mp-blue);" id="totalDisplay">Rp 0</div>
                </div>
                <input type="hidden" name="total_harga" id="total_harga" value="{{ old('total_harga', 0) }}">
                @error('total_harga')<div class="text-danger" style="font-size:0.78rem;">{{ $message }}</div>@enderror

            </div>
        </div>
    </div>

</div>

{{-- Tombol Aksi --}}
<div class="d-flex justify-content-end gap-2 mt-3">
    <a href="{{ route('kasir.grooming.index') }}"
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
const harga = {
    'Grooming':   { S:50000, M:75000,  L:100000, XL:130000, XXL:160000 },
    'Cukur':      { S:30000, M:45000,  L:60000,  XL:80000,  XXL:100000 },
    'Mandi Kutu': { S:40000, M:60000,  L:80000,  XL:100000, XXL:120000 },
    'Sisip':      { S:20000, M:30000,  L:40000,  XL:50000,  XXL:60000  },
    'Kuku':       { S:15000, M:20000,  L:25000,  XL:30000,  XXL:35000  },
    'Telinga':    { S:15000, M:20000,  L:25000,  XL:30000,  XXL:35000  },
};
const longHairAdd = { S:20000, M:30000, L:40000, XL:50000, XXL:60000 };

function hitungHarga() {
    const layanan   = [...document.querySelectorAll('.layanan-cb:checked')].map(c => c.value);
    const ukuran    = document.getElementById('ukuran').value;
    const jenisBulu = document.getElementById('jenis_bulu').value;
    let total = 0;
    if (ukuran) {
        layanan.forEach(l => { if (harga[l]?.[ukuran]) total += harga[l][ukuran]; });
        if (jenisBulu === 'long_hair' && longHairAdd[ukuran]) total += longHairAdd[ukuran];
    }
    document.getElementById('totalDisplay').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('total_harga').value = total;
}

document.querySelectorAll('.layanan-cb').forEach(cb => {
    const span = cb.nextElementSibling;
    function updatePill() {
        span.style.background  = cb.checked ? 'var(--mp-blue)' : '#fff';
        span.style.color       = cb.checked ? '#fff' : '#374151';
        span.style.borderColor = cb.checked ? 'var(--mp-blue)' : '#e2e6f0';
        hitungHarga();
    }
    cb.addEventListener('change', updatePill);
    updatePill();
});
document.getElementById('ukuran').addEventListener('change', hitungHarga);
document.getElementById('jenis_bulu').addEventListener('change', hitungHarga);

const allCustomers = @json($customers);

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
    if (c.hewan.length === 1) { sel.value = c.hewan[0].id; autoUkuran(c.hewan[0].berat); }
    sel.addEventListener('change', function() {
        const opt = this.selectedOptions[0];
        if (opt?.dataset.berat) autoUkuran(parseFloat(opt.dataset.berat));
    });
}

function autoUkuran(berat) {
    let u = 'S';
    if (berat > 25) u='XXL'; else if (berat > 15) u='XL'; else if (berat > 8) u='L'; else if (berat > 4) u='M';
    document.getElementById('ukuran').value = u;
    hitungHarga();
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