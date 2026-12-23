<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
class SeniorConnectController extends Controller
{
    public function home()
    {
        $announcements = Announcement::latest()->get();

        return view('welcome', compact('announcements'));
    }

    public function services()
    {
        return view('services');
    }
}
