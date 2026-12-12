<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use SoftDeletes, Notifiable;

    protected $fillable = [
        'nama',
        'nis',
        'email',
        'no_hp',
        'alamat',
        'password',
        'role',
        'kelas',
        'jurusan_id',
        'foto_profil',
        'bio',
        'alamat_kampung',
        'alamat_rt',
        'alamat_rw',
        'alamat_desa',
        'alamat_kecamatan', 
        'alamat_kabupaten',
        'alamat_provinsi',
        'alamat_kode_pos',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function surveys()
    {
        return $this->hasMany(Survey::class, 'created_by');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'user_id');
    }

    public function jurusan(): BelongsTo
    {
        return $this->belongsTo(Jurusan::class);
    }
}