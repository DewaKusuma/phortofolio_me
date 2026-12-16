<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Experience;
use App\Models\Project;
use App\Models\QaPortfolio;
use App\Models\Resume;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'projects' => Project::count(),
            'published_projects' => Project::where('is_published', true)->count(),
            'experiences' => Experience::count(),
            'skills' => Skill::count(),
            'qa_cases' => QaPortfolio::count(),
            'unread_messages' => ContactMessage::where('status', 'unread')->count(),
            'resumes' => Resume::where('is_published', true)->count(),
        ];

        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard.index', compact('stats', 'recentMessages'));
    }
}
