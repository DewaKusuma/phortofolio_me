<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroSection;
use App\Models\Profile;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        $profile = Profile::firstOrFail();
        $hero = HeroSection::firstOrFail();

        return view('admin.profile.edit', compact('profile', 'hero'));
    }

    public function update(Request $request): RedirectResponse
    {
        $profile = Profile::firstOrFail();
        $hero = HeroSection::firstOrFail();

        $profileData = $request->validate([
            'full_name' => ['required', 'string', 'max:150'],
            'display_name' => ['required', 'string', 'max:80'],
            'title_en' => ['required', 'string', 'max:180'],
            'title_id' => ['required', 'string', 'max:180'],
            'location' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'github_url' => ['nullable', 'url', 'max:255'],
            'summary_en' => ['nullable', 'string', 'max:2000'],
            'summary_id' => ['nullable', 'string', 'max:2000'],
            'bio_en' => ['nullable', 'string', 'max:2000'],
            'bio_id' => ['nullable', 'string', 'max:2000'],
        ]);

        $heroData = $request->validate([
            'first_line' => ['required', 'string', 'max:30'],
            'second_line' => ['required', 'string', 'max:30'],
            'statement_en' => ['required', 'string', 'max:160'],
            'statement_id' => ['required', 'string', 'max:160'],
            'sub_statement_en' => ['nullable', 'string', 'max:300'],
            'sub_statement_id' => ['nullable', 'string', 'max:300'],
            'cta_label_en' => ['required', 'string', 'max:40'],
            'cta_label_id' => ['required', 'string', 'max:40'],
        ]);

        $profile->update($profileData);
        $hero->update($heroData);

        return back()->with('success', 'Profile and Hero section updated.');
    }
}
