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
                <p class="mb-4" style="color: var(--color-text-secondary);">{{ $exp->localized('summary') }}</p>

                @if($exp->responsibilities->isNotEmpty())
                <ul class="list-disc pl-5 space-y-2 mb-4" style="color: var(--color-text-secondary);">
                    @foreach($exp->responsibilities as $resp)
                    <li>{{ $resp->localized('description') }}</li>
                    @endforeach
                </ul>
                @endif

                @if($exp->technologies)
                <p class="meta-label mt-4">Stack / Tools: {{ $exp->technologies }}</p>
                @endif
            </div>
        </article>
        @endforeach
    </div>
</section>
@endsection
