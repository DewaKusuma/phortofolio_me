@extends('layouts.frontend')

@section('title', $seo?->localized('meta_title') ?? 'Dewa Kusuma — IT Professional, Web Developer & Software QA')
@section('meta_description', $seo?->localized('meta_description') ?? ($profile?->localized('summary') ?? ''))

@push('head')
@if($profile)
<script type="application/ld+json">
{
    "@@context": "https://schema.org",
    "@@type": "Person",
    "name": "{{ $profile->full_name }}",
    "alternateName": "{{ $profile->display_name }}",
    "jobTitle": "{{ $profile->title_en }}",
    "address": {
        "@@type": "PostalAddress",
        "addressLocality": "Bali",
        "addressCountry": "Indonesia"
    },
    "url": "{{ url('/') }}"
}
</script>
@endif
@endpush

@section('content')
{{-- 01. SIGNATURE ASYMMETRIC HERO --}}
@if($hero)
<section class="hero" aria-label="Digital Identity">
    <div class="container editorial-grid hero__grid">
        <div class="hero__meta-left">
            <span class="meta-label">{{ $hero->meta_left ?? 'BALI, INDONESIA' }}</span>
        </div>

        <h1 class="hero__first-line">{{ $hero->first_line }}</h1>

        @if($hero->portrait_path)
        <div class="hero__portrait-wrap">
            <img
                src="{{ asset($hero->portrait_path) }}"
                alt="{{ $profile?->full_name ?? 'Dewa Kusuma' }}"
                class="hero__portrait"
                width="640"
                height="800"
                fetchpriority="high"
            >
        </div>
        @endif

        <p class="hero__second-line" aria-hidden="true">{{ $hero->second_line }}</p>

        <p class="hero__statement">{{ $hero->localized('statement') }}</p>

        <p class="hero__sub">{{ $hero->localized('sub_statement') }}</p>

        <div class="hero__actions">
            <a href="#selected-work" class="hero__explore">
                <span>{{ $hero->localized('cta_label') }}</span>
                <span class="hero__explore-circle" aria-hidden="true">↓</span>
            </a>

            @if($resume)
            <a href="{{ route('resume') }}" class="link-underline">{{ __('portfolio.hero.resume') }}</a>
            @endif
        </div>
    </div>
</section>
@endif

{{-- 02. PROFESSIONAL INTRODUCTION --}}
@if($profile)
<section class="editorial-section">
    <div class="container editorial-grid">
        <div style="grid-column: 1 / 4;">
            <span class="meta-label">{{ __('portfolio.sections.intro_index') }}</span>
        </div>

        <div style="grid-column: 1 / -1; margin-top: 16px;">
            <p class="font-display" style="font-size: clamp(1.75rem, 3.6vw, 3.25rem); line-height: 1.15; letter-spacing: -0.02em; max-width: 26ch; margin: 0;">
                {{ $profile->localized('bio') }}
            </p>
        </div>

        <div style="grid-column: 1 / -1; margin-top: 32px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 24px;">
            <p style="max-width: 52ch; color: var(--color-text-secondary); margin: 0;">
                {{ $profile->localized('summary') }}
            </p>
            <a href="{{ route('about') }}" class="link-underline">{{ __('portfolio.cta.read_more') }} →</a>
        </div>
    </div>
</section>
@endif

