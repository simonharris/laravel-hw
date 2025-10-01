<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HelloController extends Controller
{
    public function helloWorld(): view
    {
        return view('hello');
    }
}
