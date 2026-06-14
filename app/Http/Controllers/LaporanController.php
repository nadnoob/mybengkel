<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\Servis;
use App\Models\SukuCadang;
use App\Models\DetailServis;
use App\Exports\PelangganExport;
use App\Exports\KendaraanExport;
use App\Exports\ServisExport;
use App\Exports\SukuCadangExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function pelanggan(Request $request)
    {
        $pelanggans = Pelanggan::withCount('kendaraan')->get();

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.pelanggan_pdf', compact('pelanggans'));
            return $pdf->download('laporan_pelanggan.pdf');
        } elseif ($request->export === 'excel') {
            return Excel::download(new PelangganExport(), 'laporan_pelanggan.xlsx');
        }

        return view('laporan.pelanggan', compact('pelanggans'));
    }

    public function kendaraan(Request $request)
    {
        $merk = $request->merk;
        $tahun = $request->tahun;

        $query = Kendaraan::with('pelanggan');

        if ($merk) {
            $query->where('merk', $merk);
        }
        if ($tahun) {
            $query->where('tahun', $tahun);
        }

        $kendaraans = $query->get();
        $merks = Kendaraan::select('merk')->distinct()->pluck('merk');
        $tahuns = Kendaraan::select('tahun')->distinct()->pluck('tahun');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.kendaraan_pdf', compact('kendaraans'));
            return $pdf->download('laporan_kendaraan.pdf');
        } elseif ($request->export === 'excel') {
            return Excel::download(new KendaraanExport($merk, $tahun), 'laporan_kendaraan.xlsx');
        }

        return view('laporan.kendaraan', compact('kendaraans', 'merks', 'tahuns', 'merk', 'tahun'));
    }

    public function servis(Request $request)
    {
        $tglAwal = $request->tgl_awal;
        $tglAkhir = $request->tgl_akhir;
        $idMekanik = $request->id_mekanik;
        $platNomor = $request->plat_nomor;

        $query = Servis::with(['kendaraan.pelanggan', 'mekanik']);

        if ($tglAwal && $tglAkhir) {
            $query->whereBetween('tanggal_servis', [$tglAwal, $tglAkhir]);
        }
        if ($idMekanik) {
            $query->where('id_mekanik', $idMekanik);
        }
        if ($platNomor) {
            $query->where('plat_nomor', 'LIKE', "%{$platNomor}%");
        }

        $servis = $query->orderBy('tanggal_servis', 'desc')->get();
        $mekaniks = Mekanik::all();
        $totalPendapatan = $servis->sum('total_biaya');

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.servis_pdf', compact('servis', 'totalPendapatan', 'tglAwal', 'tglAkhir'));
            return $pdf->download('laporan_servis.pdf');
        } elseif ($request->export === 'excel') {
            return Excel::download(new ServisExport($tglAwal, $tglAkhir, $idMekanik, $platNomor), 'laporan_servis.xlsx');
        }

        return view('laporan.servis', compact('servis', 'mekaniks', 'totalPendapatan', 'tglAwal', 'tglAkhir', 'idMekanik', 'platNomor'));
    }

    public function sparepart(Request $request)
    {
        $filter = $request->filter;

        $query = SukuCadang::query();

        if ($filter === 'habis') {
            $query->where('stok', 0);
        }

        $parts = $query->get();

        $bestSellers = DetailServis::select('id_suku_cadang', DB::raw('SUM(jumlah) as total_qty'))
            ->with('sukuCadang')
            ->groupBy('id_suku_cadang')
            ->orderBy('total_qty', 'desc')
            ->get();

        if ($request->export === 'pdf') {
            $pdf = Pdf::loadView('laporan.sparepart_pdf', compact('parts', 'filter'));
            return $pdf->download('laporan_sparepart.pdf');
        } elseif ($request->export === 'excel') {
            return Excel::download(new SukuCadangExport($filter), 'laporan_sparepart.xlsx');
        }

        return view('laporan.sparepart', compact('parts', 'bestSellers', 'filter'));
    }
}
