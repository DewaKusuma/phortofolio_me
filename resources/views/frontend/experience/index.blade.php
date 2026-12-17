@extends('layouts.frontend')

@section('title', __('portfolio.nav.experience') . ' — ' . ($profile?->display_name ?? 'Dewa Kusuma'))

@section('content')
<section class="editorial-section">
    <div class="container">
        <span class="meta-label">{{ __('portfolio.sections.experience_index') }}</span>
        <h1 class="section-heading mt-3 mb-12">{{ __('portfolio.nav.experience') }}</h1>

        @foreach($experiences as $exp)
        <article class="archive-row editorial-grid">
            <div class="col-span-4 lg:col-span-4">
                <span class="meta-label">{{ $exp->start_date ? $exp->start_date . ' — ' : '' }}{{ $exp->end_date ?? 'Present' }}</span>
                <p class="meta-label mt-1">{{ __('portfolio.status.' . $exp->employment_status) }}</p>
                @if($exp->location)
                <p class="meta-label mt-1">{{ $exp->location }}</p>
                @endif
            </div>

            <div class="col-span-4 lg:col-span-8">
                <h2 class="font-display text-2xl md:text-3xl font-semibold mb-2">
                    {{ $exp->company }} — {{ $exp->localized('position') }}
                </h2>
                <p class="mb-3 line-clamp-2" style="color: var(--color-text-secondary);">{{ $exp->localized('summary') }}</p>

                @if($exp->responsibilities->isNotEmpty() || $exp->technologies)
                <div id="exp-extra-{{ $exp->id }}" style="max-height: 0; overflow: hidden; opacity: 0; transition: max-height 0.35s ease, opacity 0.3s ease;">
                    @if($exp->responsibilities->isNotEmpty())
                    <ul class="list-disc pl-5 space-y-2 mb-4" style="color: var(--color-text-secondary);">
                        @foreach($exp->responsibilities as $resp)
                        <li>{{ $resp->localized('description') }}</li>
                        @endforeach
                    </ul>
                    @endif

                    @if($exp->technologies)
                    <p class="meta-label mb-3">Stack / Tools: {{ $exp->technologies }}</p>
                    @endif
                </div>

                <button type="button" onclick="toggleExpExtra('exp-extra-{{ $exp->id }}', this)" class="link-underline bg-transparent border-0 p-0 cursor-pointer" style="font: inherit; color: inherit;">
                    Details +
                </button>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</section>

<script>
function toggleExpExtra(id, btn) {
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
</script>
@endsection
