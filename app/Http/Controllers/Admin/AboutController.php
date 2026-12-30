<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutProfile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        $about = AboutProfile::current();

        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'eyebrow' => ['required', 'string', 'max:100'],
            'heading' => ['required', 'string', 'max:150'],
            'heading_accent' => ['required', 'string', 'max:150'],
            'bio_paragraph_1' => ['required', 'string'],
            'bio_paragraph_2' => ['required', 'string'],
            'projects_count' => ['required', 'string', 'max:20'],
            'users_count' => ['required', 'string', 'max:20'],
            'satisfaction_rate' => ['required', 'string', 'max:20'],
        ]);

        $about = AboutProfile::first();
        if ($about) {
            $about->update($data);
        } else {
            AboutProfile::create($data);
        }

        return back()->with('status', 'Profil Tentang Saya berhasil diperbarui.');
    }
}
