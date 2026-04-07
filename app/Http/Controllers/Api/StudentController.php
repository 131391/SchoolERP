<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Notice;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function profile(Request $request)
    {
        $user = $request->user();
        
        if ($user->role !== 'student') {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $student = Student::where('user_id', $user->id)
            ->with(['class', 'section', 'parent.user'])
            ->first();

        return response()->json([
            'profile' => $student,
        ]);
    }

    public function notices(Request $request)
    {
        $user = $request->user();
        
        $notices = Notice::where('school_id', $user->school_id)
            ->where(function($q) {
                $q->whereNull('show_on_website')
                  ->orWhere('show_on_website', true);
            })
            ->latest()
            ->take(10)
            ->get();

        return response()->json([
            'notices' => $notices,
        ]);
    }
}
