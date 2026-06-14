<?php

namespace App\Http\Controllers;

use App\Models\DetailServis;
use App\Models\Servis;
use App\Models\SukuCadang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DetailServisController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_servis' => 'required|exists:servis,id_servis',
            'id_suku_cadang' => 'required|exists:suku_cadang,id_suku_cadang',
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $servis = Servis::findOrFail($request->id_servis);
            $sukuCadang = SukuCadang::findOrFail($request->id_suku_cadang);
            $jumlah = intval($request->jumlah);

            $existingDetail = DetailServis::where('id_servis', $servis->id_servis)
                ->where('id_suku_cadang', $sukuCadang->id_suku_cadang)
                ->first();

            if ($existingDetail) {
                $newJumlah = $existingDetail->jumlah + $jumlah;
                if ($sukuCadang->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok tidak mencukupi. Tersedia: {$sukuCadang->stok}, dibutuhkan tambahan: {$jumlah}."
                    ]);
                }
                $existingDetail->update([
                    'jumlah' => $newJumlah,
                    'subtotal' => $newJumlah * $sukuCadang->harga_satuan,
                ]);
                $sukuCadang->decrement('stok', $jumlah);
            } else {
                if ($sukuCadang->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok tidak mencukupi. Tersedia: {$sukuCadang->stok}, diminta: {$jumlah}."
                    ]);
                }

                DetailServis::create([
                    'id_servis' => $servis->id_servis,
                    'id_suku_cadang' => $sukuCadang->id_suku_cadang,
                    'jumlah' => $jumlah,
                    'subtotal' => $jumlah * $sukuCadang->harga_satuan,
                ]);

                $sukuCadang->decrement('stok', $jumlah);
            }

            $newTotal = DetailServis::where('id_servis', $servis->id_servis)->sum('subtotal');
            $servis->update(['total_biaya' => $newTotal]);

            DB::commit();

            return redirect()->route('servis.show', $servis->id_servis)->with('success', 'Suku cadang berhasil ditambahkan ke servis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
        ]);

        try {
            DB::beginTransaction();

            $detail = DetailServis::findOrFail($id);
            $servis = $detail->servis;
            $sukuCadang = $detail->sukuCadang;

            $oldJumlah = $detail->jumlah;
            $newJumlah = intval($request->jumlah);
            $diff = $newJumlah - $oldJumlah;

            if ($diff > 0) {
                if ($sukuCadang->stok < $diff) {
                    throw ValidationException::withMessages([
                        'jumlah' => "Stok tidak mencukupi. Butuh tambahan {$diff} unit {$sukuCadang->nama_suku_cadang}, stok tersisa: {$sukuCadang->stok}."
                    ]);
                }
                $sukuCadang->decrement('stok', $diff);
            } elseif ($diff < 0) {
                $sukuCadang->increment('stok', abs($diff));
            }

            $detail->update([
                'jumlah' => $newJumlah,
                'subtotal' => $newJumlah * $sukuCadang->harga_satuan,
            ]);

            $newTotal = DetailServis::where('id_servis', $servis->id_servis)->sum('subtotal');
            $servis->update(['total_biaya' => $newTotal]);

            DB::commit();

            return redirect()->route('servis.show', $servis->id_servis)->with('success', 'Jumlah suku cadang berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $detail = DetailServis::findOrFail($id);
            $servis = $detail->servis;
            $sukuCadang = $detail->sukuCadang;

            $sukuCadang->increment('stok', $detail->jumlah);

            $detail->delete();

            $newTotal = DetailServis::where('id_servis', $servis->id_servis)->sum('subtotal');
            $servis->update(['total_biaya' => $newTotal]);

            DB::commit();

            return redirect()->route('servis.show', $servis->id_servis)->with('success', 'Suku cadang berhasil dihapus dari servis.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal menghapus suku cadang: ' . $e->getMessage()]);
        }
    }
}
