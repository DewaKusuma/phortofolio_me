@extends('layouts.frontend')

@section('title', $qaCase->localized('title') . ' — Quality Assurance')

@section('content')
<article class="editorial-section">
    <div class="container max-w-3xl">
        <div class="mb-8">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('qa.index') }}" class="link-underline">← {{ __('portfolio.nav.qa') }}</a>
        </div>

        <span class="meta-label">{{ $qaCase->is_example ? __('portfolio.status.illustrative') : __('portfolio.status.verified') }}</span>
        <h1 class="section-heading mt-3 mb-8">{{ $qaCase->localized('title') }}</h1>

        <div class="space-y-6">
            <div>
                <h2 class="meta-label mb-1">Feature Under Test</h2>
                <p class="font-display text-xl">{{ $qaCase->localized('feature_under_test') }}</p>
            </div>
            <div>
                <h2 class="meta-label mb-1">Objective</h2>
                <p style="color: var(--color-text-secondary);">{{ $qaCase->localized('objective') }}</p>
            </div>
            <div>
                <h2 class="meta-label mb-1">Test Scenario</h2>
                <pre class="whitespace-pre-wrap font-sans" style="color: var(--color-text-secondary);">{{ $qaCase->localized('test_scenario') }}</pre>
            </div>
            <div class="grid md:grid-cols-2 gap-6 border-t pt-6" style="border-color: var(--color-border);">
                <div>
                    <h2 class="meta-label mb-1">Expected Result</h2>
                    <p style="color: var(--color-text-secondary);">{{ $qaCase->localized('expected_result') }}</p>
                </div>
                <div>
                    <h2 class="meta-label mb-1">Actual Result</h2>
                    <p style="color: var(--color-text-secondary);">{{ $qaCase->localized('actual_result') }}</p>
                </div>
            </div>
        </div>
    </div>
</article>
@endsection
