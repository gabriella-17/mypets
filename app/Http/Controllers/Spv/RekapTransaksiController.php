<?php

namespace App\Http\Controllers\Spv;

use App\Http\Controllers\Controller;
use App\Models\Grooming;
use App\Models\PetHotel;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Carbon\CarbonPeriod;

class RekapTransaksiController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulanan'); // bulanan | mingguan | custom
        $jenis   = $request->get('jenis');              // grooming | pet_hotel | ''

        // ── Tentukan rentang tanggal ──────────────────────────────────
        [$startDate, $endDate, $chartLabels, $chartData, $filterMeta] =
            $this->resolveRange($request, $periode);

        // ── Ambil data dalam rentang ──────────────────────────────────
        [$totalTransaksi, $totalPendapatan, $rekapLayanan] =
            $this->hitungRekap($startDate, $endDate, $jenis);

        $rataHarian = $totalTransaksi > 0
            ? $totalPendapatan / max(1, $startDate->diffInDays($endDate) + 1)
            : 0;

        // ── Chart tren harian ─────────────────────────────────────────
        $chartTren = [];
        foreach ($chartLabels as $i => $label) {
            $chartTren[] = [
                'label'      => $label,
                'pendapatan' => $chartData[$i] ?? 0,
            ];
        }

        // ── Untuk filter mingguan: list minggu dalam bulan ────────────
        $mingguList = [];
        if ($periode === 'mingguan') {
            $bulanFilter = Carbon::parse($request->get('bulan', now()->format('Y-m')));
            $mingguList  = $this->getMingguDalamBulan($bulanFilter);
        }

        return view('spv.rekap-transaksi', compact(
            'periode', 'jenis', 'filterMeta',
            'totalTransaksi', 'totalPendapatan', 'rataHarian',
            'chartTren', 'rekapLayanan', 'mingguList',
        ));
    }

    // ─────────────────────────────────────────────────────────────────
    private function resolveRange(Request $request, string $periode): array
    {
        if ($periode === 'bulanan') {
            $bulan      = Carbon::parse($request->get('bulan', now()->format('Y-m')));
            $startDate  = $bulan->copy()->startOfMonth();
            $endDate    = $bulan->copy()->endOfMonth()->min(now());
            $labels     = [];
            $data       = [];
            foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
                $labels[] = $day->day;
                $data[]   = $this->pendapatanHari($day, $request->get('jenis'));
            }
            $meta = ['label' => $bulan->isoFormat('MMMM YYYY')];
            return [$startDate, $endDate, $labels, $data, $meta];
        }

        if ($periode === 'mingguan') {
            $bulan      = Carbon::parse($request->get('bulan', now()->format('Y-m')));
            $mingguKe   = (int) $request->get('minggu', 1);
            $mingguList = $this->getMingguDalamBulan($bulan);
            $minggu     = $mingguList[$mingguKe - 1] ?? $mingguList[0];
            $startDate  = Carbon::parse($minggu['start']);
            $endDate    = Carbon::parse($minggu['end'])->min(now());
            $labels     = [];
            $data       = [];
            foreach (CarbonPeriod::create($startDate, $endDate) as $day) {
                $labels[] = $day->isoFormat('ddd D');
                $data[]   = $this->pendapatanHari($day, $request->get('jenis'));
            }
            $meta = [
                'label'   => "Minggu ke-{$mingguKe}",
                'rentang' => $startDate->isoFormat('D MMM') . ' — ' . $endDate->isoFormat('D MMM YYYY'),
            ];
            return [$startDate, $endDate, $labels, $data, $meta];
        }

        // custom
        $from = Carbon::parse($request->get('dari', now()->subDays(6)->toDateString()));
        $to   = Carbon::parse($request->get('sampai', now()->toDateString()))->min(now());
        $labels = [];
        $data   = [];
        foreach (CarbonPeriod::create($from, $to) as $day) {
            $labels[] = $day->day;
            $data[]   = $this->pendapatanHari($day, $request->get('jenis'));
        }
        $jumlahHari = $from->diffInDays($to) + 1;
        $meta = [
            'rentang'    => $from->isoFormat('D MMM YYYY') . ' — ' . $to->isoFormat('D MMM YYYY'),
            'jumlah_hari'=> $jumlahHari,
        ];
        return [$from, $to, $labels, $data, $meta];
    }

    private function pendapatanHari(Carbon $day, ?string $jenis): float
    {
        $total = 0;
        if ($jenis !== 'pet_hotel') {
            $total += Grooming::whereDate('created_at', $day)->where('status', 'selesai')->sum('total_harga');
        }
        if ($jenis !== 'grooming') {
            $total += PetHotel::whereDate('created_at', $day)->sum('dp_dibayar');
        }
        return (float) $total;
    }

    private function hitungRekap(Carbon $start, Carbon $end, ?string $jenis): array
    {
        $totalTransaksi  = 0;
        $totalPendapatan = 0;
        $rekapLayanan    = [];

        if ($jenis !== 'pet_hotel') {
            $groomingList = Grooming::whereBetween('created_at', [$start->startOfDay(), $end->copy()->endOfDay()])
                ->get();
            $totalTransaksi  += $groomingList->count();
            $totalPendapatan += $groomingList->sum('total_harga');
            $rekapLayanan['Grooming'] = [
                'jumlah'     => $groomingList->count(),
                'satuan'     => 'ekor',
                'pendapatan' => (float) $groomingList->sum('total_harga'),
            ];
        }

        if ($jenis !== 'grooming') {
            $hotelList = PetHotel::whereBetween('created_at', [$start->copy()->startOfDay(), $end->copy()->endOfDay()])
                ->get();
            $totalTransaksi  += $hotelList->count();
            $totalPendapatan += $hotelList->sum('total_harga');
            $rekapLayanan['Pet Hotel'] = [
                'jumlah'     => $hotelList->count(),
                'satuan'     => 'reservasi',
                'pendapatan' => (float) $hotelList->sum('total_harga'),
            ];
        }

        // Hitung % dari total
        foreach ($rekapLayanan as $key => $val) {
            $rekapLayanan[$key]['persen'] = $totalPendapatan > 0
                ? round($val['pendapatan'] / $totalPendapatan * 100)
                : 0;
        }

        return [$totalTransaksi, $totalPendapatan, $rekapLayanan];
    }

    private function getMingguDalamBulan(Carbon $bulan): array
    {
        $start   = $bulan->copy()->startOfMonth();
        $end     = $bulan->copy()->endOfMonth();
        $minggu  = [];
        $current = $start->copy()->startOfWeek(Carbon::MONDAY);
        $ke      = 1;
        while ($current->lte($end)) {
            $weekEnd = $current->copy()->endOfWeek(Carbon::SUNDAY);
            $minggu[] = [
                'ke'    => $ke,
                'start' => $current->toDateString(),
                'end'   => $weekEnd->toDateString(),
                'label' => "Minggu ke-{$ke} ({$current->isoFormat('D')}–{$weekEnd->isoFormat('D MMM')})",
            ];
            $current->addWeek();
            $ke++;
        }
        return $minggu;
    }

    public function exportExcel(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');
        [$startDate, $endDate, , , $filterMeta] = $this->resolveRange($request, $periode);
        [, , $rekapLayanan] = $this->hitungRekap($startDate, $endDate, $request->get('jenis'));

        $filename = 'rekap-transaksi-' . $startDate->toDateString() . '.csv';
        $headers  = [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ];

        $callback = function () use ($rekapLayanan, $filterMeta) {
            $out = fopen('php://output', 'w');
            fprintf($out, chr(0xEF).chr(0xBB).chr(0xBF));
            fputcsv($out, ['Jenis Layanan', 'Jumlah', 'Total Pendapatan', '% dari Total']);
            foreach ($rekapLayanan as $nama => $data) {
                fputcsv($out, [
                    $nama,
                    $data['jumlah'] . ' ' . $data['satuan'],
                    'Rp ' . number_format($data['pendapatan'], 0, ',', '.'),
                    $data['persen'] . '%',
                ]);
            }
            fclose($out);
        };

        return response()->stream($callback, 200, $headers);
    }
}
