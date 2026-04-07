<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mark extends Model
{
    use HasFactory, HasSchoolScope;

    protected $fillable = [
        'school_id',
        'student_id',
        'subject_id',
        'school_class_id',
        'section_id',
        'exam_id',
        'academic_session_id',
        'mark_obtained',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'school_id' => 'integer',
            'student_id' => 'integer',
            'subject_id' => 'integer',
            'school_class_id' => 'integer',
            'section_id' => 'integer',
            'exam_id' => 'integer',
            'academic_session_id' => 'integer',
            'mark_obtained' => 'decimal:2',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }
}