{{-- 03. SELECTED WORK EXHIBITION --}}
<section id="selected-work" class="editorial-section editorial-section--dark">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 48px;">
            <div>
                <span class="meta-label">{{ __('portfolio.sections.work_index') }}</span>
                <h2 class="section-heading" style="margin-top: 12px;">{{ __('portfolio.nav.projects') }}</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="link-underline">{{ __('portfolio.cta.all_projects') }} →</a>
        </div>

        @foreach($featuredProjects as $index => $project)
        <article class="project-exhibition-item editorial-grid" style="align-items: center;">
            <div style="grid-column: 1 / 3;">
                <span class="project-number">0{{ $index + 1 }}</span>
            </div>

            <div style="grid-column: 1 / -1;">
                <div class="editorial-grid" style="align-items: start;">
                    <div style="grid-column: 1 / -1; @if($index % 2 === 1) order: 2; @endif">
                        <span class="meta-label">{{ $project->category?->localized('name') }} — {{ __('portfolio.status.' . $project->status) }}</span>
                        <h3 class="font-display" style="font-size: clamp(1.5rem, 3vw, 2.5rem); margin: 8px 0 12px; letter-spacing: -0.02em;">
                            <a href="{{ route('projects.show', $project->slug) }}">{{ $project->localized('title') }}</a>
                        </h3>
                        <p style="color: var(--color-text-secondary); max-width: 56ch; margin: 0 0 16px;">
                            {{ $project->localized('short_description') }}
                        </p>
                        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 20px;">
                            @foreach($project->tech_list as $tech)
                            <span class="meta-label" style="border: 1px solid var(--color-border); padding: 4px 10px;">{{ $tech }}</span>
                            @endforeach
                        </div>
                        <a href="{{ route('projects.show', $project->slug) }}" class="link-underline">{{ __('portfolio.cta.view_case_study') }} →</a>
                    </div>
                </div>
            </div>
        </article>
        @endforeach
    </div>
</section>

{{-- 04. CAREER JOURNEY --}}
<section class="editorial-section">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 48px;">
            <div>
                <span class="meta-label">{{ __('portfolio.sections.experience_index') }}</span>
                <h2 class="section-heading" style="margin-top: 12px;">{{ __('portfolio.nav.experience') }}</h2>
            </div>
            <a href="{{ route('experience') }}" class="link-underline">{{ __('portfolio.cta.all_experience') }} →</a>
        </div>

        @foreach($experiences as $exp)
        <div class="archive-row editorial-grid">
            <div style="grid-column: 1 / 4;">
                <span class="meta-label">{{ $exp->start_date ? $exp->start_date . ' — ' : '' }}{{ $exp->end_date ?? 'Present' }}</span>
                <p class="meta-label" style="margin-top: 4px;">{{ __('portfolio.status.' . $exp->employment_status) }}</p>
            </div>
            <div style="grid-column: 1 / -1;">
                <h3 class="font-display" style="font-size: clamp(1.375rem, 2.5vw, 2rem); margin: 0 0 8px;">
                    {{ $exp->company }} — {{ $exp->localized('position') }}
                </h3>
                <p style="color: var(--color-text-secondary); max-width: 65ch; margin: 0 0 16px;">
                    {{ $exp->localized('summary') }}
                </p>
                @if($exp->responsibilities->isNotEmpty())
                <ul style="margin: 0; padding-left: 18px; color: var(--color-text-secondary); max-width: 65ch;">
                    @foreach($exp->responsibilities as $resp)
                    <li style="margin-bottom: 6px;">{{ $resp->localized('description') }}</li>
                    @endforeach
                </ul>
                @endif
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- 05. TECHNICAL CAPABILITIES --}}
<section class="editorial-section editorial-section--dark">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.skills_index') }}</span>
        <h2 class="section-heading" style="margin: 12px 0 48px;">Capabilities</h2>

        @foreach($skillCategories as $idx => $cat)
        <div class="archive-row editorial-grid" style="align-items: baseline;">
            <div style="grid-column: 1 / 5;">
                <span class="meta-label">0{{ $idx + 1 }}</span>
                <h3 class="font-display" style="font-size: 1.5rem; margin: 4px 0 0;">{{ $cat->localized('name') }}</h3>
            </div>
            <div style="grid-column: 1 / -1;">
                <p style="margin: 0 0 12px; color: var(--color-text-secondary);">{{ $cat->localized('description') }}</p>
                <div style="display: flex; flex-wrap: wrap; gap: 10px;">
                    @foreach($cat->skills as $skill)
                    <span class="meta-label" style="border: 1px solid var(--color-border); padding: 5px 12px; color: var(--color-text-primary);">{{ $skill->name }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- 06. QUALITY ASSURANCE PRACTICE --}}
