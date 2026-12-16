@extends('layouts.admin')

@section('title', 'Profile & Hero')

@section('content')
<h1 class="font-display text-3xl font-semibold mb-8">Profile & Hero Section</h1>

<form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-8 bg-white border border-[#C5C5BC] p-6">
    @csrf
    @method('PUT')

    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase mb-1">Full Name</label>
            <input name="full_name" value="{{ old('full_name', $profile->full_name) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Display Name</label>
            <input name="display_name" value="{{ old('display_name', $profile->display_name) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Title (EN)</label>
            <input name="title_en" value="{{ old('title_en', $profile->title_en) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Title (ID)</label>
            <input name="title_id" value="{{ old('title_id', $profile->title_id) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
    </div>

    <div class="border-t border-[#C5C5BC] pt-6 grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs uppercase mb-1">Hero First Line</label>
            <input name="first_line" value="{{ old('first_line', $hero->first_line) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Hero Second Line</label>
            <input name="second_line" value="{{ old('second_line', $hero->second_line) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Hero Statement (EN)</label>
            <input name="statement_en" value="{{ old('statement_en', $hero->statement_en) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">Hero Statement (ID)</label>
            <input name="statement_id" value="{{ old('statement_id', $hero->statement_id) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">CTA Label (EN)</label>
            <input name="cta_label_en" value="{{ old('cta_label_en', $hero->cta_label_en) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
        <div>
            <label class="block text-xs uppercase mb-1">CTA Label (ID)</label>
            <input name="cta_label_id" value="{{ old('cta_label_id', $hero->cta_label_id) }}" required class="w-full border border-[#C5C5BC] px-3 py-2">
        </div>
    </div>

    <button type="submit" class="bg-[#CC4C2B] text-white px-6 py-2.5 text-xs uppercase tracking-wider font-semibold cursor-pointer">
        Save Changes
    </button>
</form>
@endsection
