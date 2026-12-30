<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:100'],
            'company' => ['required', 'string', 'max:120'],
            'quote' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['is_published'] = true;

        Testimonial::create($data);

        return back()->with('status', 'Testimoni berhasil ditambahkan.');
    }

    public function update(Request $request, Testimonial $testimoni): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:100'],
            'company' => ['required', 'string', 'max:120'],
            'quote' => ['required', 'string'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['is_published'] = $request->boolean('is_published');

        $testimoni->update($data);

        return back()->with('status', 'Testimoni berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimoni): RedirectResponse
    {
        $testimoni->delete();

        return back()->with('status', 'Testimoni berhasil dihapus.');
    }
}
