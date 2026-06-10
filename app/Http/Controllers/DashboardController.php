<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Barang;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Stats cards
        $totalPenjualanHariIni = Order::whereDate('created_at', today())
            ->where('status', 'selesai')->sum('total_harga');

        $totalOrderHariIni = Order::whereDate('created_at', today())->count();

        $stokMenipis = Barang::whereColumn('stok', '<=', 'stok_minimum')->count();

        $totalOrderSelesai = Order::where('status', 'selesai')->count();

        // Chart: pendapatan harian (default 7 hari)
        $periode  = $request->get('periode', '7hari');
        $bulanOffset = (int) $request->get('bulan', 0); // geser bulan: 0=ini, -1=kemarin, dst

        [$labels, $data] = $this->getChartData($periode, $bulanOffset);

        return view('dashboard', compact(
            'totalPenjualanHariIni',
            'totalOrderHariIni',
            'stokMenipis',
            'totalOrderSelesai',
            'labels',
            'data',
            'periode',
            'bulanOffset'
        ));
    }

    private function getChartData(string $periode, int $bulanOffset): array
    {
        $labels = [];
        $data   = [];

        if ($periode === '7hari') {
            for ($i = 6; $i >= 0; $i--) {
                $tgl = Carbon::today()->subDays($i);
                $labels[] = $tgl->format('d M');
                $data[]   = (float) Order::whereDate('created_at', $tgl)
                    ->where('status', 'selesai')->sum('total_harga');
            }

        } elseif ($periode === '1bulan') {
            $bulan = Carbon::today()->startOfMonth()->addMonths($bulanOffset);
            $hari  = $bulan->daysInMonth;
            for ($i = 1; $i <= $hari; $i++) {
                $tgl = $bulan->copy()->day($i);
                $labels[] = $tgl->format('d');
                $data[]   = (float) Order::whereDate('created_at', $tgl)
                    ->where('status', 'selesai')->sum('total_harga');
            }

        } elseif ($periode === '12bulan') {
            $mulai = Carbon::today()->startOfMonth()->addMonths($bulanOffset)->subMonths(11);
            for ($i = 0; $i < 12; $i++) {
                $bln = $mulai->copy()->addMonths($i);
                $labels[] = $bln->format('M Y');
                $data[]   = (float) Order::whereYear('created_at', $bln->year)
                    ->whereMonth('created_at', $bln->month)
                    ->where('status', 'selesai')->sum('total_harga');
            }
        }

        return [$labels, $data];
    }
}