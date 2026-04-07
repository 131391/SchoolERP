<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class FrontendController extends Controller
{
    public function pages()
    {
        return view('admin.frontend.pages');
    }

    public function events()
    {
        return view('admin.frontend.events');
    }

    public function sliders()
    {
        return view('admin.frontend.sliders');
    }

    public function galleries()
    {
        return view('admin.frontend.galleries');
    }
}
