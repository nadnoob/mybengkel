<?php

namespace App\Http\Controllers;

use App\Models\SukuCadang;
use App\Http\Requests\StoreSukuCadangRequest;
use Illuminate\Http\Request;

class SukuCadangController extends Controller
{
    public function index()
    {
        $sukucadangs = SukuCadang::all();
        return view('suku-cadang.index', compact('sukucadangs'));
    }

    public function create()
    {
        return view('suku-cadang.create');
    }

    public function store(StoreSukuCadangRequest $request)
    {
        SukuCadang::create($request->validated());
        return redirect()->route('suku-cadang.index')->with('success', 'Data Suku Cadang berhasil disimpan.');
    }

    public function show(SukuCadang $sukuCadang)
    {
        return view('suku-cadang.show', compact('sukuCadang'));
    }

    public function edit(SukuCadang $sukuCadang)
    {
        return view('suku-cadang.edit', compact('sukuCadang'));
    }

    public function update(StoreSukuCadangRequest $request, SukuCadang $sukuCadang)
    {
        $sukuCadang->update($request->validated());
        return redirect()->route('suku-cadang.index')->with('success', 'Data Suku Cadang berhasil diperbarui.');
    }

    public function destroy(SukuCadang $sukuCadang)
    {
        $sukuCadang->delete();
        return redirect()->route('suku-cadang.index')->with('success', 'Data Suku Cadang berhasil dihapus.');
    }

    public function tambahStokForm(SukuCadang $sukuCadang)
    {
        return view('suku-cadang.tambah-stok', compact('sukuCadang'));
    }

    public function tambahStok(Request $request, SukuCadang $sukuCadang)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1'
        ]);

        $sukuCadang->increment('stok', $request->jumlah);

        return redirect()->route('suku-cadang.index')->with('success', 'Stok Suku Cadang berhasil ditambahkan.');
    }
}
