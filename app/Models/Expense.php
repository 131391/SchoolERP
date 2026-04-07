<?php

namespace App\Models;

use App\Traits\HasSchoolScope;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Expense extends Model
{
    use HasFactory, HasSchoolScope, SoftDeletes;

    protected $fillable = [
        'school_id',
        'expense_category_id',
        'academic_session_id',
        'title',
        'amount',
        'date',
    ];

    protected function casts(): array
    {
        return [
            'school_id' => 'integer',
            'expense_category_id' => 'integer',
            'academic_session_id' => 'integer',
            'amount' => 'decimal:2',
            'date' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class, 'expense_category_id');
    }
}
