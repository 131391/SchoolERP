<?php

namespace App\Services;

use App\Models\Attendance;
use Illuminate\Support\Collection;

class AttendanceService
{
    /**
     * Take or update attendance via upsert pattern.
     */
    public function take(array $attendanceData): int
    {
        $count = 0;
        foreach ($attendanceData as $entry) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $entry['student_id'],
                    'date' => $entry['date'],
                ],
                [
                    'school_class_id' => $entry['school_class_id'],
                    'section_id' => $entry['section_id'],
                    'school_id' => $entry['school_id'],
                    'status' => $entry['status'],
                ]
            );
            $count++;
        }
        return $count;
    }

    /**
     * Get monthly attendance data for a section.
     */
    public function getMonthlyReport(int $classId, int $sectionId, int $month, int $year, int $schoolId): Collection
    {
        return Attendance::where('school_id', $schoolId)
            ->where('school_class_id', $classId)
            ->where('section_id', $sectionId)
            ->whereMonth('date', $month)
            ->whereYear('date', $year)
            ->with('student.user')
            ->get()
            ->groupBy('student_id');
    }
}
