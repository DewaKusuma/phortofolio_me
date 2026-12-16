@extends('layouts.admin')

@section('title', $project->exists ? 'Edit Project' : 'New Project')

@section('content')
<h1 class="font-display text-3xl font-semibold mb-6">{{ $project->exists ? 'Edit Project' : 'New Project' }}</h1>

<form method="POST" action="{{ $project->exists ? route('admin.projects.update', $project) : route('admin.projects.store') }}" class="bg-white border border-[#C5C5BC] p-6 space-y-4">
    @csrf
    @if($project->exists) @method('PUT') @endif

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase mb-1">Title (EN) *</label>
            <input name="title_en" value="{{ old('title_en', $project->title_en) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Title (ID) *</label>
            <input name="title_id" value="{{ old('title_id', $project->title_id) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Category</label>
            <select name="project_category_id" class="w-full border border-[#C5C5BC] px-3 py-2">
                @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected(old('project_category_id', $project->project_category_id) == $cat->id)>{{ $cat->name_en }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Status</label>
            <select name="status" class="w-full border border-[#C5C5BC] px-3 py-2">
                @foreach(['completed', 'in_development', 'maintenance'] as $st)
                <option value="{{ $st }}" @selected(old('status', $project->status ?? 'completed') === $st)>{{ $st }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div>
        <label class="block text-xs uppercase mb-1">Short Description (EN) *</label>
        <textarea name="short_description_en" rows="2" required class="w-full border border-[#C5C5BC] px-3 py-2">{{ old('short_description_en', $project->short_description_en) }}</textarea>
    </div>
    <div>
        <label class="block text-xs uppercase mb-1">Short Description (ID) *</label>
        <textarea name="short_description_id" rows="2" required class="w-full border border-[#C5C5BC] px-3 py-2">{{ old('short_description_id', $project->short_description_id) }}</textarea>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase mb-1">Technology Stack</label>
            <input name="technology_stack" value="{{ old('technology_stack', $project->technology_stack) }}" class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Display Order</label>
            <input name="display_order" type="number" value="{{ old('display_order', $project->display_order ?? 0) }}" class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
    </div>

    <div class="flex gap-6">
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))> Featured
        </label>
        <label class="inline-flex items-center gap-2 text-sm">
            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $project->exists ? $project->is_published : true))> Published
        </label>
    </div>

    <button type="submit" class="bg-[#CC4C2B] text-white px-6 py-2.5 text-xs uppercase tracking-wider font-semibold cursor-pointer">Save Project</button>
</form>
@endsection
