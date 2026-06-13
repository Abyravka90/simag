<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

#[Fillable([
    'name', 'email', 'password', 'nik', 'nip', 'nuptk',
    'tempat_lahir', 'tanggal_lahir', 'agama', 'alamat', 'telepon', 'foto_profil',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tanggal_lahir' => 'date',
        ];
    }

    public function mapelDiampu(): BelongsToMany
    {
        return $this->belongsToMany(Mapel::class, 'mapel_user')
            ->withPivot('kelas_id')
            ->withTimestamps();
    }

    public function kelasDiampu(): BelongsToMany
    {
        return $this->belongsToMany(Kelas::class, 'mapel_user')
            ->withPivot('mapel_id')
            ->withTimestamps();
    }
}
