<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\PetHotel;
use Illuminate\Support\Facades\Auth;

class DashboardKasirController extends Controller
{
    public function index()
    {
        $groomingHariIni  = Grooming::whereDate('created_at', today())->count();
        $petHotelAktif    = PetHotel::where('status_bayar', '!=', 'lunas')->count();
        $transaksiHariIni = $groomingHariIni + PetHotel::whereDate('created_at', today())->count();

        $antrian = Grooming::with(['hewan', 'customer'])
            ->whereDate('created_at', today())
            ->orderBy('created_at')
            ->get();

        return view('kasir.dashboard', compact(
            'groomingHariIni',
            'petHotelAktif',
            'transaksiHariIni',
            'antrian'
        ));
    }
}