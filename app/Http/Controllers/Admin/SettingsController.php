<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SettingsController extends Controller
{
    public function school()
    {
        return view('admin.settings.school');
    }

    public function smtp()
    {
        return view('admin.settings.smtp');
    }

    public function payment()
    {
        return view('admin.settings.payment');
    }

    public function language()
    {
        return view('admin.settings.language');
    }
}
