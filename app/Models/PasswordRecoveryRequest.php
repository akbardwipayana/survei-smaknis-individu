<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PasswordRecoveryRequest extends Model
{
    protected $fillable = [
        'user_id',
        'nama',
        'nis',
        'email',
        'no_hp',
        'role',
        'alasan',
        'status',
        'processed_by',
        'catatan_admin',
        'processed_at',
    ];

    protected $casts = [
        'processed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }
}