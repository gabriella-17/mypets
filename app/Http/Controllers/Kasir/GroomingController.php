<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\Customer;
use Illuminate\Http\Request;

class GroomingController extends Controller
{
    public function index(Request $request)
    {
        $tab     = $request->get('tab', 'hari-ini');
        $search  = $request->get('search');
        $status  = $request->get('status');
        $layanan = $request->get('layanan');

        $query = Grooming::with(['hewan', 'customer'])
            ->when($search, function($q) use ($search) {
                $q->whereHas('hewan', fn($q) => $q->where('nama_hewan', 'like', "%{$search}%"))
                  ->orWhereHas('customer', fn($q) => $q->where('nama_pemilik', 'like', "%{$search}%"));
            })
            ->when($status, fn($q) => $q->where('status', $status))
            ->when($layanan, fn($q) => $q->whereJsonContains('layanan', $layanan));

        if ($tab === 'hari-ini') {
            $query->whereDate('created_at', today());
        }

        $groomings = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        return view('kasir.grooming.index', compact('groomings', 'tab', 'search', 'status', 'layanan'));
    }

    public function create()
    {
        $customers = Customer::with('hewan')->orderBy('nama_pemilik')->get();
        return view('kasir.grooming.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id'  => 'required|exists:customers,id',
            'hewan_id'     => 'required|exists:hewan,id',
            'layanan'      => 'required|array|min:1',
            'jenis_bulu'   => 'nullable|in:short_hair,long_hair',
            'ukuran'       => 'nullable|in:S,M,L,XL,XXL',
            'total_harga'  => 'required|numeric|min:0',
            'metode_bayar' => 'required|in:BCA,QRIS,tunai',
            'status'       => 'required|in:menunggu,sedang,selesai',
            'catatan'      => 'nullable|string',
        ]);

        Grooming::create([
            'no_invoice'   => Grooming::generateNoInvoice(),
            'customer_id'  => $request->customer_id,
            'hewan_id'     => $request->hewan_id,
            'kasir_id'     => auth()->id(),
            'layanan'      => $request->layanan,
            'jenis_bulu'   => $request->jenis_bulu,
            'ukuran'       => $request->ukuran,
            'total_harga'  => $request->total_harga,
            'metode_bayar' => $request->metode_bayar,
            'status'       => $request->status,
            'catatan'      => $request->catatan,
        ]);

        return redirect()->route('kasir.grooming.index')
            ->with('success', 'Transaksi grooming berhasil disimpan!');
    }

    public function updateStatus(Request $request, Grooming $grooming)
    {
        $request->validate(['status' => 'required|in:menunggu,sedang,selesai']);
        $grooming->update(['status' => $request->status]);
        return response()->json(['success' => true]);
    }
}
