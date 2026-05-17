<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function about()
    {
        return view('frontend.pages.about');
    }
}
