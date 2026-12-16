@extends('layouts.admin')

@section('title', 'Projects')

@section('content')
<div class="flex flex-wrap justify-between items-center gap-4 mb-6">
    <h1 class="font-display text-3xl font-semibold">Projects</h1>
    <a href="{{ route('admin.projects.create') }}" class="bg-[#CC4C2B] text-white px-4 py-2 text-xs uppercase tracking-wider">+ New Project</a>
</div>

<form method="GET" class="mb-6 flex gap-2">
    <input name="q" value="{{ $search }}" placeholder="Search projects..." class="border border-[#C5C5BC] bg-white px-3 py-2 w-64">
    <button type="submit" class="border border-[#C5C5BC] bg-white px-4 py-2 text-xs uppercase cursor-pointer">Search</button>
</form>

<div class="bg-white border border-[#C5C5BC] overflow-x-auto">
    <table class="w-full text-left text-sm">
        <thead class="border-b border-[#C5C5BC] text-xs uppercase text-[#62635D]">
            <tr>
                <th class="p-3">Title</th>
                <th class="p-3">Category</th>
                <th class="p-3">Status</th>
                <th class="p-3">Published</th>
                <th class="p-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#C5C5BC]">
            @foreach($projects as $project)
            <tr>
                <td class="p-3 font-medium">{{ $project->title_en }}</td>
                <td class="p-3">{{ $project->category?->name_en }}</td>
                <td class="p-3">{{ $project->status }}</td>
                <td class="p-3">{{ $project->is_published ? 'Yes' : 'Draft' }}</td>
                <td class="p-3 text-right space-x-3">
                    <a href="{{ route('admin.projects.edit', $project) }}" class="underline">Edit</a>
                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-[#CC4C2B] underline cursor-pointer">Delete</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $projects->links() }}</div>
@endsection
