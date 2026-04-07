<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmtpSetting extends Model
{
    protected $fillable = [
        'school_id',
        'protocol',
        'host',
        'port',
        'username',
        'password',
        'encryption',
        'from_address',
        'from_name',
    ];

    protected $hidden = ['password'];

    protected $casts = [
        'password' => 'encrypted',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
