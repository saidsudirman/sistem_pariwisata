<?php

namespace App\Http\Controllers\Wisatawan;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{
    public function index()
    {
        return view('wisatawan.about');
    }
}