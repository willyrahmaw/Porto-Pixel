<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\Testimonial;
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
}
