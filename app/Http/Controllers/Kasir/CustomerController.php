<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Hewan;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $customers = Customer::withCount('hewan')
            ->when($search, function ($q) use ($search) {
                $q->where('nama_pemilik', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        return view('kasir.customer.index', compact('customers', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pemilik'          => 'required|string|max:100',
            'no_telepon'            => 'required|string|max:20|unique:customers,no_telepon',
            'alamat'                => 'nullable|string',
            'hewan.*.nama_hewan'    => 'required|string|max:100',
            'hewan.*.jenis_hewan'   => 'required|in:kucing,anjing',
            'hewan.*.jenis_kelamin' => 'required|in:jantan,betina',
            'hewan.*.berat'         => 'required|numeric|min:0.1',
            'hewan.*.ras'           => 'nullable|string|max:100',
            'hewan.*.umur'          => 'nullable|integer|min:0',
        ], [
            'no_telepon.unique' => 'Nomor telepon sudah terdaftar.',
        ]);

        $customer = Customer::create([
            'nama_pemilik' => $request->nama_pemilik,
            'no_telepon'   => $request->no_telepon,
            'alamat'       => $request->alamat,
        ]);

        foreach ($request->hewan as $h) {
            $customer->hewan()->create([
                'nama_hewan'    => $h['nama_hewan'],
                'jenis_hewan'   => $h['jenis_hewan'],
                'jenis_kelamin' => $h['jenis_kelamin'],
                'berat'         => $h['berat'],
                'ras'           => $h['ras'] ?? null,
                'umur'          => $h['umur'] ?? null,
            ]);
        }

        return redirect()->route('kasir.customer.index')
            ->with('success', 'Customer berhasil ditambahkan!');
    }

    public function show(Customer $customer)
    {
        $customer->load(['hewan', 'grooming.hewan', 'petHotel.hewan']);
        return view('kasir.customer.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('hewan');
        return view('kasir.customer.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $request->validate([
            'nama_pemilik' => 'required|string|max:100',
            'no_telepon'   => 'required|string|max:20|unique:customers,no_telepon,' . $customer->id,
            'alamat'       => 'nullable|string',
        ]);

        $customer->update($request->only('nama_pemilik', 'no_telepon', 'alamat'));

        return redirect()->route('kasir.customer.show', $customer)
            ->with('success', 'Data customer berhasil diperbarui!');
    }

    public function editHewan(Customer $customer, Hewan $hewan)
    {
        return view('kasir.customer.edit-hewan', compact('customer', 'hewan'));
    }

    public function updateHewan(Request $request, Customer $customer, Hewan $hewan)
    {
        $request->validate([
            'nama_hewan'    => 'required|string|max:100',
            'jenis_hewan'   => 'required|in:kucing,anjing',
            'jenis_kelamin' => 'required|in:jantan,betina',
            'berat'         => 'required|numeric|min:0.1',
            'ras'           => 'nullable|string|max:100',
            'umur'          => 'nullable|integer|min:0',
        ]);

        $hewan->update($request->only('nama_hewan','jenis_hewan','jenis_kelamin','berat','ras','umur'));

        return redirect()->route('kasir.customer.show', $customer)
            ->with('success', 'Data hewan berhasil diperbarui!');
    }
}
