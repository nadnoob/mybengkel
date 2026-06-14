<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pelanggan;
use App\Http\Requests\StoreKendaraanRequest;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::with('pelanggan')->get();
        return view('kendaraan.index', compact('kendaraans'));
    }

    public function create()
    {
        $pelanggans = Pelanggan::all();
        return view('kendaraan.create', compact('pelanggans'));
    }

    public function store(StoreKendaraanRequest $request)
    {
        Kendaraan::create($request->validated());
        return redirect()->route('kendaraan.index')->with('success', 'Data Kendaraan berhasil disimpan.');
    }

    public function show(Kendaraan $kendaraan)
    {
        $kendaraan->load('pelanggan', 'servis.mekanik');
        return view('kendaraan.show', compact('kendaraan'));
    }

    public function edit(Kendaraan $kendaraan)
    {
        $pelanggans = Pelanggan::all();
        return view('kendaraan.edit', compact('kendaraan', 'pelanggans'));
    }

    public function update(StoreKendaraanRequest $request, Kendaraan $kendaraan)
    {
        // If the plat_nomor is changed, we need to update it as well
        $kendaraan->update($request->validated());
        return redirect()->route('kendaraan.index')->with('success', 'Data Kendaraan berhasil diperbarui.');
    }

    public function destroy(Kendaraan $kendaraan)
    {
        $kendaraan->delete();
        return redirect()->route('kendaraan.index')->with('success', 'Data Kendaraan berhasil dihapus.');
    }
}
