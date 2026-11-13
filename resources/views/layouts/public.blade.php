<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
@php
    $siteName = \App\Models\Setting::localized('site_name', 'ព្រៃ · ធម្មជាតិ និងបេតិកភណ្ឌ');
    $siteDescription = \App\Models\Setting::localized('seo_default_description', 'ស្វែងរកទេសភាពភ្នំ ព្រៃឈើ ទឹកជ្រោះ និងបេតិកភណ្ឌនៅតំបន់ព្រៃ ប្រទេសកម្ពុជា។');
    $contactEmail = \App\Models\Setting::get('contact_email');
    $contactPhone = \App\Models\Setting::get('contact_phone');
    $contactAddress = \App\Models\Setting::localized('contact_address', 'ប្រទេសកម្ពុជា');
    $socialLinks = collect([
        'Facebook' => \App\Models\Setting::get('social_facebook'),
        'Telegram' => \App\Models\Setting::get('contact_telegram'),
        'YouTube' => \App\Models\Setting::get('social_youtube'),
        'Instagram' => \App\Models\Setting::get('social_instagram'),
        'TikTok' => \App\Models\Setting::get('social_tiktok'),
        'WhatsApp' => \App\Models\Setting::get('contact_whatsapp'),
    ])->filter();

    $socialHref = function (string $label, string $value): string {
        return match ($label) {
            'Telegram' => str_starts_with($value, 'http') ? $value : 'https://t.me/'.ltrim($value, '@'),
            'WhatsApp' => 'https://wa.me/'.preg_replace('/\D+/', '', $value),
            default => $value,
        };
    };
    $logo = \App\Models\Setting::get('logo');
    $favicon = \App\Models\Setting::get('favicon');
    $ogImage = trim((string) $__env->yieldContent('og_image'));
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#12302a">
    <meta name="description" content="@yield('description', $siteDescription)">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    @if ($favicon)
        <link rel="icon" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($favicon) }}">
    @endif
    <meta property="og:title" content="@yield('title', $siteName)">
    <meta property="og:description" content="@yield('description', $siteDescription)">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    @if ($ogImage !== '')
        <meta property="og:image" content="{{ $ogImage }}">
    @endif
    <title>@yield('title', $siteName)</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Battambang:wght@400;700&family=Inter:wght@400;500;600;700&family=Kantumruy+Pro:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <div x-data="{ scrolled: window.scrollY > 24, menuOpen: false }" x-init="window.addEventListener('scroll', () => scrolled = window.scrollY > 24)" @keydown.escape.window="menuOpen = false">
        <header class="site-header" :class="{ 'is-solid': scrolled }">
            <div class="container nav-row">
                <a class="brand" href="{{ route('home') }}" aria-label="{{ __('site.home_label') }}">
                    @if ($logo)
                        <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($logo) }}" alt="{{ $siteName }}" style="height:38px;width:auto;border-radius:8px">
                    @else
                        <span class="brand-mark" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 19.5 10.1 6l3.2 6.1 2-3.3L21 19.5H3Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/><path d="m8.2 19.5 3.9-7.4 3.9 7.4M12 3.8v3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </span>
                    @endif
                    <span>{{ $siteName }}</span>
                </a>

                <nav class="nav-links" aria-label="{{ __('site.nav.destinations') }}">
                    <a href="{{ route('destinations.index') }}">{{ __('site.nav.destinations') }}</a>
                    <a href="{{ route('pages.show', 'about') }}">{{ __('site.nav.about') }}</a>
                    <a href="{{ route('experiences.index') }}">{{ __('site.nav.experiences') }}</a>
                    <a href="{{ route('pages.show', 'travel-info') }}">{{ __('site.nav.travel') }}</a>
                </nav>

                <div class="nav-actions">
                    <div class="language-switch desktop-language" aria-label="{{ __('site.language.label') }}">
                        <a href="{{ route('home', ['lang' => 'km']) }}" @class(['active' => app()->getLocale() === 'km']) lang="km" @if (app()->getLocale() === 'km') aria-current="page" @endif>{{ __('site.language.km') }}</a>
                        <a href="{{ route('home', ['lang' => 'en']) }}" @class(['active' => app()->getLocale() === 'en']) lang="en" @if (app()->getLocale() === 'en') aria-current="page" @endif>{{ __('site.language.en') }}</a>
                    </div>
                    <a class="nav-cta" href="{{ route('destinations.index') }}">{{ __('site.cta_explore') }} <span aria-hidden="true">↗</span></a>
                    <button class="menu-toggle" type="button" @click="menuOpen = true" aria-label="{{ __('site.menu.open') }}" aria-controls="mobile-menu" :aria-expanded="menuOpen.toString()">
                        <svg width="21" height="21" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                    </button>
                </div>
            </div>
        </header>

        <div id="mobile-menu" class="mobile-drawer" x-cloak x-show="menuOpen" x-transition.opacity role="dialog" aria-modal="true" aria-label="{{ __('site.menu.label') }}">
            <div class="drawer-top">
                <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌁</span><span>{{ $siteName }}</span></a>
                <button class="drawer-close" type="button" @click="menuOpen = false" aria-label="{{ __('site.menu.close') }}">×</button>
            </div>
            <a href="{{ route('destinations.index') }}" @click="menuOpen = false">{{ __('site.nav.destinations') }}</a>
            <a href="{{ route('pages.show', 'about') }}" @click="menuOpen = false">{{ __('site.nav.about') }}</a>
            <a href="{{ route('experiences.index') }}" @click="menuOpen = false">{{ __('site.nav.experiences') }}</a>
            <a href="{{ route('itineraries.index') }}" @click="menuOpen = false">{{ __('site.nav_extra.itineraries') }}</a>
            <a href="{{ route('posts.index') }}" @click="menuOpen = false">{{ __('site.nav_extra.posts') }}</a>
            <a href="{{ route('events.index') }}" @click="menuOpen = false">{{ __('site.nav_extra.events') }}</a>
            <a href="{{ route('gallery.index') }}" @click="menuOpen = false">{{ __('site.nav_extra.gallery') }}</a>
            <a href="{{ route('faqs.index') }}" @click="menuOpen = false">{{ __('site.nav_extra.faqs') }}</a>
            <a href="{{ route('contact.show') }}" @click="menuOpen = false">{{ __('site.nav_extra.contact') }}</a>
            <div class="language-switch" aria-label="{{ __('site.language.label') }}"><a href="{{ route('home', ['lang' => 'km']) }}" @class(['active' => app()->getLocale() === 'km']) lang="km">{{ __('site.language.km') }}</a><a href="{{ route('home', ['lang' => 'en']) }}" @class(['active' => app()->getLocale() === 'en']) lang="en">{{ __('site.language.en') }}</a></div>
            <a class="button" href="{{ route('destinations.index') }}" @click="menuOpen = false">{{ __('site.cta_explore') }} <span>↗</span></a>
        </div>

        <main>@yield('content')</main>

        <footer class="footer" id="travel">
            <div class="container">
                <div class="footer-grid">
                    <div>
                        <a class="brand" href="{{ route('home') }}"><span class="brand-mark" aria-hidden="true">⌁</span><span>{{ $siteName }}</span></a>
                        <p class="footer-intro">{{ __('site.footer.intro') }}</p>
                    </div>
                    <div><h3>{{ __('site.footer.explore') }}</h3><nav class="footer-links"><a href="{{ route('destinations.index') }}">{{ __('site.nav.destinations') }}</a><a href="{{ route('experiences.index') }}">{{ __('site.nav.experiences') }}</a><a href="{{ route('itineraries.index') }}">{{ __('site.nav_extra.itineraries') }}</a><a href="{{ route('posts.index') }}">{{ __('site.nav_extra.posts') }}</a><a href="{{ route('gallery.index') }}">{{ __('site.nav_extra.gallery') }}</a></nav></div>
                    <div><h3>{{ __('site.footer.plan') }}</h3><nav class="footer-links"><a href="{{ route('events.index') }}">{{ __('site.nav_extra.events') }}</a><a href="{{ route('faqs.index') }}">{{ __('site.nav_extra.faqs') }}</a><a href="{{ route('pages.show', 'travel-info') }}">{{ __('site.footer.travel_info') }}</a><a href="{{ route('pages.show', 'conservation-rules') }}">{{ __('site.footer.conservation') }}</a></nav></div>
                    <div>
                        <h3>{{ __('site.footer.contact') }}</h3>
                        <div class="footer-links">
                            @if ($contactAddress)
                                <span>{{ $contactAddress }}</span>
                            @endif
                            @if ($contactPhone)
                                <a href="tel:{{ preg_replace('/\s+/', '', $contactPhone) }}">{{ $contactPhone }}</a>
                            @endif
                            @if ($contactEmail)
                                <a href="mailto:{{ $contactEmail }}">{{ $contactEmail }}</a>
                            @endif
                            <a href="{{ route('contact.show') }}">{{ __('site.nav_extra.contact') }}</a>
                            @if ($socialLinks->isNotEmpty())
                                <span>
                                    @foreach ($socialLinks as $label => $url)
                                        <a href="{{ $socialHref($label, (string) $url) }}" rel="noopener" target="_blank">{{ $label }}</a>@if (! $loop->last) · @endif
                                    @endforeach
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="footer-bottom"><span>© {{ date('Y') }} {{ $siteName }}</span><span>{{ __('site.footer.responsible') }}</span></div>
            </div>
        </footer>
    </div>
</body>
</html>
