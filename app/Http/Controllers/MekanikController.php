<?php

namespace App\Http\Controllers;

use App\Models\Mekanik;
use App\Http\Requests\StoreMekanikRequest;

class MekanikController extends Controller
{
    public function index()
    {
        $mekaniks = Mekanik::all();
        return view('mekanik.index', compact('mekaniks'));
    }

    public function create()
    {
        return view('mekanik.create');
    }

    public function store(StoreMekanikRequest $request)
    {
        Mekanik::create($request->validated());
        return redirect()->route('mekanik.index')->with('success', 'Data Mekanik berhasil disimpan.');
    }

    public function show(Mekanik $mekanik)
    {
        $mekanik->load('servis.kendaraan');
        return view('mekanik.show', compact('mekanik'));
    }

    public function edit(Mekanik $mekanik)
    {
        return view('mekanik.edit', compact('mekanik'));
    }

    public function update(StoreMekanikRequest $request, Mekanik $mekanik)
    {
        $mekanik->update($request->validated());
        return redirect()->route('mekanik.index')->with('success', 'Data Mekanik berhasil diperbarui.');
    }

    public function destroy(Mekanik $mekanik)
    {
        $mekanik->delete();
        return redirect()->route('mekanik.index')->with('success', 'Data Mekanik berhasil dihapus.');
    }
}
