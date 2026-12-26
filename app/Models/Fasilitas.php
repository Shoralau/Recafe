<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_fasilitas', 'nama_fasilitas'])]
class Fasilitas extends Model
{
    protected $table = 'fasilitas';

    protected $primaryKey = 'id_fasilitas';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;
}
