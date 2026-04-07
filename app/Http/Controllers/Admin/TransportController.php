<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class TransportController extends Controller
{
    public function vehicles()
    {
        return view('admin.transport.vehicles');
    }

    public function trips()
    {
        return view('admin.transport.trips');
    }
}
