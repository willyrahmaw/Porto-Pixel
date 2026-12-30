<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SkillController extends Controller
{
    public function index(): View
    {
        $skills = Skill::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.skills.index', compact('skills'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon_class' => ['required', 'string', 'max:100'],
            'icon_color' => ['required', 'string', 'max:30'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_active'] = true;

        Skill::create($data);

        return back()->with('status', 'Keahlian berhasil ditambahkan.');
    }

    public function update(Request $request, Skill $keahlian): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'icon_class' => ['required', 'string', 'max:100'],
            'icon_color' => ['required', 'string', 'max:30'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        $keahlian->update($data);

        return back()->with('status', 'Keahlian berhasil diperbarui.');
    }

    public function destroy(Skill $keahlian): RedirectResponse
    {
        $keahlian->delete();

        return back()->with('status', 'Keahlian berhasil dihapus.');
    }
}
