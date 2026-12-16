<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\HeroSection;
use App\Models\Profile;
use App\Models\Project;
use App\Models\QaPortfolio;
use App\Models\Resume;
use App\Models\SeoSetting;
use App\Models\SkillCategory;
use App\Models\SocialLink;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $hero = HeroSection::where('is_published', true)->first();
        $featuredProjects = Project::published()->featured()->with('category')->take(3)->get();
        $experiences = Experience::published()->with('responsibilities')->get();
        $skillCategories = SkillCategory::published()->with('skills')->get();
        $qaCases = QaPortfolio::published()->take(2)->get();
        $educations = Education::published()->get();
        $resume = Resume::published()->first();
        $socialLinks = SocialLink::published()->get();
        $seo = SeoSetting::where('page_key', 'home')->first();

        return view('frontend.home.index', compact(
            'profile',
            'hero',
            'featuredProjects',
            'experiences',
            'skillCategories',
            'qaCases',
            'educations',
            'resume',
            'socialLinks',
            'seo'
        ));
    }
}
