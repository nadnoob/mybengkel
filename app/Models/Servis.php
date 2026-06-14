<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Servis extends Model
{
    use HasFactory;

    protected $table = 'servis';
    protected $primaryKey = 'id_servis';

    protected $fillable = [
        'plat_nomor',
        'id_mekanik',
        'tanggal_servis',
        'deskripsi',
        'total_biaya',
    ];

    protected $casts = [
        'tanggal_servis' => 'date',
        'total_biaya' => 'decimal:2',
    ];

    public function kendaraan(): BelongsTo
    {
        return $this->belongsTo(Kendaraan::class, 'plat_nomor', 'plat_nomor');
    }

    public function mekanik(): BelongsTo
    {
        return $this->belongsTo(Mekanik::class, 'id_mekanik', 'id_mekanik');
    }

    public function sukuCadang(): BelongsToMany
    {
        return $this->belongsToMany(SukuCadang::class, 'detail_servis', 'id_servis', 'id_suku_cadang')
                    ->withPivot('id', 'jumlah', 'subtotal')
                    ->withTimestamps();
    }

    public function detailServis(): HasMany
    {
        return $this->hasMany(DetailServis::class, 'id_servis', 'id_servis');
    }
}
