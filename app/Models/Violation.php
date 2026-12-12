<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    protected $fillable = [
        'survey_id',
        'user_id',
        'status_penanganan',
        'jenis_sanksi',
        'catatan',
        'terdeteksi_pada',
    ];

    protected $casts = [
        'terdeteksi_pada' => 'datetime',
    ];

    public function survey()
    {
        return $this->belongsTo(Survey::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}