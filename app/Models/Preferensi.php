<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'id_preferensi',
    'id_pengguna',
    'tanggal_isi',
    'alamat_pengguna',
    'lat_pengguna',
    'long_pengguna',
])]
class Preferensi extends Model
{
    protected $table = 'preferensi';

    protected $primaryKey = 'id_preferensi';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }
}
