<?php

namespace App\Http\Controllers;

use App\Models\BlockedIp;
use App\Models\Client;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;
use Throwable;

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
        return view('pages.kirim-testimoni', [
            'formToken' => Crypt::encryptString((string) now()->timestamp),
        ]);
    }

    public function storeTestimonial(Request $request): RedirectResponse
    {
        // 1. Honeypot check: bots often auto-fill hidden fields -> Permanent IP Ban
        if ($request->filled('website_url')) {
            BlockedIp::ban($request->ip(), 'Bot Honeypot (/kirim-testimoni)', '/' . $request->path());
            abort(403, 'Akses IP Anda diblokir permanen.');
        }

        // 2. Minimum human fill time check (>= 2 seconds since form rendered)
        try {
            $startedAt = (int) Crypt::decryptString((string) $request->input('form_token'));
            if (now()->timestamp - $startedAt < 2) {
                return redirect()->route('testimoni.create.public')
                    ->withInput()
                    ->with('testimonial_error', 'Pengiriman terlalu cepat. Silakan isi form secara wajar.');
            }
        } catch (Throwable) {
            return redirect()->route('testimoni.create.public')
                ->withInput()
                ->with('testimonial_error', 'Token form tidak valid. Silakan muat ulang halaman.');
        }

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
