<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $categories = ProjectCategory::orderBy('display_order')->get();
        $activeCategory = $request->query('category');

        $projects = Project::published()
            ->with('category')
            ->when($activeCategory, function ($query, $slug) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
            })
            ->get();

        return view('frontend.projects.index', compact('projects', 'categories', 'activeCategory'));
    }

    public function show(string $slug): View
    {
        $project = Project::published()
            ->where('slug', $slug)
            ->with(['category', 'images'])
            ->firstOrFail();

        $nextProject = Project::published()
            ->where('id', '!=', $project->id)
            ->where('display_order', '>=', $project->display_order)
            ->first()
            ?? Project::published()->where('id', '!=', $project->id)->first();

        return view('frontend.projects.show', compact('project', 'nextProject'));
    }
}
