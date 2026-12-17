<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dewa Kusuma — IT Professional, Web Developer & Software QA')</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" href="{{ asset('favicon.svg') }}">
    <meta name="description" content="@yield('meta_description', 'Portfolio of I Dewa Gede Kusuma Jaya Dinata (Dewa Kusuma) — Web Development, Software Quality Assurance, and IT Support based in Bali, Indonesia.')">
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:title" content="@yield('title', 'Dewa Kusuma — Portfolio')">
    <meta property="og:description" content="@yield('meta_description', 'Web Development, Software Quality Assurance, and IT Support.')">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">

    <script>
        (function () {
            var saved = localStorage.getItem('dk-theme');
            var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
            document.documentElement.setAttribute('data-theme', saved || (prefersDark ? 'dark' : 'light'));
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/frontend.css', 'resources/js/app.js'])

    @stack('head')
</head>
<body>
    <a href="#main-content" class="sr-only">Skip to main content</a>

    <header class="site-header">
        <div class="container site-header__inner">
            <a href="{{ route('home') }}" class="monogram" aria-label="Dewa Kusuma Home">dk.</a>

            <nav class="top-nav" aria-label="Main Navigation">
                <a href="{{ route('home') }}" class="link-underline {{ request()->routeIs('home') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.home') }}</a>
                <a href="{{ route('about') }}" class="link-underline {{ request()->routeIs('about') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.about') }}</a>
                <a href="{{ route('experience') }}" class="link-underline {{ request()->routeIs('experience') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.experience') }}</a>
                <a href="{{ route('projects.index') }}" class="link-underline {{ request()->routeIs('projects.*') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.projects') }}</a>
                <a href="{{ route('qa.index') }}" class="link-underline {{ request()->routeIs('qa.*') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.qa') }}</a>
                <a href="{{ route('contact.index') }}" class="link-underline {{ request()->routeIs('contact.*') ? 'font-semibold' : '' }}">{{ __('portfolio.nav.contact') }}</a>
            </nav>

            <div class="header-controls">
                <a href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
                   class="btn-editorial"
                   aria-label="Switch language">
                    {{ app()->getLocale() === 'en' ? 'ID' : 'EN' }}
                </a>

                <button type="button" id="theme-toggle" class="btn-editorial" aria-pressed="false" aria-label="Toggle color theme">
                    Theme
                </button>

                <button type="button" id="menu-toggle" class="btn-editorial btn-accent mobile-menu-btn" aria-controls="menu-overlay" aria-expanded="false">
                    {{ __('portfolio.nav.menu') }}
                </button>
            </div>
        </div>
        <style>
            .top-nav { display: flex; align-items: center; gap: 24px; }
            .mobile-menu-btn { display: none; }
            @media (max-width: 1023px) {
                .top-nav { display: none; }
                .mobile-menu-btn { display: inline-flex; }
                .site-header__inner { gap: 12px; }
                .header-controls { gap: 8px; }
                .header-controls .btn-editorial { padding: 6px 10px; font-size: 0.75rem; }
                .editorial-section { padding-block: 48px !important; }
                .project-exhibition-item { gap: 16px; }
                .hero__first-line { white-space: nowrap; font-size: clamp(1.75rem, 8.5vw, 2.5rem) !important; }
                .hero__first-line::after { content: ' KUSUMA.'; }
                .hero__second-line { display: none !important; }
            }
        </style>
    </header>

    <nav id="menu-overlay" class="menu-overlay" aria-hidden="true" aria-label="Primary Navigation">
        <div class="site-header__inner" style="border-bottom: 1px solid var(--color-border); padding-bottom: 16px;">
            <span class="monogram">dk. — {{ __('portfolio.nav.menu') }}</span>
            <button type="button" id="menu-close" class="btn-editorial">{{ __('portfolio.nav.close') }} (ESC)</button>
        </div>

        <ul class="menu-overlay__list">
            <li class="menu-overlay__item"><a href="{{ route('home') }}" class="menu-overlay__link"><span class="meta-label">01</span> {{ __('portfolio.nav.home') }}</a></li>
            <li class="menu-overlay__item"><a href="{{ route('about') }}" class="menu-overlay__link"><span class="meta-label">02</span> {{ __('portfolio.nav.about') }}</a></li>
            <li class="menu-overlay__item"><a href="{{ route('experience') }}" class="menu-overlay__link"><span class="meta-label">03</span> {{ __('portfolio.nav.experience') }}</a></li>
            <li class="menu-overlay__item"><a href="{{ route('projects.index') }}" class="menu-overlay__link"><span class="meta-label">04</span> {{ __('portfolio.nav.projects') }}</a></li>
            <li class="menu-overlay__item"><a href="{{ route('qa.index') }}" class="menu-overlay__link"><span class="meta-label">05</span> {{ __('portfolio.nav.qa') }}</a></li>
            <li class="menu-overlay__item"><a href="{{ route('contact.index') }}" class="menu-overlay__link"><span class="meta-label">06</span> {{ __('portfolio.nav.contact') }}</a></li>
        </ul>

        <div style="display: flex; flex-wrap: wrap; justify-content: space-between; gap: 16px; border-top: 1px solid var(--color-border); padding-top: 16px;">
            <a href="{{ route('resume') }}" class="link-underline">{{ __('portfolio.nav.resume') }}</a>
            <span class="meta-label">Bali, Indonesia</span>
        </div>
    </nav>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="editorial-section" style="padding-block: 48px;">
        <div class="container editorial-grid" style="align-items: start;">
            <div style="grid-column: 1 / -1; display: flex; flex-wrap: wrap; justify-content: space-between; gap: 24px;">
                <div>
                    <p class="monogram" style="margin: 0 0 8px;">dk.</p>
                    <p class="meta-label" style="margin: 0;">I Dewa Gede Kusuma Jaya Dinata — Bali, Indonesia</p>
                </div>

                <div>
                    <a href="#main-content" class="link-underline">{{ __('portfolio.cta.back_to_top') }} ↑</a>
                </div>
            </div>
        </div>
    </footer>

    <style>
        html { scroll-behavior: smooth; }
        .btn-editorial { transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.25s ease, background-color 0.25s ease; }
        .btn-editorial:hover { transform: translateY(-3px); }
        .link-underline { transition: opacity 0.25s ease, transform 0.25s ease; }
        .link-underline:hover { opacity: 0.75; }
        .float-slow { animation: floatSlow 6s ease-in-out infinite; }
        @keyframes floatSlow {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-8px); }
        }
        .editorial-section { opacity: 0; transform: translateY(24px); transition: opacity 0.7s cubic-bezier(0.22, 1, 0.36, 1), transform 0.7s cubic-bezier(0.22, 1, 0.36, 1); }
        .editorial-section.section-visible { opacity: 1; transform: translateY(0); }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const secObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('section-visible');
                        secObserver.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08 });
            document.querySelectorAll('.editorial-section').forEach(el => secObserver.observe(el));
        });
    </script>
</body>
</html>
