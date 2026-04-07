<?php

namespace App\Livewire\Dashboard;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use App\Models\Invoice;
use Livewire\Component;

class AdminDashboard extends Component
{
    public function render()
    {
        $schoolId = auth()->user()->school_id;

        $stats = [
            'students' => Student::where('school_id', $schoolId)->count(),
            'teachers' => Teacher::where('school_id', $schoolId)->count(),
            'users' => User::where('school_id', $schoolId)->count(),
            'revenue_month' => Invoice::where('school_id', $schoolId)
                    ->where('status', 'paid')
                    ->whereMonth('created_at', now()->month)
                    ->sum('total_amount'),
        ];

        return view('livewire.dashboard.admin-dashboard', compact('stats'));
    }
}
