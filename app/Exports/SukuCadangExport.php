<?php

namespace App\Exports;

use App\Models\SukuCadang;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class SukuCadangExport implements FromCollection, WithHeadings, WithMapping
{
    protected $filter;

    public function __construct($filter = null)
    {
        $this->filter = $filter;
    }

    public function collection()
    {
        $query = SukuCadang::query();

        if ($this->filter === 'habis') {
            $query->where('stok', 0);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID Suku Cadang',
            'Nama Suku Cadang',
            'Harga Satuan',
            'Stok'
        ];
    }

    public function map($part): array
    {
        return [
            $part->id_suku_cadang,
            $part->nama_suku_cadang,
            $part->harga_satuan,
            $part->stok
        ];
    }
}
