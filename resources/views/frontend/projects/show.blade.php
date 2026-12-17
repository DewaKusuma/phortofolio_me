@extends('layouts.frontend')

@section('title', ($project->seo_title ?? $project->localized('title')) . ' — Dewa Kusuma')
@section('meta_description', $project->seo_description ?? $project->localized('short_description'))

@section('content')
<article class="editorial-section">
    <div class="container">
        <div class="mb-8">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('projects.index') }}" class="link-underline">← {{ __('portfolio.cta.all_projects') }}</a>
        </div>

        <span class="meta-label">{{ $project->category?->localized('name') }} — {{ __('portfolio.status.' . $project->status) }}</span>
        <h1 class="section-heading mt-3 mb-8">{{ $project->localized('title') }}</h1>

        @if($project->cover_image)
        <div class="mb-10 overflow-hidden border" style="border-color: var(--color-border);">
            <img src="{{ asset($project->cover_image) }}" alt="{{ $project->localized('title') }}" class="w-full max-h-[520px] object-cover">
        </div>
        @endif

        <div class="editorial-grid border-t border-b py-6 mb-12" style="border-color: var(--color-border);">
            <div class="col-span-4 lg:col-span-3">
                <span class="meta-label">Role</span>
                <p class="mt-1 font-medium">{{ $project->localized('role') ?? '—' }}</p>
            </div>
            <div class="col-span-4 lg:col-span-5">
                <span class="meta-label">Technology</span>
                <p class="mt-1">{{ $project->technology_stack ?? '—' }}</p>
            </div>
            <div class="col-span-4 lg:col-span-4 flex flex-wrap gap-4 items-center">
                @if($project->live_url)
                <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="btn-editorial btn-accent">Live Website ↗</a>
                @endif
                @if($project->repository_url)
                <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="btn-editorial">Repository ↗</a>
                @endif
            </div>
        </div>

        <div class="max-w-3xl space-y-8">
            <div>
                <h2 class="font-display text-xl font-semibold mb-2">Overview</h2>
                <p style="color: var(--color-text-secondary);">{{ $project->localized('overview') ?? $project->localized('short_description') }}</p>
            </div>

            @if($project->localized('problem_statement'))
            <div>
                <h2 class="font-display text-xl font-semibold mb-2">Problem Statement</h2>
                <p style="color: var(--color-text-secondary);">{{ $project->localized('problem_statement') }}</p>
            </div>
            @endif

            @if($project->localized('technical_approach'))
            <div>
                <h2 class="font-display text-xl font-semibold mb-2">Technical Approach</h2>
                <p style="color: var(--color-text-secondary);">{{ $project->localized('technical_approach') }}</p>
            </div>
            @endif

            @if($project->localized('testing_validation'))
            <div>
                <h2 class="font-display text-xl font-semibold mb-2">Testing & Validation</h2>
                <p style="color: var(--color-text-secondary);">{{ $project->localized('testing_validation') }}</p>
            </div>
            @endif

            @if($project->localized('outcomes'))
            <div>
                <h2 class="font-display text-xl font-semibold mb-2">Verified Outcomes</h2>
                <p style="color: var(--color-text-secondary);">{{ $project->localized('outcomes') }}</p>
            </div>
            @endif
        </div>

        @if($nextProject)
        <div class="border-t mt-16 pt-8 flex justify-between items-center" style="border-color: var(--color-border);">
            <span class="meta-label">Next Project</span>
            <a href="{{ route('projects.show', $nextProject->slug) }}" class="link-underline text-lg">{{ $nextProject->localized('title') }} →</a>
        </div>
        @endif
    </div>
</article>
@endsection
