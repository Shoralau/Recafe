<?php

namespace App\Models;

use Database\Factories\PenggunaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// fillable adalah atribut yang dapat diisi secara massal, sedangkan hidden adalah
// atribut yang disembunyikan saat model dikonversi menjadi array atau JSON.
// Dalam hal ini, atribut 'id_pengguna', 'email', 'username', 'password', dan 'role'
// dapat diisi secara massal, sedangkan atribut 'password' akan disembunyikan saat model
// dikonversi menjadi array atau JSON.
#[Fillable(['id_pengguna', 'email', 'username', 'password', 'role'])]
#[Hidden(['password'])]
class Pengguna extends Authenticatable
{
    /** @use HasFactory<PenggunaFactory> */
    use HasFactory, Notifiable;

    protected $table = 'pengguna';

    protected $primaryKey = 'id_pengguna';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */

    // casts adalah atribut yang harus dikonversi ke tipe data tertentu saat
    // diambil dari database.
    // Dalam hal ini, atribut 'password' akan dikonversi menjadi tipe data 'hashed'
    // saat diambil dari database.
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function preferensi(): HasMany
    {
        return $this->hasMany(Preferensi::class, 'id_pengguna', 'id_pengguna');
    }
}
