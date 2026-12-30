<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.services.index', compact('services'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = true;
        Service::create($data);

        return back()->with('status', 'Layanan berhasil ditambahkan.');
    }

    public function update(Request $request, Service $jasa): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $jasa->update($data);

        return back()->with('status', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $jasa): RedirectResponse
    {
        $jasa->delete();

        return back()->with('status', 'Layanan berhasil dihapus.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'badge' => ['required', 'string', 'max:50'],
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string'],
            'tags' => ['required', 'string'],
            'icon_class' => ['required', 'string', 'max:100'],
            'accent_color' => ['required', 'in:rose,orange,cyan,emerald'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        $data['tags'] = array_values(array_filter(array_map('trim', explode(',', $data['tags']))));

        return $data;
    }
}
