<?php

namespace App\Http\Controllers;

use App\Models\AboutProfile;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $about = AboutProfile::current();

        return view('pages.tentang', compact('about'));
    }
}
