<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Grade extends Model
{
    use HasFactory, HasSchoolScope;

    protected $fillable = [
        'school_id',
        'name',
        'grade_point',
        'mark_from',
        'mark_upto',
        'comment',
    ];

    protected function casts(): array
    {
        return [
            'school_id' => 'integer',
            'grade_point' => 'decimal:2',
            'mark_from' => 'decimal:2',
            'mark_upto' => 'decimal:2',
        ];
    }
}
