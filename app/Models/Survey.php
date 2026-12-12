<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Survey extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'judul',
        'deskripsi',
        'status',
        'created_by',
        'kategori',
        'tanggal_mulai',
        'tanggal_selesai',
        'wajib_diisi',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'wajib_diisi' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function questions()
    {
        return $this->hasMany(Question::class, 'survey_id');
    }

    public function responses()
    {
        return $this->hasMany(Response::class, 'survey_id');
    }

    public function violations()
    {
        return $this->hasMany(Violation::class, 'survey_id');
    }
}