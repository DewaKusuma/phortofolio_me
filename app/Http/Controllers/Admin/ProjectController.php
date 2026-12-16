<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');
        $projects = Project::with('category')
            ->when($search, fn ($q) => $q->where('title_en', 'like', "%{$search}%")->orWhere('title_id', 'like', "%{$search}%"))
            ->orderBy('display_order')
            ->paginate(12);

        return view('admin.projects.index', compact('projects', 'search'));
    }

    public function create(): View
    {
        $categories = ProjectCategory::orderBy('display_order')->get();

        return view('admin.projects.form', ['project' => new Project, 'categories' => $categories]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['slug'] = Str::slug($data['title_en']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project created.');
    }

    public function edit(Project $project): View
    {
        $categories = ProjectCategory::orderBy('display_order')->get();

        return view('admin.projects.form', compact('project', 'categories'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $data = $this->validateProject($request);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_published'] = $request->boolean('is_published');

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('success', 'Project updated.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('success', 'Project deleted.');
    }

    private function validateProject(Request $request): array
    {
        return $request->validate([
            'project_category_id' => ['nullable', 'exists:project_categories,id'],
            'title_en' => ['required', 'string', 'max:160'],
            'title_id' => ['required', 'string', 'max:160'],
            'short_description_en' => ['required', 'string', 'max:500'],
            'short_description_id' => ['required', 'string', 'max:500'],
            'overview_en' => ['nullable', 'string'],
            'overview_id' => ['nullable', 'string'],
            'role_en' => ['nullable', 'string', 'max:120'],
            'role_id' => ['nullable', 'string', 'max:120'],
            'technology_stack' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:completed,in_development,maintenance'],
            'live_url' => ['nullable', 'url', 'max:255'],
            'repository_url' => ['nullable', 'url', 'max:255'],
            'display_order' => ['integer', 'min:0'],
        ]);
    }
}
