<?php

namespace App\Http\Controllers;

use App\Models\AboutProfile;
use App\Models\Client;
use App\Models\Project;
use App\Models\Service;
use App\Models\Skill;
use App\Models\Testimonial;
use App\Models\WorkflowStep;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('pages.home', [
            'about' => AboutProfile::current(),
            'projects' => Project::with('images')->where('is_published', true)->orderBy('sort_order')->orderByDesc('id')->get(),
            'skills' => Skill::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'services' => Service::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'steps' => WorkflowStep::orderBy('sort_order')->orderBy('id')->get(),
            'clients' => Client::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get(),
            'testimonials' => Testimonial::where('is_published', true)->orderBy('sort_order')->orderBy('id')->get(),
        ]);
    }
}
