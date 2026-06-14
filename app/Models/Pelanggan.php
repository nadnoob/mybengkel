<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelanggan extends Model
{
    use HasFactory;

    protected $table = 'pelanggan';
    protected $primaryKey = 'id_pelanggan';
    protected $fillable = [
        'nama_depan',
        'nama_tengah',
        'nama_belakang',
        'nomor_telpon',
    ];

    public function kendaraan(): HasMany
    {
        return $this->hasMany(Kendaraan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function getNamaLengkapAttribute(): string
    {
        $parts = array_filter([
            $this->nama_depan,
            $this->nama_tengah,
            $this->nama_belakang
        ], fn($val) => !is_null($val) && trim($val) !== '');

        return implode(' ', $parts);
    }
}
