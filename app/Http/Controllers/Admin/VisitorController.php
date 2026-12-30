<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitorLog;
use Illuminate\View\View;

class VisitorController extends Controller
{
    public function index(): View
    {
        $summary = VisitorLog::summary();
        $visitors = VisitorLog::orderByDesc('visit_date')
            ->orderByDesc('updated_at')
            ->limit(100)
            ->get();

        return view('admin.visitors.index', compact('summary', 'visitors'));
    }
}