<section class="editorial-section">
    <div class="container">
        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-end; gap: 16px; margin-bottom: 40px;">
            <div>
                <span class="meta-label">{{ __('portfolio.sections.qa_index') }}</span>
                <h2 class="section-heading" style="margin-top: 12px;">{{ __('portfolio.nav.qa') }}</h2>
            </div>
            <a href="{{ route('qa.index') }}" class="link-underline">{{ __('portfolio.cta.qa_practice') }} →</a>
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 12px; padding-block: 24px; border-top: 1px solid var(--color-border); border-bottom: 1px solid var(--color-border); margin-bottom: 32px;">
            @foreach(['Requirements', 'Test Planning', 'Execution', 'Bug Reporting', 'Retesting', 'Release Validation'] as $stepIdx => $step)
            <span class="font-display" style="font-size: 1.125rem; font-weight: 500;">
                {{ $step }}@if(!$loop->last) <span style="color: var(--color-accent); margin-inline: 8px;">→</span> @endif
            </span>
            @endforeach
        </div>

        <div class="editorial-grid">
            @foreach($qaCases as $qa)
            <article style="grid-column: 1 / -1; border: 1px solid var(--color-border); padding: 24px;">
                <span class="meta-label">{{ $qa->is_example ? __('portfolio.status.illustrative') : __('portfolio.status.verified') }}</span>
                <h3 class="font-display" style="font-size: 1.375rem; margin: 8px 0 12px;">
                    <a href="{{ route('qa.show', $qa->slug) }}">{{ $qa->localized('title') }}</a>
                </h3>
                <p style="color: var(--color-text-secondary); margin: 0 0 16px;">{{ $qa->localized('objective') }}</p>
                <a href="{{ route('qa.show', $qa->slug) }}" class="link-underline">{{ __('portfolio.cta.view_case_study') }} →</a>
            </article>
            @endforeach
        </div>
    </div>
</section>

{{-- 07. EDUCATION --}}
@if($educations->isNotEmpty())
<section class="editorial-section editorial-section--dark">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.education_index') }}</span>
        @foreach($educations as $edu)
        <div class="archive-row" style="border-top: 0; padding-top: 24px;">
            <h2 class="font-display" style="font-size: clamp(1.5rem, 3vw, 2.5rem); margin: 0 0 8px;">{{ $edu->institution }}</h2>
            <p style="font-size: 1.125rem; margin: 0;">{{ $edu->localized('degree') }}</p>
        </div>
        @endforeach
    </div>
</section>
@endif

{{-- 08. CONTACT BAND --}}
<section id="contact" class="contact-band">
    <div class="container editorial-grid" style="align-items: start;">
        <div style="grid-column: 1 / -1; margin-bottom: 32px;">
            <span class="meta-label">{{ __('portfolio.sections.contact_index') }}</span>
            <h2 class="section-heading" style="margin-top: 12px; color: #EEEDE7;">
                {{ __('portfolio.contact.headline_line1') }}<br>
                <span style="color: #F07855;">{{ __('portfolio.contact.headline_line2') }}</span>
            </h2>
        </div>

        <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; gap: 32px; justify-content: space-between;">
            <div>
                @if($profile?->email)
                <p class="meta-label" style="margin-bottom: 6px;">Email</p>
                <a href="mailto:{{ $profile->email }}" class="link-underline" style="font-size: 1.25rem; text-transform: none;">{{ $profile->email }}</a>
                @endif

                <div style="display: flex; gap: 16px; margin-top: 24px;">
                    @foreach($socialLinks as $social)
                    <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" class="link-underline">{{ $social->label }} ↗</a>
                    @endforeach
                </div>
            </div>

            <div style="flex: 1 1 360px; max-width: 560px;">
                <a href="{{ route('contact.index') }}" class="btn-editorial btn-accent" style="padding: 14px 24px;">
                    {{ __('portfolio.cta.send_message') }} →
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
