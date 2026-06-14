<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\SukuCadang;
use App\Models\Servis;
use App\Models\DetailServis;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $counts = [
            'pelanggan' => Pelanggan::count(),
            'kendaraan' => Kendaraan::count(),
            'mekanik' => Mekanik::count(),
            'suku_cadang' => SukuCadang::count(),
            'servis' => Servis::count(),
            'pendapatan' => Servis::sum('total_biaya'),
        ];

        $monthlyData = Servis::select(
            DB::raw("DATE_FORMAT(tanggal_servis, '%Y-%m') as month"),
            DB::raw('COUNT(id_servis) as count'),
            DB::raw('SUM(total_biaya) as total')
        )
        ->where('tanggal_servis', '>=', Carbon::now()->subMonths(11)->startOfMonth())
        ->groupBy('month')
        ->orderBy('month', 'asc')
        ->get();

        $chartMonths = [];
        $chartServisCount = [];
        $chartRevenue = [];

        for ($i = 11; $i >= 0; $i--) {
            $monthStr = Carbon::now()->subMonths($i)->format('Y-m');
            $monthLabel = Carbon::now()->subMonths($i)->translatedFormat('F Y');
            $chartMonths[] = $monthLabel;

            $found = $monthlyData->firstWhere('month', $monthStr);
            $chartServisCount[] = $found ? $found->count : 0;
            $chartRevenue[] = $found ? floatval($found->total) : 0;
        }

        $topSpareparts = DetailServis::select('id_suku_cadang', DB::raw('SUM(jumlah) as total_qty'))
            ->with('sukuCadang')
            ->groupBy('id_suku_cadang')
            ->orderBy('total_qty', 'desc')
            ->limit(5)
            ->get();

        $chartSparepartLabels = [];
        $chartSparepartQty = [];

        foreach ($topSpareparts as $item) {
            $chartSparepartLabels[] = $item->sukuCadang?->nama_suku_cadang ?? 'Unknown';
            $chartSparepartQty[] = intval($item->total_qty);
        }

        return view('dashboard.index', compact(
            'counts',
            'chartMonths',
            'chartServisCount',
            'chartRevenue',
            'chartSparepartLabels',
            'chartSparepartQty'
        ));
    }
}
