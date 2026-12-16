@extends('layouts.frontend')

@section('title', __('portfolio.nav.projects') . ' — Dewa Kusuma')

@section('content')
<section class="editorial-section">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.work_index') }}</span>
        <h1 class="section-heading mt-3 mb-8">{{ __('portfolio.nav.projects') }}</h1>

        <div class="flex flex-wrap gap-3 mb-12">
            <a href="{{ route('projects.index') }}" class="btn-editorial {{ !$activeCategory ? 'btn-accent' : '' }}">All</a>
            @foreach($categories as $category)
            <a href="{{ route('projects.index', ['category' => $category->slug]) }}"
               class="btn-editorial {{ $activeCategory === $category->slug ? 'btn-accent' : '' }}">
                {{ $category->localized('name') }}
            </a>
            @endforeach
        </div>

        @foreach($projects as $index => $project)
        <article class="project-exhibition-item editorial-grid items-start">
            <div class="col-span-4 lg:col-span-2">
                <span class="project-number">{{ str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="col-span-4 lg:col-span-10">
                <span class="meta-label">{{ $project->category?->localized('name') }} — {{ __('portfolio.status.' . $project->status) }}</span>
                <h2 class="font-display text-2xl md:text-4xl font-semibold mt-2 mb-3">
                    <a href="{{ route('projects.show', $project->slug) }}">{{ $project->localized('title') }}</a>
                </h2>
                <p class="mb-4 max-w-2xl" style="color: var(--color-text-secondary);">{{ $project->localized('short_description') }}</p>
                <div class="flex flex-wrap gap-2 mb-5">
                    @foreach($project->tech_list as $tech)
                    <span class="meta-label border px-2.5 py-1" style="border-color: var(--color-border);">{{ $tech }}</span>
                    @endforeach
                </div>
                <a href="{{ route('projects.show', $project->slug) }}" class="link-underline">{{ __('portfolio.cta.view_case_study') }} →</a>
            </div>
        </article>
        @endforeach
    </div>
</section>
@endsection
