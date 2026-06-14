<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SukuCadang extends Model
{
    use HasFactory;

    protected $table = 'suku_cadang';
    protected $primaryKey = 'id_suku_cadang';

    protected $fillable = [
        'nama_suku_cadang',
        'harga_satuan',
        'stok',
    ];

    protected $casts = [
        'harga_satuan' => 'decimal:2',
        'stok' => 'integer',
    ];

    public function servis(): BelongsToMany
    {
        return $this->belongsToMany(Servis::class, 'detail_servis', 'id_suku_cadang', 'id_servis')
                    ->withPivot('id', 'jumlah', 'subtotal')
                    ->withTimestamps();
    }
}
