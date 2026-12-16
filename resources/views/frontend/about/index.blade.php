@extends('layouts.frontend')

@section('title', __('portfolio.nav.about') . ' — ' . ($profile?->display_name ?? 'Dewa Kusuma'))

@section('content')
<section class="editorial-section">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.intro_index') }}</span>
        <h1 class="section-heading mt-3 mb-8">{{ __('portfolio.nav.about') }}</h1>

        <div class="editorial-grid items-start">
            <div class="col-span-4 lg:col-span-7">
                <p class="font-display text-2xl md:text-3xl leading-snug mb-6">
                    {{ $profile?->full_name }}
                </p>
                <p class="text-lg mb-6" style="color: var(--color-text-secondary);">
                    {{ $profile?->localized('bio') }}
                </p>
                <p class="mb-6" style="color: var(--color-text-secondary);">
                    {{ $profile?->localized('summary') }}
                </p>
                @if($profile?->localized('values'))
                <div class="border-t pt-6 mt-6" style="border-color: var(--color-border);">
                    <span class="meta-label">Professional Values</span>
                    <p class="mt-2">{{ $profile->localized('values') }}</p>
                </div>
                @endif
            </div>

            <div class="col-span-4 lg:col-span-4 lg:col-start-9">
                @if($profile?->portrait_path)
                <img src="{{ asset($profile->portrait_path) }}" alt="{{ $profile->full_name }}" class="hero__portrait mb-4">
                @endif
                <p class="meta-label">{{ $profile?->location }}</p>
                <p class="meta-label mt-1">{{ $profile?->localized('title') }}</p>
            </div>
        </div>
    </div>
</section>

@if($educations->isNotEmpty())
<section class="editorial-section editorial-section--dark">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.education_index') }}</span>
        <h2 class="section-heading mt-3 mb-8">Education</h2>
        @foreach($educations as $edu)
        <div class="archive-row">
            <h3 class="font-display text-2xl font-semibold">{{ $edu->institution }}</h3>
            <p class="mt-1">{{ $edu->localized('degree') }}</p>
            @if($edu->thesis_title)
            <p class="meta-label mt-2">Thesis: {{ $edu->thesis_title }}</p>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif

@if($certifications->isNotEmpty())
<section class="editorial-section">
    <div class="container">
        <span class="meta-label">CERTIFICATIONS</span>
        <h2 class="section-heading mt-3 mb-8">Verified Credentials</h2>
        @foreach($certifications as $cert)
        <div class="archive-row flex flex-wrap justify-between gap-4">
            <div>
                <h3 class="font-display text-xl font-semibold">{{ $cert->name }}</h3>
                <p class="meta-label">{{ $cert->issuing_organization }} @if($cert->issue_date) — {{ $cert->issue_date }} @endif</p>
            </div>
            @if($cert->verification_url)
            <a href="{{ $cert->verification_url }}" target="_blank" rel="noopener noreferrer" class="link-underline">Verify ↗</a>
            @endif
        </div>
        @endforeach
    </div>
</section>
@endif
@endsection
