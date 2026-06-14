<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    use HasFactory;

    protected $table = 'kendaraan';
    protected $primaryKey = 'plat_nomor';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'plat_nomor',
        'id_pelanggan',
        'merk',
        'tipe',
        'tahun',
    ];

    public function pelanggan(): BelongsTo
    {
        return $this->belongsTo(Pelanggan::class, 'id_pelanggan', 'id_pelanggan');
    }

    public function servis(): HasMany
    {
        return $this->hasMany(Servis::class, 'plat_nomor', 'plat_nomor');
    }
}
