<?php

namespace App\Services;

use App\Models\ParentProfile;
use App\Models\Student;
use App\Models\StudentEnrolment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentImportService
{
    /**
     * Import students from CSV file.
     */
    public function importCsv(UploadedFile $file, int $classId, int $sectionId, int $sessionId, int $schoolId): array
    {
        $handle = fopen($file->getRealPath(), 'r');
        $header = fgetcsv($handle); // skip header row

        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) < 3) {
                    $skipped++;
                    continue;
                }

                [$name, $email, $password] = $row;

                if (User::where('email', $email)->exists()) {
                    $skipped++;
                    $errors[] = "Duplicate email: {$email}";
                    continue;
                }

                $this->createStudentRecord($name, $email, $password, $classId, $sectionId, $sessionId, $schoolId);
                $created++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        fclose($handle);

        return ['created' => $created, 'skipped' => $skipped, 'errors' => $errors];
    }

    /**
     * Import students from Excel file.
     */
    public function importExcel(UploadedFile $file, int $classId, int $sectionId, int $sessionId, int $schoolId): array
    {
        $rows = \Maatwebsite\Excel\Facades\Excel::toArray(null, $file)[0] ?? [];

        $created = 0;
        $skipped = 0;
        $errors = [];

        DB::beginTransaction();
        try {
            // Skip header row
            foreach (array_slice($rows, 1) as $row) {
                $name = $row[0] ?? '';
                $email = $row[1] ?? '';
                $password = $row[2] ?? '';

                if (!$name || !$email) {
                    $skipped++;
                    continue;
                }

                if (User::where('email', $email)->exists()) {
                    $skipped++;
                    $errors[] = "Duplicate email: {$email}";
                    continue;
                }

                $this->createStudentRecord($name, $email, $password, $classId, $sectionId, $sessionId, $schoolId);
                $created++;
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }

        return ['created' => $created, 'skipped' => $skipped, 'errors' => $errors];
    }

    private function createStudentRecord(string $name, string $email, string $password, int $classId, int $sectionId, int $sessionId, int $schoolId): Student
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password ?: str()->random(8)),
            'school_id' => $schoolId,
            'status' => true,
        ]);
        $user->assignRole('student');

        $student = Student::create([
            'user_id' => $user->id,
            'school_id' => $schoolId,
            'code' => $schoolId . '-' . $classId . '-' . str_pad(random_int(0, 9999), 4, '0', STR_PAD_LEFT),
        ]);

        StudentEnrolment::create([
            'student_id' => $student->id,
            'school_class_id' => $classId,
            'section_id' => $sectionId,
            'academic_session_id' => $sessionId,
            'school_id' => $schoolId,
        ]);

        return $student;
    }
}
