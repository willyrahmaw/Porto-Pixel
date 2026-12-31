<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\SitemapGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        $projects = Project::withCount('images')->orderBy('sort_order')->orderByDesc('id')->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create(): View
    {
        return view('admin.projects.form', [
            'project' => new Project([
                'accent_color' => 'rose',
                'category' => 'webapp',
                'is_published' => true,
                'sort_order' => 1,
            ]),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $project = Project::create($data);
        $this->storeUploadedImages($request, $project);
        SitemapGenerator::generate();

        return redirect()->route('admin.proyek.edit', $project)->with('status', 'Proyek berhasil ditambahkan.');
    }

    public function edit(Project $proyek): View
    {
        $proyek->load('images');

        return view('admin.projects.form', ['project' => $proyek]);
    }

    public function update(Request $request, Project $proyek): RedirectResponse
    {
        $data = $this->validated($request, $proyek->id);
        $proyek->update($data);
        $this->storeUploadedImages($request, $proyek);
        SitemapGenerator::generate();

        return redirect()->route('admin.proyek.edit', $proyek)->with('status', 'Proyek berhasil diperbarui.');
    }

    public function destroy(Project $proyek): RedirectResponse
    {
        foreach ($proyek->images as $img) {
            Storage::disk('public')->delete($img->image_path);
        }
        $proyek->delete();
        SitemapGenerator::generate();

        return redirect()->route('admin.proyek.index')->with('status', 'Proyek berhasil dihapus.');
    }

    public function destroyImage(Project $proyek, ProjectImage $image): RedirectResponse
    {
        if ($image->project_id === $proyek->id) {
            Storage::disk('public')->delete($image->image_path);
            $image->delete();
        }

        return back()->with('status', 'Gambar proyek berhasil dihapus.');
    }

    private function storeUploadedImages(Request $request, Project $project): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $nextOrder = ((int) $project->images()->max('sort_order')) + 1;

        foreach ($request->file('images') as $file) {
            if (! $file || ! $file->isValid()) {
                continue;
            }
            $path = $file->store('projects', 'public');
            $project->images()->create([
                'image_path' => $path,
                'sort_order' => $nextOrder++,
            ]);
        }
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200', 'unique:projects,slug,' . $ignoreId],
            'category' => ['required', 'in:webapp,company,landing'],
            'badge_label' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string'],
            'tech_stack' => ['required', 'string'],
            'demo_url' => ['nullable', 'string', 'max:255'],
            'repo_url' => ['nullable', 'string', 'max:255'],
            'accent_color' => ['required', 'in:rose,orange,cyan,emerald'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        unset($data['images']);
        $data['slug'] = $data['slug'] ?: Str::slug($data['title']);
        $data['summary'] = Str::limit(trim(strip_tags($data['description'])), 165);
        $data['tech_stack'] = array_values(array_filter(array_map('trim', explode(',', $data['tech_stack']))));
        $data['is_published'] = $request->boolean('is_published');

        return $data;
    }
}
