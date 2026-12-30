<?php

namespace App\Http\Controllers;

use App\Models\AboutProfile;
use App\Models\Project;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function index(): View
    {
        $about = AboutProfile::current();
        $projectCount = Project::where('is_published', true)->count();

        return view('pages.tentang', compact('about', 'projectCount'));
    }
}
