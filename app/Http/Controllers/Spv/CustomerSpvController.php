<?php

namespace App\Http\Controllers\Spv;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerSpvController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $customers = Customer::withCount(['grooming', 'petHotel'])
            ->with('hewan')
            ->when($search, function ($q, $search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            })
            ->orderBy('nama_pemilik')
            ->paginate(15)
            ->withQueryString();

        // Tambahkan total_transaksi ke tiap customer
        $customers->getCollection()->transform(function ($c) {
            $c->total_transaksi = $c->grooming_count + $c->pet_hotel_count;
            return $c;
        });

        return view('spv.customer', compact('customers', 'search'));
    }

    public function riwayat(Customer $customer)
    {
        $grooming = $customer->grooming()
            ->with('hewan', 'kasir')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($g) => [
                'no_invoice' => $g->no_invoice,
                'layanan'    => collect(is_array($g->layanan) ? $g->layanan : [$g->layanan])
                                    ->map(fn($l) => ucfirst(str_replace('_', ' ', $l)))->implode(', '),
                'total'      => (float) $g->total_harga,
                'tanggal'    => $g->created_at,
                'kasir'      => strtok($g->kasir->nama_lengkap ?? '-', ' '),
                'jenis'      => 'grooming',
            ]);

        $petHotel = $customer->petHotel()
            ->with('hewan', 'kasir')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn($h) => [
                'no_invoice' => $h->no_invoice,
                'layanan'    => 'Pet Hotel — ' . $h->jumlah_hari . ' malam',
                'total'      => (float) $h->total_harga,
                'tanggal'    => $h->created_at,
                'kasir'      => strtok($h->kasir->nama_lengkap ?? '-', ' '),
                'jenis'      => 'pet_hotel',
            ]);

        $riwayat = $grooming->concat($petHotel)->sortByDesc('tanggal')->values();

        return view('spv.customer-riwayat', compact('customer', 'riwayat'));
    }
}
