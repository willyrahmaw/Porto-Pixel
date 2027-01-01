<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Support\SitemapGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function edit(): View
    {
        $setting = SiteSetting::current();

        return view('admin.seo.edit', compact('setting'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'seo_title' => ['required', 'string', 'max:160'],
            'seo_description' => ['required', 'string', 'max:320'],
            'seo_keywords' => ['nullable', 'string', 'max:1000'],
            'seo_robots' => ['required', Rule::in(['index, follow', 'noindex, nofollow', 'index, nofollow', 'noindex, follow'])],
            'seo_google_verification' => ['nullable', 'string', 'max:255'],
            'seo_head_tags' => ['nullable', 'string', 'max:4000'],
            'seo_og_image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $setting = SiteSetting::first() ?? SiteSetting::create(SiteSetting::current()->toArray());

        if ($request->hasFile('seo_og_image_file')) {
            if ($setting->seo_og_image) {
                Storage::disk('public')->delete($setting->seo_og_image);
            }
            $data['seo_og_image'] = $request->file('seo_og_image_file')->store('seo', 'public');
        }

        unset($data['seo_og_image_file']);
        $setting->update($data);

        SitemapGenerator::generate();

        return back()->with('status', 'Pengaturan SEO berhasil disimpan & sitemap.xml diperbarui.');
    }
}
