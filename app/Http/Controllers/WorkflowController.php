<?php

namespace App\Http\Controllers;

use App\Models\WorkflowStep;
use Illuminate\View\View;

class WorkflowController extends Controller
{
    public function index(): View
    {
        $steps = WorkflowStep::orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.cara-kerja', compact('steps'));
    }
}
