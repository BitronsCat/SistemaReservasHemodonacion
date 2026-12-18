<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MainController extends Controller
{
    public function index()
    {
        return view('pages.home');
    }
    public function about_us()
    {
        return view('pages.about-us');
    }
    public function donate()
    {
        return view('pages.donate');
    }
}
