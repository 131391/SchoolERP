<?php

namespace App\Services;

use App\Models\Student;
use App\Models\StudentEnrolment;

class PromotionService
{
    /**
     * Promote selected students from one class/session to another.
     */
    public function promote(
        array $studentIds,
        int $classToId,
        int $sessionToId,
        array $sectionMapping,
        int $schoolId
    ): int {
        $count = 0;

        foreach ($studentIds as $studentId) {
            $sectionId = $sectionMapping[$studentId] ?? null;
            if (!$sectionId) {
                continue;
            }

            $exists = StudentEnrolment::where('student_id', $studentId)
                ->where('school_class_id', $classToId)
                ->where('academic_session_id', $sessionToId)
                ->exists();

            if (!$exists) {
                StudentEnrolment::create([
                    'student_id' => $studentId,
                    'school_class_id' => $classToId,
                    'section_id' => $sectionId,
                    'academic_session_id' => $sessionToId,
                    'school_id' => $schoolId,
                ]);
                $count++;
            }
        }

        return $count;
    }
}
