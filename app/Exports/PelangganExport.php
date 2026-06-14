<?php

namespace App\Exports;

use App\Models\Pelanggan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PelangganExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Pelanggan::withCount('kendaraan')->get();
    }

    public function headings(): array
    {
        return [
            'ID Pelanggan',
            'Nama Lengkap',
            'Nomor Telepon',
            'Jumlah Kendaraan'
        ];
    }

    public function map($pelanggan): array
    {
        return [
            $pelanggan->id_pelanggan,
            $pelanggan->nama_lengkap,
            $pelanggan->nomor_telpon,
            $pelanggan->kendaraan_count
        ];
    }
}
