<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkflowStep;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkflowController extends Controller
{
    public function index(): View
    {
        $steps = WorkflowStep::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.workflow.index', compact('steps'));
    }

    public function store(Request $request): RedirectResponse
    {
        WorkflowStep::create($this->validated($request));

        return back()->with('status', 'Langkah cara kerja berhasil ditambahkan.');
    }

    public function update(Request $request, WorkflowStep $cara_kerja): RedirectResponse
    {
        $cara_kerja->update($this->validated($request));

        return back()->with('status', 'Langkah cara kerja berhasil diperbarui.');
    }

    public function destroy(WorkflowStep $cara_kerja): RedirectResponse
    {
        $cara_kerja->delete();

        return back()->with('status', 'Langkah cara kerja berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'eyebrow' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'tags' => ['required', 'string'],
            'icon_class' => ['required', 'string', 'max:100'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $data['tags'] = array_values(array_filter(array_map('trim', explode(',', $data['tags']))));
        $data['is_highlighted'] = $request->boolean('is_highlighted');

        return $data;
    }
}
