<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;

class PagesController extends Controller
{
    public function landing()
    {
        return view('pages.landing');
    }
    public function about()
    {
        return view('pages.about');
    }
    public function contact()
    {
        return view('pages.contact');
    }



}
