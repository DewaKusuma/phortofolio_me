<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dewa Kusuma — IT Professional, Web Developer & Software QA')</title>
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

            <span class="meta-label" style="display: none;">I Dewa Gede Kusuma Jaya Dinata</span>

            <div class="header-controls">
                <a href="{{ route('locale.switch', app()->getLocale() === 'en' ? 'id' : 'en') }}"
                   class="btn-editorial"
                   aria-label="Switch language">
                    {{ app()->getLocale() === 'en' ? 'ID' : 'EN' }}
                </a>

                <button type="button" id="theme-toggle" class="btn-editorial" aria-pressed="false" aria-label="Toggle color theme">
                    Theme
                </button>

                <button type="button" id="menu-toggle" class="btn-editorial btn-accent" aria-controls="menu-overlay" aria-expanded="false">
                    {{ __('portfolio.nav.menu') }}
                </button>
            </div>
        </div>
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

                <div style="display: flex; flex-wrap: wrap; gap: 20px;">
                    <a href="{{ route('home') }}" class="link-underline">{{ __('portfolio.nav.home') }}</a>
                    <a href="{{ route('about') }}" class="link-underline">{{ __('portfolio.nav.about') }}</a>
                    <a href="{{ route('experience') }}" class="link-underline">{{ __('portfolio.nav.experience') }}</a>
                    <a href="{{ route('projects.index') }}" class="link-underline">{{ __('portfolio.nav.projects') }}</a>
                    <a href="{{ route('qa.index') }}" class="link-underline">{{ __('portfolio.nav.qa') }}</a>
                    <a href="{{ route('contact.index') }}" class="link-underline">{{ __('portfolio.nav.contact') }}</a>
                </div>

                <div>
                    <a href="#main-content" class="link-underline">{{ __('portfolio.cta.back_to_top') }} ↑</a>
                </div>
            </div>
        </div>
    </footer>
</body>
</html>
