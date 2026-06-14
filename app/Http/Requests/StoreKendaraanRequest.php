<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreKendaraanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // For updates, the plat_nomor will be in route, e.g., /kendaraan/{kendaraan}
        $platNomor = $this->route('kendaraan')?->plat_nomor ?? $this->route('kendaraan');

        return [
            'plat_nomor' => 'required|string|max:15|unique:kendaraan,plat_nomor,' . ($platNomor ?? 'NULL') . ',plat_nomor',
            'id_pelanggan' => 'required|exists:pelanggan,id_pelanggan',
            'merk' => 'required|string|max:50',
            'tipe' => 'required|string|max:50',
            'tahun' => 'required|integer|digits:4|min:1990|max:' . (date('Y') + 1),
        ];
    }
}
