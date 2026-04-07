<?php

namespace App\Http\Controllers\Admin\Communication;

use App\Http\Controllers\Controller;

class NewsletterController extends Controller
{
    public function index()
    {
        return view('admin.communication.newsletters');
    }
}
