<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'id_cafe',
    'nama_cafe',
    'alamat_cafe',
    'latitude',
    'longitude',
    'harga_terendah',
    'harga_tertinggi',
    'rating',
    'rata_pengunjung',
    'foto_cafe',
])]
class Cafe extends Model
{
    protected $table = 'cafe';

    protected $primaryKey = 'id_cafe';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'harga_terendah' => 'integer',
            'harga_tertinggi' => 'integer',
            'rating' => 'decimal:2',
            'rata_pengunjung' => 'integer',
        ];
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(
            Fasilitas::class,
            'cafe_fasilitas',
            'id_cafe',
            'id_fasilitas',
            'id_cafe',
            'id_fasilitas',
        )->withPivot('status_fascafe');
    }
}
