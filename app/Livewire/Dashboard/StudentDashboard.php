<?php

namespace App\Livewire\Dashboard;

use App\Models\Routine;
use App\Models\Mark;
use App\Models\Student;
use Livewire\Component;

class StudentDashboard extends Component
{
    public function render()
    {
        $user = auth()->user();
        
        $profile = Student::where('user_id', $user->id)->first();

        // Basic mock stats assuming student is found
        $stats = [
            'recent_marks' => $profile ? Mark::where('student_id', $profile->user_id)->count() : 0,
            'todays_classes' => $profile && $profile->class_id 
                                ? Routine::where('class_id', $profile->class_id)->where('day', match(now()->dayOfWeekIso) {
                                    1 => 'monday', 2 => 'tuesday', 3 => 'wednesday', 4 => 'thursday', 5 => 'friday', 6 => 'saturday', 7 => 'sunday'
                                })->count() : 0,
        ];

        return view('livewire.dashboard.student-dashboard', compact('stats'));
    }
}
