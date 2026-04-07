<?php

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use App\Models\Notice;
use Illuminate\Contracts\View\View;

class RoleCommunicationController extends Controller
{
    public function teacher(): View
    {
        return view('communication.teacher-overview', $this->communicationData());
    }

    public function student(): View
    {
        return view('communication.student-overview', $this->communicationData());
    }

    public function parent(): View
    {
        return view('communication.parent-overview', $this->communicationData());
    }

    private function communicationData(): array
    {
        return [
            'notices' => Notice::query()->latest('date')->get(),
            'events' => CalendarEvent::query()->orderByDesc('start_date')->get(),
        ];
    }
}
