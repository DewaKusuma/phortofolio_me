<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resume;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ResumeController extends Controller
{
    public function index(): View
    {
        $resumes = Resume::latest('uploaded_at')->get();

        return view('admin.resumes.index', compact('resumes'));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:5120'],
        ]);

        $file = $request->file('file');
        $path = $file->store('resumes', 'public');

        if ($request->boolean('is_published')) {
            Resume::query()->update(['is_published' => false]);
        }

        Resume::create([
            'title' => $request->string('title'),
            'file_path' => $path,
            'original_filename' => $file->getClientOriginalName(),
            'file_size' => $file->getSize(),
            'is_published' => $request->boolean('is_published'),
            'uploaded_at' => now(),
        ]);

        return back()->with('success', 'Resume uploaded.');
    }

    public function destroy(Resume $resume): RedirectResponse
    {
        if (Storage::disk('public')->exists($resume->file_path)) {
            Storage::disk('public')->delete($resume->file_path);
        }

        $resume->delete();

        return back()->with('success', 'Resume deleted.');
    }
}
