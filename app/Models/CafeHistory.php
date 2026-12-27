<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['id_cafe', 'nama_cafe', 'aktivitas', 'ringkasan', 'oleh'])]
class CafeHistory extends Model
{
    protected $table = 'cafe_history';

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }
}
