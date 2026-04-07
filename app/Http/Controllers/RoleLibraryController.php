<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookIssue;
use Illuminate\Contracts\View\View;

class RoleLibraryController extends Controller
{
    public function teacher(): View
    {
        return view('library.teacher-overview', $this->libraryData());
    }

    public function student(): View
    {
        $data = $this->libraryData();
        $data['issues'] = BookIssue::query()->with('book')->where('student_id', auth()->id())->latest()->get();
        return view('library.student-overview', $data);
    }

    public function parent(): View
    {
        return view('library.parent-overview', $this->libraryData());
    }

    private function libraryData(): array
    {
        return [
            'books' => Book::query()->orderBy('name')->get(),
            'issues' => BookIssue::query()->with(['book', 'student'])->latest()->get(),
        ];
    }
}
