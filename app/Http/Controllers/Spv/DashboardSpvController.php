<?php

namespace App\Http\Controllers\Spv;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\PetHotel;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardSpvController extends Controller
{
    public function index()
    {
        $today = today();

        // ── Stat cards ──────────────────────────────────────────────
        $groomingHariIni  = Grooming::whereDate('created_at', $today)->count();
        $petHotelMenginap = PetHotel::where('tgl_masuk', '<=', $today)
                                    ->where('tgl_keluar', '>=', $today)
                                    ->count();
        $totalTransaksi   = $groomingHariIni + PetHotel::whereDate('created_at', $today)->count();

        $pendapatanHariIni = Grooming::whereDate('created_at', $today)->where('status', 'selesai')->sum('total_harga')
                           + PetHotel::whereDate('created_at', $today)->sum('dp_dibayar');

        // ── Chart 7 hari terakhir ────────────────────────────────────
        $chart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = $today->copy()->subDays($i);
            $pendapatan = Grooming::whereDate('created_at', $date)->where('status', 'selesai')->sum('total_harga')
                        + PetHotel::whereDate('created_at', $date)->sum('dp_dibayar');
            $chart[] = [
                'label'      => $date->isoFormat('ddd'),
                'pendapatan' => (float) $pendapatan,
            ];
        }

        // ── Layanan terpopuler (7 hari) ──────────────────────────────
        $startWeek = $today->copy()->subDays(6);

        // Grooming: tiap record bisa punya array layanan, kita flatten lewat JSON_TABLE
        // Pendekatan sederhana: ambil semua grooming, flatten di PHP
        $groomingRecent = Grooming::whereDate('created_at', '>=', $startWeek)->get();
        $layananCount = [];
        foreach ($groomingRecent as $g) {
            $layanan = is_array($g->layanan) ? $g->layanan : [$g->layanan];
            foreach ($layanan as $l) {
                $key = ucfirst(str_replace('_', ' ', $l));
                $layananCount[$key] = ($layananCount[$key] ?? 0) + 1;
            }
        }
        // Pet Hotel
        $petHotelWeek = PetHotel::whereDate('created_at', '>=', $startWeek)->count();
        if ($petHotelWeek > 0) {
            $layananCount['Pet Hotel'] = ($layananCount['Pet Hotel'] ?? 0) + $petHotelWeek;
        }
        arsort($layananCount);
        $layananPopuler = array_slice($layananCount, 0, 4, true);

        // ── Transaksi terbaru ────────────────────────────────────────
        $grooming = Grooming::with(['hewan', 'customer', 'kasir'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn($g) => [
                'no_invoice'  => $g->no_invoice,
                'nama_hewan'  => $g->hewan->nama_hewan ?? '-',
                'layanan'     => collect(is_array($g->layanan) ? $g->layanan : [$g->layanan])
                                    ->map(fn($l) => ucfirst(str_replace('_', ' ', $l)))->implode(', '),
                'total'       => $g->total_harga,
                'kasir'       => strtok($g->kasir->nama_lengkap ?? '-', ' '),
                'jenis'       => 'Grooming',
                'created_at'  => $g->created_at,
            ]);

        $petHotelList = PetHotel::with(['hewan', 'customer', 'kasir'])
            ->orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(fn($h) => [
                'no_invoice'  => $h->no_invoice,
                'nama_hewan'  => $h->hewan->nama_hewan ?? '-',
                'layanan'     => 'Pet Hotel ' . ucfirst($h->kategori),
                'total'       => $h->total_harga,
                'kasir'       => strtok($h->kasir->nama_lengkap ?? '-', ' '),
                'jenis'       => 'Pet Hotel',
                'created_at'  => $h->created_at,
            ]);

        $transaksiTerbaru = $grooming->concat($petHotelList)
            ->sortByDesc('created_at')
            ->values()
            ->take(10);

        return view('spv.dashboard', compact(
            'groomingHariIni',
            'petHotelMenginap',
            'totalTransaksi',
            'pendapatanHariIni',
            'chart',
            'layananPopuler',
            'transaksiTerbaru',
        ));
    }
}
