<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $testimonials = Testimonial::where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.klien', compact('clients', 'testimonials'));
    }

    public function createTestimonial(): View
    {
        return view('pages.kirim-testimoni');
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'client_name' => ['required', 'string', 'max:120'],
            'role' => ['required', 'string', 'max:100'],
            'company' => ['required', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'max:600'],
        ]);

        $data['is_anonymous'] = $request->boolean('is_anonymous');
        $data['is_published'] = true;
        $data['sort_order'] = ((int) Testimonial::max('sort_order')) + 1;

        Testimonial::create($data);

        return redirect()->route('testimoni.create.public')->with('testimonial_status', 'Terima kasih! Testimoni Anda berhasil dikirim dan kini tampil di portofolio.');
    }
}
