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
        <article class="project-exhibition-item editorial-grid items-start reveal-card">
            <div class="col-span-4 lg:col-span-2">
                <span class="project-number">{{ str_pad((string)($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
            </div>
            <div class="col-span-4 lg:col-span-6">
                <span class="meta-label">{{ $project->category?->localized('name') }} — {{ __('portfolio.status.' . $project->status) }}</span>
                <h2 class="font-display text-2xl md:text-4xl font-semibold mt-2 mb-3">
                    <a href="{{ route('projects.show', $project->slug) }}" class="hover:opacity-75 transition-opacity">{{ $project->localized('title') }}</a>
                </h2>
                <p class="mb-4 max-w-2xl line-clamp-2" style="color: var(--color-text-secondary);">{{ $project->localized('short_description') }}</p>

                <div class="project-extra" id="idx-extra-{{ $project->id }}" style="max-height: 0; overflow: hidden; opacity: 0; transition: max-height 0.35s ease, opacity 0.3s ease;">
                    <div class="flex flex-wrap gap-2 mb-5">
                        @foreach($project->tech_list as $tech)
                        <span class="meta-label border px-2.5 py-1" style="border-color: var(--color-border);">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-6">
                    <button type="button" onclick="toggleProjectExtra('idx-extra-{{ $project->id }}', this)" class="link-underline bg-transparent border-0 p-0 cursor-pointer" style="font: inherit; color: inherit;">
                        Details +
                    </button>
                    <a href="{{ route('projects.show', $project->slug) }}" class="link-underline">{{ __('portfolio.cta.view_case_study') }} →</a>
                    @if($project->live_url)
                    <a href="{{ $project->live_url }}" target="_blank" rel="noopener noreferrer" class="link-underline">Live Website ↗</a>
                    @endif
                </div>
            </div>
            <div class="col-span-4 lg:col-span-4 mt-4 lg:mt-0">
                @if($project->cover_image)
                <a href="{{ route('projects.show', $project->slug) }}" class="block overflow-hidden border group" style="border-color: var(--color-border);">
                    <img src="{{ asset($project->cover_image) }}" alt="{{ $project->localized('title') }}" class="w-full aspect-video object-cover transition-transform duration-500 group-hover:scale-105" loading="lazy">
                </a>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</section>

<style>
.reveal-card { opacity: 0; transform: translateY(18px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal-card.is-visible { opacity: 1; transform: translateY(0); }
</style>
<script>
function toggleProjectExtra(id, btn) {
    const el = document.getElementById(id);
    if (!el) return;
    const isOpen = el.style.maxHeight && el.style.maxHeight !== '0px';
    if (isOpen) {
        el.style.maxHeight = '0px';
        el.style.opacity = '0';
        btn.textContent = 'Details +';
    } else {
        el.style.maxHeight = el.scrollHeight + 'px';
        el.style.opacity = '1';
        btn.textContent = 'Details −';
    }
}
document.addEventListener('DOMContentLoaded', () => {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('is-visible');
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.12 });
    document.querySelectorAll('.reveal-card').forEach(el => observer.observe(el));
});
</script>
@endsection
