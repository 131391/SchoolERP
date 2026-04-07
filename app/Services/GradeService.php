<?php

namespace App\Services;

use App\Models\Grade;

class GradeService
{
    public function resolveGrade(float $mark): ?Grade
    {
        return Grade::query()
            ->where('mark_from', '<=', $mark)
            ->where('mark_upto', '>=', $mark)
            ->orderByDesc('mark_from')
            ->first();
    }
}
