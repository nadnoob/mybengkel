<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mekanik extends Model
{
    use HasFactory;

    protected $table = 'mekanik';
    protected $primaryKey = 'id_mekanik';

    protected $fillable = [
        'nama_lengkap',
        'spesialis',
        'nomor_telpon',
    ];

    public function servis(): HasMany
    {
        return $this->hasMany(Servis::class, 'id_mekanik', 'id_mekanik');
    }
}
