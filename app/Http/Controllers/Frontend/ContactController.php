<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Profile;
use App\Models\Resume;
use App\Models\SocialLink;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        $profile = Profile::first();
        $resume = Resume::published()->first();
        $socialLinks = SocialLink::published()->get();

        return view('frontend.contact.index', compact('profile', 'resume', 'socialLinks'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ]);

        ContactMessage::create([
            'name' => strip_tags($validated['name']),
            'email' => $validated['email'],
            'subject' => strip_tags($validated['subject']),
            'message' => strip_tags($validated['message']),
            'status' => 'unread',
            'ip_address' => $request->ip(),
        ]);

        return back()->with('contact_success', __('portfolio.contact.success'));
    }
}
