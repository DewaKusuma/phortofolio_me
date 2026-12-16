@extends('layouts.frontend')

@section('title', __('portfolio.nav.qa') . ' — Dewa Kusuma')

@section('content')
<section class="editorial-section">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.qa_index') }}</span>
        <h1 class="section-heading mt-3 mb-8">{{ __('portfolio.nav.qa') }}</h1>

        <div class="flex flex-wrap gap-3 py-6 border-t border-b mb-12" style="border-color: var(--color-border);">
            @foreach(['Requirements', 'Test Planning', 'Execution', 'Bug Reporting', 'Retesting', 'Release Validation'] as $step)
            <span class="font-display text-lg font-medium">
                {{ $step }}@if(!$loop->last) <span style="color: var(--color-accent);" class="mx-2">→</span> @endif
            </span>
            @endforeach
        </div>

        <div class="space-y-6">
            @foreach($qaCases as $qa)
            <article class="border p-6 md:p-8" style="border-color: var(--color-border);">
                <span class="meta-label">{{ $qa->is_example ? __('portfolio.status.illustrative') : __('portfolio.status.verified') }}</span>
                <h2 class="font-display text-2xl font-semibold mt-2 mb-3">
                    <a href="{{ route('qa.show', $qa->slug) }}">{{ $qa->localized('title') }}</a>
                </h2>
                <p class="mb-4" style="color: var(--color-text-secondary);">{{ $qa->localized('objective') }}</p>
                <a href="{{ route('qa.show', $qa->slug) }}" class="link-underline">{{ __('portfolio.cta.view_case_study') }} →</a>
            </article>
            @endforeach
        </div>
    </div>
</section>
@endsection
