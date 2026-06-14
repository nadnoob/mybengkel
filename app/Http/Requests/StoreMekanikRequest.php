<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMekanikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:100',
            'spesialis' => 'required|string|max:100',
            'nomor_telpon' => 'required|string|max:20',
        ];
    }
}
