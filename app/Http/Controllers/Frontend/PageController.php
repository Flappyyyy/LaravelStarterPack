<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    /**
     * Homepage
     */
    public function home()
    {
        return view('frontend.pages.home');
    }

    /**
     * About page
     */
    public function about()
    {
        return view('frontend.pages.about');
    }

    /**
     * Contact page
     */
    public function contact()
    {
        return view('frontend.pages.contact');
    }
}
