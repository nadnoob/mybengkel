<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('pelanggan')?->id_pelanggan ?? $this->route('pelanggan');

        return [
            'nama_depan' => 'required|string|max:100',
            'nama_tengah' => 'nullable|string|max:100',
            'nama_belakang' => 'required|string|max:100',
            'nomor_telpon' => 'required|string|max:20|unique:pelanggan,nomor_telpon,' . ($id ?? 'NULL') . ',id_pelanggan',
        ];
    }
}
