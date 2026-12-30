<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.keahlian', compact('skills'));
    }
}
