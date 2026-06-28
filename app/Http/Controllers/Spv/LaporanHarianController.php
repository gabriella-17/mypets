<?php

namespace App\Http\Controllers\Spv;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\PetHotel;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class LaporanHarianController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', today()->toDateString());
        $jenis   = $request->get('jenis');    // grooming | pet_hotel | ''
        $kasirId = $request->get('kasir_id'); // id user kasir | ''

        $date = Carbon::parse($tanggal);

        // ── Query Grooming ────────────────────────────────────────────
        $groomingQ = Grooming::with(['hewan', 'customer', 'kasir'])
            ->whereDate('created_at', $date);
        if ($kasirId) $groomingQ->where('kasir_id', $kasirId);

        // ── Query Pet Hotel ───────────────────────────────────────────
        $petHotelQ = PetHotel::with(['hewan', 'customer', 'kasir'])
            ->whereDate('created_at', $date);
        if ($kasirId) $petHotelQ->where('kasir_id', $kasirId);

        // Jenis filter
        $rows = collect();
        if ($jenis !== 'pet_hotel') {
            $rows = $rows->concat(
                $groomingQ->get()->map(fn($g) => [
                    'no_invoice'  => $g->no_invoice,
                    'nama_hewan'  => $g->hewan->nama_hewan ?? '-',
                    'layanan'     => collect(is_array($g->layanan) ? $g->layanan : [$g->layanan])
                                        ->map(fn($l) => ucfirst(str_replace('_', ' ', $l)))->implode(', '),
                    'layanan_raw' => 'grooming',
                    'total'       => (float) $g->total_harga,
                    'kasir'       => $g->kasir->nama_lengkap ?? '-',
                    'kasir_id'    => $g->kasir_id,
                    'jam'         => $g->created_at->format('H.i'),
                    'jenis'       => 'grooming',
                    'created_at'  => $g->created_at,
                ])
            );
        }
        if ($jenis !== 'grooming') {
            $rows = $rows->concat(
                $petHotelQ->get()->map(fn($h) => [
                    'no_invoice'  => $h->no_invoice,
                    'nama_hewan'  => $h->hewan->nama_hewan ?? '-',
                    'layanan'     => 'Pet Hotel ' . ucfirst($h->kategori),
                    'layanan_raw' => 'pet_hotel',
                    'total'       => (float) $h->total_harga,
                    'kasir'       => $h->kasir->nama_lengkap ?? '-',
                    'kasir_id'    => $h->kasir_id,
                    'jam'         => $h->created_at->format('H.i'),
                    'jenis'       => 'pet_hotel',
                    'created_at'  => $h->created_at,
                ])
            );
        }

        $rows = $rows->sortBy('created_at')->values();

        // ── Stat cards ────────────────────────────────────────────────
        $totalTransaksi   = $rows->count();
        $totalGrooming    = $rows->where('jenis', 'grooming')->count();
        $totalPetHotel    = $rows->where('jenis', 'pet_hotel')->count();
        $totalPendapatan  = $rows->sum('total');

        // ── Rekap per kasir ───────────────────────────────────────────
        $rekapKasir = $rows->groupBy('kasir')
            ->map(fn($group, $nama) => [
                'nama'       => $nama,
                'jumlah'     => $group->count(),
                'pendapatan' => $group->sum('total'),
            ])
            ->values();

        // ── Daftar kasir untuk filter ─────────────────────────────────
        $kasirList = User::whereIn('role', ['kasir', 'spv'])->where('is_active', true)->get();

        return view('spv.laporan-harian', compact(
            'rows', 'tanggal', 'jenis', 'kasirId',
            'totalTransaksi', 'totalGrooming', 'totalPetHotel', 'totalPendapatan',
            'rekapKasir', 'kasirList',
        ));
    }

    public function exportExcel(Request $request)
    {
        $tanggal = $request->get('tanggal', today()->toDateString());
        $jenis   = $request->get('jenis');
        $kasirId = $request->get('kasir_id');

        $date = Carbon::parse($tanggal);

        $groomingQ = Grooming::with(['hewan', 'customer', 'kasir'])->whereDate('created_at', $date);
        if ($kasirId) $groomingQ->where('kasir_id', $kasirId);
        $petHotelQ = PetHotel::with(['hewan', 'customer', 'kasir'])->whereDate('created_at', $date);
        if ($kasirId) $petHotelQ->where('kasir_id', $kasirId);

        $rows = collect();
        if ($jenis !== 'pet_hotel') {
            $rows = $rows->concat($groomingQ->get()->map(fn($g) => [
                'No Invoice'  => $g->no_invoice,
                'Nama Hewan'  => $g->hewan->nama_hewan ?? '-',
                'Layanan'     => collect(is_array($g->layanan) ? $g->layanan : [$g->layanan])
                                    ->map(fn($l) => ucfirst(str_replace('_', ' ', $l)))->implode(', '),
                'Total'       => $g->total_harga,
                'Kasir'       => $g->kasir->nama_lengkap ?? '-',
                'Jam'         => $g->created_at->format('H:i'),
                'Jenis'       => 'Grooming',
            ]));
        }
        if ($jenis !== 'grooming') {
            $rows = $rows->concat($petHotelQ->get()->map(fn($h) => [
                'No Invoice'  => $h->no_invoice,
                'Nama Hewan'  => $h->hewan->nama_hewan ?? '-',
                'Layanan'     => 'Pet Hotel ' . ucfirst($h->kategori),
                'Total'       => $h->total_harga,
                'Kasir'       => $h->kasir->nama_lengkap ?? '-',
                'Jam'         => $h->created_at->format('H:i'),
                'Jenis'       => 'Pet Hotel',
            ]));
        }

        $rows = $rows->sortBy('Jam')->values();

        // Generate CSV (tidak perlu library tambahan)
        $filename = 'laporan-harian-' . $tanggal . '.csv';
        $headers = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rows) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8
            if ($rows->isNotEmpty()) {
                fputcsv($out, array_keys($rows->first()));
            }
            foreach ($rows as $row) {
                fputcsv($out, $row);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
