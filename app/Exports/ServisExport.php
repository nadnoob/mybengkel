<?php

namespace App\Exports;

use App\Models\Servis;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ServisExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tglAwal;
    protected $tglAkhir;
    protected $idMekanik;
    protected $platNomor;

    public function __construct($tglAwal = null, $tglAkhir = null, $idMekanik = null, $platNomor = null)
    {
        $this->tglAwal = $tglAwal;
        $this->tglAkhir = $tglAkhir;
        $this->idMekanik = $idMekanik;
        $this->platNomor = $platNomor;
    }

    public function collection()
    {
        $query = Servis::with(['kendaraan.pelanggan', 'mekanik']);

        if ($this->tglAwal && $this->tglAkhir) {
            $query->whereBetween('tanggal_servis', [$this->tglAwal, $this->tglAkhir]);
        }

        if ($this->idMekanik) {
            $query->where('id_mekanik', $this->idMekanik);
        }

        if ($this->platNomor) {
            $query->where('plat_nomor', $this->platNomor);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'ID Servis',
            'Plat Nomor',
            'Nama Pemilik',
            'Nama Mekanik',
            'Tanggal Servis',
            'Deskripsi',
            'Total Biaya'
        ];
    }

    public function map($servis): array
    {
        return [
            $servis->id_servis,
            $servis->plat_nomor,
            $servis->kendaraan?->pelanggan?->nama_lengkap ?? '-',
            $servis->mekanik?->nama_lengkap ?? '-',
            $servis->tanggal_servis->format('Y-m-d'),
            $servis->deskripsi,
            $servis->total_biaya
        ];
    }
}
