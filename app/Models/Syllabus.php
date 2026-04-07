<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Syllabus extends Model
{
    use HasSchoolScope;

    protected $table = 'syllabi';

    protected $fillable = [
        'school_class_id',
        'section_id',
        'subject_id',
        'academic_session_id',
        'school_id',
        'title',
        'file_path',
    ];

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
