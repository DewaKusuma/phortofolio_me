<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Profile;
use App\Models\Resume;
use App\Models\SkillCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PageController extends Controller
{
    public function about(): View
    {
        $profile = Profile::first();
        $educations = Education::published()->get();
        $certifications = Certification::published()->get();
        $skillCategories = SkillCategory::published()->with('skills')->get();
        $resume = Resume::published()->first();

        return view('frontend.about.index', compact('profile', 'educations', 'certifications', 'skillCategories', 'resume'));
    }

    public function experience(): View
    {
        $profile = Profile::first();
        $experiences = Experience::published()->with('responsibilities')->get();

        return view('frontend.experience.index', compact('profile', 'experiences'));
    }

    public function resume(): View
    {
        $profile = Profile::first();
        $resume = Resume::published()->first();
        $experiences = Experience::published()->with('responsibilities')->get();
        $educations = Education::published()->get();
        $skillCategories = SkillCategory::published()->with('skills')->get();

        return view('frontend.resume.index', compact('profile', 'resume', 'experiences', 'educations', 'skillCategories'));
    }

    public function downloadResume(): StreamedResponse
    {
        $resume = Resume::published()->firstOrFail();

        if (! Storage::disk('public')->exists($resume->file_path)) {
            abort(404);
        }

        return Storage::disk('public')->download($resume->file_path, $resume->original_filename);
    }

    public function switchLocale(string $locale): RedirectResponse
    {
        if (in_array($locale, ['en', 'id'], true)) {
            session(['locale' => $locale]);
        }

        return back();
    }
}
