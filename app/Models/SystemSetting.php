<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SystemSetting extends Model
{
    use HasFactory, HasSchoolScope;

    protected $fillable = [
        'school_id',
        'group',
        'key',
        'value',
    ];

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
