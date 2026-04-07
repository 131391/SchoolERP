<?php

namespace App\Http\Controllers;

use App\Models\AcademicSession;
use App\Models\ClassRoom;
use App\Models\Department;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use Illuminate\Contracts\View\View;

class AcademicOverviewController extends Controller
{
    public function __invoke(): View
    {
        return view('academic.overview', [
            'sessions' => AcademicSession::query()->orderByDesc('is_active')->orderBy('name')->get(),
            'classes' => SchoolClass::query()->orderBy('sort_order')->get(),
            'sections' => Section::query()->with('schoolClass')->orderBy('sort_order')->get(),
            'subjects' => Subject::query()->with(['schoolClass', 'academicSession'])->orderBy('name')->get(),
            'departments' => Department::query()->orderBy('name')->get(),
            'classRooms' => ClassRoom::query()->orderBy('name')->get(),
        ]);
    }
}
