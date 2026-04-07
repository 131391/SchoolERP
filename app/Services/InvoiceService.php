<?php

namespace App\Services;

use App\Models\Invoice;
use Illuminate\Support\Collection;

class InvoiceService
{
    /**
     * Create a single invoice.
     */
    public function createSingle(array $data): Invoice
    {
        return Invoice::create($data);
    }

    /**
     * Create invoices for all students in a class.
     */
    public function createMass(int $classId, int $sessionId, string $title, float $amount, int $schoolId): Collection
    {
        $studentIds = \App\Models\StudentEnrolment::where('school_class_id', $classId)
            ->where('academic_session_id', $sessionId)
            ->where('school_id', $schoolId)
            ->pluck('student_id');

        $invoices = collect();
        foreach ($studentIds as $studentId) {
            $invoices->push(Invoice::create([
                'student_id' => $studentId,
                'school_class_id' => $classId,
                'academic_session_id' => $sessionId,
                'school_id' => $schoolId,
                'title' => $title,
                'total_amount' => $amount,
                'paid_amount' => 0,
                'status' => 'unpaid',
            ]));
        }

        return $invoices;
    }
}
