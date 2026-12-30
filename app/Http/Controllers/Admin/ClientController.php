<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ClientController extends Controller
{
    public function index(): View
    {
        $clients = Client::orderBy('sort_order')->orderBy('id')->get();

        return view('admin.clients.index', compact('clients'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon_class' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            $data['logo_path'] = $request->file('logo')->store('clients', 'public');
        }

        unset($data['logo']);
        $data['icon_class'] = $data['icon_class'] ?: 'fa-solid fa-building';
        $data['is_active'] = true;

        Client::create($data);

        return back()->with('status', 'Klien berhasil ditambahkan.');
    }

    public function update(Request $request, Client $klien): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'icon_class' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
            'sort_order' => ['required', 'integer', 'min:0'],
        ]);

        if ($request->hasFile('logo')) {
            if ($klien->logo_path) {
                Storage::disk('public')->delete($klien->logo_path);
            }
            $data['logo_path'] = $request->file('logo')->store('clients', 'public');
        }

        unset($data['logo']);
        $data['icon_class'] = $data['icon_class'] ?: ($klien->icon_class ?: 'fa-solid fa-building');
        $data['is_active'] = $request->boolean('is_active');

        $klien->update($data);

        return back()->with('status', 'Klien berhasil diperbarui.');
    }

    public function destroy(Client $klien): RedirectResponse
    {
        if ($klien->logo_path) {
            Storage::disk('public')->delete($klien->logo_path);
        }
        $klien->delete();

        return back()->with('status', 'Klien berhasil dihapus.');
    }
}
