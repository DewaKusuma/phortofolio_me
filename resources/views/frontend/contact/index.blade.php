@extends('layouts.frontend')

@section('title', __('portfolio.nav.contact') . ' — Dewa Kusuma')

@section('content')
<section class="contact-band">
    <div class="container editorial-grid items-start">
        <div class="col-span-4 lg:col-span-5">
            <span class="meta-label">{{ __('portfolio.sections.contact_index') }}</span>
            <h1 class="section-heading mt-3 mb-6" style="color: #EEEDE7;">
                {{ __('portfolio.contact.headline_line1') }}<br>
                <span style="color: #F07855;">{{ __('portfolio.contact.headline_line2') }}</span>
            </h1>

            @if($profile?->email)
            <p class="meta-label mt-8">Email</p>
            <a href="mailto:{{ $profile->email }}" class="link-underline text-lg normal-case">{{ $profile->email }}</a>
            @endif

            <div class="flex flex-wrap gap-4 mt-6">
                @foreach($socialLinks as $social)
                <a href="{{ $social->url }}" target="_blank" rel="noopener noreferrer" class="link-underline">{{ $social->label }} ↗</a>
                @endforeach
                @if($resume)
                <a href="{{ route('resume.download') }}" class="link-underline">{{ __('portfolio.cta.download_cv') }} ↓</a>
                @endif
            </div>
        </div>

        <div class="col-span-4 lg:col-span-6 lg:col-start-7">
            @if(session('contact_success'))
            <div class="border p-4 mb-6" style="border-color: #F07855; color: #EEEDE7;">
                {{ session('contact_success') }}
            </div>
            @endif

            <form id="contact-form" method="POST" action="{{ route('contact.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="meta-label block mb-2">{{ __('portfolio.contact.name') }} *</label>
                    <input id="name" name="name" type="text" required value="{{ old('name') }}" class="contact-input">
                    @error('name') <p class="text-sm mt-1" style="color: #F07855;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="meta-label block mb-2">{{ __('portfolio.contact.email') }} *</label>
                    <input id="email" name="email" type="email" required value="{{ old('email') }}" class="contact-input">
                    @error('email') <p class="text-sm mt-1" style="color: #F07855;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="subject" class="meta-label block mb-2">{{ __('portfolio.contact.subject') }} *</label>
                    <input id="subject" name="subject" type="text" required value="{{ old('subject') }}" class="contact-input">
                    @error('subject') <p class="text-sm mt-1" style="color: #F07855;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="message" class="meta-label block mb-2">{{ __('portfolio.contact.message') }} *</label>
                    <textarea id="message" name="message" rows="5" required class="contact-input">{{ old('message') }}</textarea>
                    @error('message') <p class="text-sm mt-1" style="color: #F07855;">{{ $message }}</p> @enderror
                </div>

                <button id="contact-submit-btn" type="submit" class="btn-editorial btn-accent px-6 py-3">
                    {{ __('portfolio.cta.send_message') }} →
                </button>
            </form>

            <script>
                document.getElementById('contact-form')?.addEventListener('submit', function (e) {
                    const form = this;
                    if (form.dataset.forwarded === '1') return;
                    e.preventDefault();

                    const btn = document.getElementById('contact-submit-btn');
                    if (btn) {
                        btn.disabled = true;
                        btn.textContent = 'Sending...';
                    }

                    const data = new FormData(form);
                    data.delete('_token');
                    data.append('_subject', document.getElementById('subject')?.value || 'Portfolio Contact');
                    data.append('_captcha', 'false');

                    const controller = new AbortController();
                    const timer = setTimeout(() => controller.abort(), 4000);

                    fetch('https://formsubmit.co/ajax/{{ $profile?->email ?? 'dewanataaa121@gmail.com' }}', {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: data,
                        signal: controller.signal
                    }).catch(() => {}).finally(() => {
                        clearTimeout(timer);
                        form.dataset.forwarded = '1';
                        form.submit();
                    });
                });
            </script>
        </div>
    </div>
</section>
@endsection
