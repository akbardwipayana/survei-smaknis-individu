<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaranMasukan extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'kelas',
        'kategori',
        'jenis_pengajuan',
        'kategori_survei',
        'judul',
        'pesan',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}