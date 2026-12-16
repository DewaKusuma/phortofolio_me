@extends('layouts.admin')

@section('title', 'Resumes')

@section('content')
<h1 class="font-display text-3xl font-semibold mb-6">Resume / CV Management</h1>

<form method="POST" action="{{ route('admin.resumes.store') }}" enctype="multipart/form-data" class="bg-white border border-[#C5C5BC] p-6 mb-8 space-y-4">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase mb-1">Title *</label>
            <input name="title" required placeholder="CV Dewa Kusuma 2026" class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">PDF File (max 5MB) *</label>
            <input name="file" type="file" accept="application/pdf" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
    </div>
    <label class="inline-flex items-center gap-2 text-sm">
        <input type="checkbox" name="is_published" value="1" checked> Publish immediately
    </label>
    <div>
        <button type="submit" class="bg-[#CC4C2B] text-white px-5 py-2 text-xs uppercase tracking-wider cursor-pointer">Upload CV</button>
    </div>
</form>

<div class="bg-white border border-[#C5C5BC] divide-y divide-[#C5C5BC]">
    @forelse($resumes as $resume)
    <div class="p-4 flex justify-between items-center">
        <div>
            <p class="font-medium">{{ $resume->title }} @if($resume->is_published)<span class="text-xs text-[#CC4C2B]">(Published)</span>@endif</p>
            <p class="text-xs text-[#62635D]">{{ $resume->original_filename }}</p>
        </div>
        <form method="POST" action="{{ route('admin.resumes.destroy', $resume) }}" onsubmit="return confirm('Delete CV?')">
            @csrf @method('DELETE')
            <button type="submit" class="text-xs text-[#CC4C2B] underline cursor-pointer">Delete</button>
        </form>
    </div>
    @empty
    <p class="p-4 text-sm text-[#62635D]">No CV uploaded yet.</p>
    @endforelse
</div>
@endsection
