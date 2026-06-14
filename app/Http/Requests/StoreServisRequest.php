<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreServisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'plat_nomor' => 'required|exists:kendaraan,plat_nomor',
            'id_mekanik' => 'required|exists:mekanik,id_mekanik',
            'tanggal_servis' => 'required|date',
            'deskripsi' => 'required|string',
            'items' => 'nullable|array',
            'items.*.id_suku_cadang' => 'required_with:items|exists:suku_cadang,id_suku_cadang',
            'items.*.jumlah' => 'required_with:items|integer|min:1',
        ];
    }
}
