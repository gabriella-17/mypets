<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\PetHotel;
use App\Models\User;
use App\Support\GroomingPriceList;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class InvoiceController extends Controller
{
    /**
     * Daftar Invoice — gabungan dari transaksi Grooming (selesai) & Pet Hotel (lunas),
     * sesuai wireframe "Halaman Invoice" (Tambahan 3/3 — Daftar Invoice Kasir).
     */
    public function index(Request $request)
    {
        $search = $request->get('search');
        $tanggal = $request->get('tanggal');
        $jenis = $request->get('jenis');   // grooming | pet_hotel
        $status = $request->get('status'); // lunas | dp

        // Grooming hanya dianggap "berinvoice" kalau statusnya sudah selesai.
        $grooming = Grooming::with(['hewan', 'customer', 'kasir'])
            ->where('status', 'selesai')
            ->get()
            ->map(fn ($g) => $this->mapGrooming($g));

        // Pet Hotel selalu punya invoice sejak DP pertama dibayar.
        $petHotel = PetHotel::with(['hewan', 'customer', 'kasir'])
            ->get()
            ->map(fn ($h) => $this->mapPetHotel($h));

        $invoices = $grooming->concat($petHotel)
            ->when($search, function (Collection $items, $search) {
                $search = mb_strtolower($search);

                return $items->filter(function ($i) use ($search) {
                    return str_contains(mb_strtolower($i['no_invoice']), $search)
                        || str_contains(mb_strtolower($i['nama_pemilik']), $search)
                        || str_contains(mb_strtolower($i['nama_hewan']), $search);
                });
            })
            ->when($tanggal, fn (Collection $items, $tanggal) => $items->filter(
                fn ($i) => $i['tanggal']->toDateString() === $tanggal
            ))
            ->when($jenis, fn (Collection $items, $jenis) => $items->where('jenis', $jenis))
            ->when($status, fn (Collection $items, $status) => $items->where('status_bayar', $status))
            ->sortByDesc('tanggal')
            ->values();

        // Pagination manual karena data berasal dari gabungan 2 sumber.
        $perPage = 10;
        $page = $request->get('page', 1);
        $sliced = $invoices->slice(($page - 1) * $perPage, $perPage)->values();
        $paginated = new \Illuminate\Pagination\LengthAwarePaginator(
            $sliced,
            $invoices->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('kasir.invoice.index', [
            'invoices' => $paginated,
            'search' => $search,
            'tanggal' => $tanggal,
            'jenis' => $jenis,
            'status' => $status,
        ]);
    }

    /**
     * Detail / Cetak Invoice.
     * $id berasal dari id Grooming ATAU id PetHotel (link lama hanya kirim id polos),
     * jadi di sini kita cek Grooming dulu (status selesai), baru PetHotel.
     */
    public function show(string $id)
    {
        $invoice = $this->resolveInvoice($id);

        if (! $invoice) {
            abort(404, 'Invoice tidak ditemukan.');
        }

        return view('kasir.invoice.show', compact('invoice'));
    }

    /**
     * Download / cetak invoice sebagai PDF sederhana (print-friendly view).
     * Tidak menggunakan library PDF tambahan — cukup view khusus print + window.print()
     * agar tidak menambah dependency composer baru di luar yang sudah terpasang.
     */
    public function downloadPdf(string $id)
    {
        $invoice = $this->resolveInvoice($id);

        if (! $invoice) {
            abort(404, 'Invoice tidak ditemukan.');
        }

        return view('kasir.invoice.print', compact('invoice'));
    }

    /**
     * Cari invoice berdasarkan id mentah: coba Grooming (selesai) dulu, lalu PetHotel.
     */
    protected function resolveInvoice(string $id): ?array
    {
        $grooming = Grooming::with(['hewan', 'customer', 'kasir'])
            ->where('id', $id)
            ->where('status', 'selesai')
            ->first();

        if ($grooming) {
            return $this->mapGrooming($grooming);
        }

        $petHotel = PetHotel::with(['hewan', 'customer', 'kasir'])->find($id);

        if ($petHotel) {
            return $this->mapPetHotel($petHotel);
        }

        return null;
    }

    protected function mapGrooming(Grooming $g): array
    {
        $layanan = is_array($g->layanan) ? $g->layanan : [$g->layanan];

        $items = collect(GroomingPriceList::rincian($layanan, $g->ukuran, $g->jenis_bulu));

        // Subtotal dihitung dari rincian yang berhasil direkonstruksi; kalau ada item
        // yang harganya tak ditemukan di price list (data lama / harga custom),
        // selisihnya tetap ditutup oleh total_harga asli yang tersimpan di database.
        $subtotalRincian = $items->sum('harga');
        $selisih = (float) $g->total_harga - $subtotalRincian;

        if (abs($selisih) >= 1) {
            $items->push([
                'nama' => 'Penyesuaian',
                'deskripsi' => 'Selisih harga manual/khusus',
                'harga' => $selisih,
            ]);
        }

        return [
            'id' => $g->id,
            'tipe' => 'grooming',
            'tipe_label' => 'Grooming',
            'no_invoice' => $g->no_invoice,
            'tanggal' => $g->created_at,
            'nama_pemilik' => $g->customer->nama_pemilik,
            'no_telepon' => $g->customer->no_telepon,
            'nama_hewan' => $g->hewan->nama_hewan,
            'jenis_hewan' => $g->hewan->jenis_hewan,
            'ras' => $g->hewan->ras,
            'berat' => $g->hewan->berat,
            'kasir' => $this->namaKasir($g->kasir),
            'metode_bayar' => $g->metode_bayar,
            'items' => $items,
            'subtotal' => $g->total_harga,
            'diskon' => 0,
            'total' => $g->total_harga,
            'status_bayar' => 'lunas', // grooming dibayar lunas saat selesai
            'dp_dibayar' => null,
            'sisa_bayar' => null,
            'jenis' => 'grooming',
            'catatan' => $g->catatan,
        ];
    }

    /**
     * Tampilkan nama depan kasir saja (sesuai wireframe: "Sari" bukan "Sari Wulandari").
     */
    protected function namaKasir(?User $user): string
    {
        if (! $user) {
            return '-';
        }

        return strtok($user->nama_lengkap, ' ') ?: $user->nama_lengkap;
    }

    protected function mapPetHotel(PetHotel $h): array
    {
        $kategoriLabel = ucfirst($h->kategori);

        $items = collect([[
            'nama' => "Pet Hotel — {$kategoriLabel}",
            'deskripsi' => "{$h->jumlah_hari} malam × Rp ".number_format($h->tarif_per_malam, 0, ',', '.'),
            'harga' => $h->total_harga,
        ]]);

        return [
            'id' => $h->id,
            'tipe' => 'pet_hotel',
            'tipe_label' => 'Pet Hotel',
            'no_invoice' => $h->no_invoice,
            'tanggal' => $h->created_at,
            'nama_pemilik' => $h->customer->nama_pemilik,
            'no_telepon' => $h->customer->no_telepon,
            'nama_hewan' => $h->hewan->nama_hewan,
            'jenis_hewan' => $h->hewan->jenis_hewan,
            'ras' => $h->hewan->ras,
            'berat' => $h->hewan->berat,
            'kasir' => $this->namaKasir($h->kasir),
            'metode_bayar' => $h->metode_bayar_dp,
            'items' => $items,
            'subtotal' => $h->total_harga,
            'diskon' => 0,
            'total' => $h->total_harga,
            'status_bayar' => $h->status_bayar,
            'dp_dibayar' => $h->dp_dibayar,
            'sisa_bayar' => $h->sisa_pembayaran,
            'jenis' => 'pet_hotel',
            'tgl_masuk' => $h->tgl_masuk,
            'tgl_keluar' => $h->tgl_keluar,
            'jumlah_hari' => $h->jumlah_hari,
            'catatan' => null,
        ];
    }
}
