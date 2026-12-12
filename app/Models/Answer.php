<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Answer extends Model
{
    protected $fillable = [
        'response_id',
        'question_id',
        'option_id',
        'teks',
        'nilai_manual',
        'catatan_penilaian',
        'dinilai_oleh',
        'dinilai_pada',
    ];

    protected $casts = [
        'nilai_manual' => 'decimal:2',
        'dinilai_pada' => 'datetime',
    ];

    public function response()
    {
        return $this->belongsTo(Response::class, 'response_id');
    }

    public function question()
    {
        return $this->belongsTo(Question::class, 'question_id');
    }

    public function option()
    {
        return $this->belongsTo(Option::class, 'option_id');
    }

    public function penilai()
    {
        return $this->belongsTo(User::class, 'dinilai_oleh');
    }
}