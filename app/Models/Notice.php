<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notice extends Model
{
    use HasFactory, HasSchoolScope, SoftDeletes;

    protected $fillable = [
        'school_id',
        'academic_session_id',
        'title',
        'body',
        'date',
        'show_on_website',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'school_id' => 'integer',
            'academic_session_id' => 'integer',
            'date' => 'date',
            'show_on_website' => 'boolean',
        ];
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function audiences(): HasMany
    {
        return $this->hasMany(NoticeAudience::class);
    }
}
