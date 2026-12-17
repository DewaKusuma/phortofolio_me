@extends('layouts.frontend')

@section('title', __('portfolio.nav.resume') . ' — ' . ($profile?->display_name ?? 'Dewa Kusuma'))

@section('content')
<section class="editorial-section">
    <div class="container">
        <div class="mb-8">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="link-underline">← {{ __('portfolio.nav.home') }}</a>
        </div>
        <div class="flex flex-wrap justify-between items-end gap-4 mb-12">
            <div>
                <span class="meta-label">CURRICULUM VITAE</span>
                <h1 class="section-heading mt-3">{{ __('portfolio.nav.resume') }}</h1>
            </div>
            @if($resume)
            <a href="{{ route('resume.download') }}" class="btn-editorial btn-accent">{{ __('portfolio.cta.download_cv') }} (PDF) ↓</a>
            @endif
        </div>

        <div class="max-w-3xl space-y-10">
            <div>
                <h2 class="font-display text-2xl font-semibold">{{ $profile?->full_name }}</h2>
                <p class="meta-label mt-1">{{ $profile?->localized('title') }} — {{ $profile?->location }}</p>
                <p class="mt-4" style="color: var(--color-text-secondary);">{{ $profile?->localized('summary') }}</p>
            </div>

            <div class="border-t pt-6" style="border-color: var(--color-border);">
                <h2 class="meta-label mb-4">{{ __('portfolio.nav.experience') }}</h2>
                @foreach($experiences as $exp)
                <div class="mb-6">
                    <h3 class="font-display text-xl font-semibold">{{ $exp->company }} — {{ $exp->localized('position') }}</h3>
                    <p class="meta-label">{{ $exp->end_date }}</p>
                    <p class="mt-2" style="color: var(--color-text-secondary);">{{ $exp->localized('summary') }}</p>
                </div>
                @endforeach
            </div>

            <div class="border-t pt-6" style="border-color: var(--color-border);">
                <h2 class="meta-label mb-4">Education</h2>
                @foreach($educations as $edu)
                <p class="font-display text-lg font-semibold">{{ $edu->institution }}</p>
                <p style="color: var(--color-text-secondary);">{{ $edu->localized('degree') }}</p>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endsection
