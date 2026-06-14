<?php

namespace App\Exports;

use App\Models\Kendaraan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KendaraanExport implements FromCollection, WithHeadings, WithMapping
{
    protected $merk;
    protected $tahun;

    public function __construct($merk = null, $tahun = null)
    {
        $this->merk = $merk;
        $this->tahun = $tahun;
    }

    public function collection()
    {
        $query = Kendaraan::with('pelanggan');

        if ($this->merk) {
            $query->where('merk', $this->merk);
        }

        if ($this->tahun) {
            $query->where('tahun', $this->tahun);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'Plat Nomor',
            'Merk',
            'Tipe',
            'Tahun',
            'Nama Pemilik'
        ];
    }

    public function map($kendaraan): array
    {
        return [
            $kendaraan->plat_nomor,
            $kendaraan->merk,
            $kendaraan->tipe,
            $kendaraan->tahun,
            $kendaraan->pelanggan?->nama_lengkap ?? '-'
        ];
    }
}
