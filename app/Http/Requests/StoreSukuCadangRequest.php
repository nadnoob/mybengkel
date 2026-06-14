<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSukuCadangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_suku_cadang' => 'required|string|max:100',
            'harga_satuan' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ];
    }
}
