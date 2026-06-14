<?php

namespace App\Http\Controllers;

use App\Models\Servis;
use App\Models\Kendaraan;
use App\Models\Mekanik;
use App\Models\SukuCadang;
use App\Models\DetailServis;
use App\Http\Requests\StoreServisRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ServisController extends Controller
{
    public function index()
    {
        $servis = Servis::with(['kendaraan.pelanggan', 'mekanik'])->orderBy('tanggal_servis', 'desc')->get();
        return view('servis.index', compact('servis'));
    }

    public function create()
    {
        $kendaraans = Kendaraan::with('pelanggan')->get();
        $mekaniks = Mekanik::all();
        $sukucadangs = SukuCadang::where('stok', '>', 0)->get();
        return view('servis.create', compact('kendaraans', 'mekaniks', 'sukucadangs'));
    }

    public function store(StoreServisRequest $request)
    {
        $validated = $request->validated();

        try {
            DB::beginTransaction();

            $servis = Servis::create([
                'plat_nomor' => $validated['plat_nomor'],
                'id_mekanik' => $validated['id_mekanik'],
                'tanggal_servis' => $validated['tanggal_servis'],
                'deskripsi' => $validated['deskripsi'],
                'total_biaya' => 0.00,
            ]);

            $totalBiaya = 0;

            if ($request->has('items') && is_array($request->items)) {
                foreach ($request->items as $item) {
                    $sukuCadang = SukuCadang::findOrFail($item['id_suku_cadang']);
                    $jumlah = intval($item['jumlah']);

                    if ($sukuCadang->stok < $jumlah) {
                        throw ValidationException::withMessages([
                            'items' => "Stok '{$sukuCadang->nama_suku_cadang}' tidak mencukupi. Tersedia: {$sukuCadang->stok}, diminta: {$jumlah}."
                        ]);
                    }

                    $subtotal = $jumlah * $sukuCadang->harga_satuan;

                    DetailServis::create([
                        'id_servis' => $servis->id_servis,
                        'id_suku_cadang' => $sukuCadang->id_suku_cadang,
                        'jumlah' => $jumlah,
                        'subtotal' => $subtotal,
                    ]);

                    // Decrement stock
                    $sukuCadang->decrement('stok', $jumlah);

                    $totalBiaya += $subtotal;
                }
            }

            $servis->update(['total_biaya' => $totalBiaya]);

            DB::commit();

            return redirect()->route('servis.index')->with('success', 'Transaksi Servis berhasil dibuat.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withInput()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function show(Servis $servi)
    {
        $servi->load(['kendaraan.pelanggan', 'mekanik', 'detailServis.sukuCadang']);
        $allSukuCadang = SukuCadang::all();
        return view('servis.show', compact('servi', 'allSukuCadang'));
    }

    public function edit(Servis $servi)
    {
        $kendaraans = Kendaraan::with('pelanggan')->get();
        $mekaniks = Mekanik::all();
        return view('servis.edit', compact('servi', 'kendaraans', 'mekaniks'));
    }

    public function update(Request $request, Servis $servi)
    {
        $validated = $request->validate([
            'plat_nomor' => 'required|exists:kendaraan,plat_nomor',
            'id_mekanik' => 'required|exists:mekanik,id_mekanik',
            'tanggal_servis' => 'required|date',
            'deskripsi' => 'required|string',
        ]);

        $servi->update($validated);

        return redirect()->route('servis.index')->with('success', 'Data Servis berhasil diperbarui.');
    }

    public function destroy(Servis $servi)
    {
        try {
            DB::beginTransaction();

            foreach ($servi->detailServis as $detail) {
                $detail->sukuCadang->increment('stok', $detail->jumlah);
            }

            $servi->delete();

            DB::commit();

            return redirect()->route('servis.index')->with('success', 'Transaksi Servis berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus transaksi: ' . $e->getMessage()]);
        }
    }
}
