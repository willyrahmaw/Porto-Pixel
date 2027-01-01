<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::current();

        return view('admin.settings.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_greeting' => ['required', 'string', 'max:120'],
            'hero_intro_prefix' => ['required', 'string', 'max:120'],
            'hero_typed_roles' => ['required', 'string'],
            'hero_location' => ['required', 'string', 'max:120'],
            'marquee_items' => ['nullable', 'string', 'max:500'],
            'whatsapp_number' => ['required', 'string', 'max:30'],
            'whatsapp_number_2' => ['nullable', 'string', 'max:30'],
            'contact_email' => ['required', 'email', 'max:150'],
            'github_url' => ['required', 'url', 'max:255'],
            'instagram_url' => ['required', 'url', 'max:255'],
            'linkedin_url' => ['required', 'url', 'max:255'],
            'footer_cta_title' => ['required', 'string', 'max:255'],
            'copyright_text' => ['required', 'string', 'max:255'],
        ]);

        $roles = array_values(array_filter(array_map('trim', explode(',', $data['hero_typed_roles']))));
        $data['hero_typed_roles'] = $roles ?: ['Web Developer'];

        $marquee = array_values(array_filter(array_map('trim', explode(',', $data['marquee_items'] ?? ''))));
        $data['marquee_items'] = $marquee ?: ['WILLY RAHMA WIJAYA', 'CREATIVE WEB DEVELOPER', 'FRONTEND ARCHITECTURE', 'INTERACTIVE UI / UX', 'HIGH PERFORMANCE WEB'];

        $setting = SiteSetting::first();
        if ($setting) {
            $setting->update($data);
        } else {
            SiteSetting::create($data);
        }

        return back()->with('status', 'Pengaturan Hero & Kontak berhasil diperbarui.');
    }
}
