<?php

namespace App\Http\Controllers;

class SeniorConnectController extends Controller
{
    public function home()
    {
        return view('welcome');
    }

    public function services()
    {
        return view('services');
    }
}