<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\PetHotel;
use App\Models\Customer;
use Illuminate\Http\Request;

class PetHotelController extends Controller
{
    public function index(Request $request)
    {
        $tab      = $request->get('tab', 'menginap');
        $search   = $request->get('search');
        $kategori = $request->get('kategori');
        $status   = $request->get('status');

        $query = PetHotel::with(['hewan', 'customer'])
            ->when($search, function($q) use ($search) {
                $q->whereHas('hewan', fn($q) => $q->where('nama_hewan', 'like', "%{$search}%"))
                  ->orWhereHas('customer', fn($q) => $q->where('nama_pemilik', 'like', "%{$search}%"));
            })
            ->when($kategori, fn($q) => $q->where('kategori', $kategori))
            ->when($status,   fn($q) => $q->where('status_bayar', $status));

        if ($tab === 'menginap') {
            $query->where('status_bayar', '!=', 'lunas')
                  ->whereDate('tgl_keluar', '>=', today());
        }

        $hotels = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('kasir.pethotel.index', compact('hotels', 'tab', 'search', 'kategori', 'status'));
    }

    public function create()
    {
        $customers = Customer::with('hewan')->orderBy('nama_pemilik')->get();
        return view('kasir.pethotel.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'     => 'required|exists:customers,id',
            'hewan_id'        => 'required|exists:hewan,id',
            'tgl_masuk'       => 'required|date',
            'tgl_keluar'      => 'required|date|after:tgl_masuk',
            'tarif_per_malam' => 'required|numeric|min:0',
            'total_harga'     => 'required|numeric|min:0',
            'dp_dibayar'      => 'required|numeric|min:0',
            'metode_bayar_dp' => 'nullable|in:BCA,QRIS,tunai',
            'sudah_vaksin'    => 'nullable|boolean',
            'sudah_ttd_surat' => 'nullable|boolean',
            'dp_diterima'     => 'nullable|boolean',
        ]);

        PetHotel::create([
            'no_invoice'      => PetHotel::generateNoInvoice(),
            'customer_id'     => $request->customer_id,
            'hewan_id'        => $request->hewan_id,
            'kasir_id'        => auth()->id(),
            'kategori'        => $request->kategori,
            'tgl_masuk'       => $request->tgl_masuk,
            'tgl_keluar'      => $request->tgl_keluar,
            'tarif_per_malam' => $request->tarif_per_malam,
            'total_harga'     => $request->total_harga,
            'dp_dibayar'      => $request->dp_dibayar,
            'metode_bayar_dp' => $request->metode_bayar_dp,
            'status_bayar'    => 'dp',
            'sudah_vaksin'    => $request->boolean('sudah_vaksin'),
            'sudah_ttd_surat' => $request->boolean('sudah_ttd_surat'),
            'dp_diterima'     => $request->boolean('dp_diterima'),
        ]);

        return redirect()->route('kasir.pethotel.index')
            ->with('success', 'Data penitipan berhasil disimpan!');
    }

    public function updateTanggal(Request $request, PetHotel $petHotel)
    {
        $request->validate([
            'tgl_keluar' => 'required|date|after:' . $petHotel->tgl_masuk,
        ]);

        $jumlahHari  = \Carbon\Carbon::parse($petHotel->tgl_masuk)->diffInDays($request->tgl_keluar);
        $totalHarga  = $jumlahHari * $petHotel->tarif_per_malam;

        $petHotel->update([
            'tgl_keluar'  => $request->tgl_keluar,
            'total_harga' => $totalHarga,
        ]);

        return response()->json(['success' => true, 'total_harga' => $totalHarga, 'jumlah_hari' => $jumlahHari]);
    }
}
