<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class CommunicationController extends Controller
{
    public function notices()
    {
        return view('admin.communication.index');
    }

    public function events()
    {
        return view('admin.frontend.events');
    }
}
