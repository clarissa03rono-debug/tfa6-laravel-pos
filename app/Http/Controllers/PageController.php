<?php

namespace App\Http\Controllers;

/*
 * Static pages from TFA5. If you already have your own PageController and
 * home/about views from TFA5, keep yours and skip this file and resources/views/pages/.
 */
class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function about()
    {
        return view('pages.about');
    }
}
