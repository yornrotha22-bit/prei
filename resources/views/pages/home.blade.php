@extends('layouts.public')

@php
    $monthNames = __('site.months');

    $categoryIcons = [
        'mountain' => 'm3 19 7-13 3.2 6 2-3.4L21 19H3Z',
        'tree' => 'm12 3 7 7h-4l4 5h-5l3 6H7l3-6H5l4-5H5l7-7Z',
        'waterfall' => 'M9 3v7.5a3 3 0 0 1-6 0V3m3 0v18m9-18v18m0-18c3 2.2 4 5 4 8h-4',
        'waves' => 'M3 15c2.2 0 2.2-2 4.5-2s2.3 2 4.5 2 2.2-2 4.5-2 2.3 2 4.5 2M3 19c2.2 0 2.2-2 4.5-2s2.3 2 4.5 2 2.2-2 4.5-2 2.3 2 4.5 2M12 3a5 5 0 0 0-5 5',
        'landmark' => 'M4 20h16M6 20V9h12v11M4 9l8-6 8 6M9 13h.01M15 13h.01M10 20v-4h4v4',
    ];

    $heroImage = $banner?->image ? app(\App\Support\CloudinaryImageStorage::class)->url($banner->image) : null;
@endphp

@section('title', \App\Models\Setting::localized('seo_default_title', __('site.hero.title')))

@section('content')
    <section class="hero" aria-labelledby="hero-title">
        @if ($heroImage)
            <img class="hero-image" src="{{ $heroImage }}" alt="{{ $banner?->headline ?: __('site.hero.image_alt') }}" fetchpriority="high">
        @else
            <div class="hero-image" style="background:linear-gradient(160deg,#12362b 0%,#1f4d3a 55%,#3d6b52 100%)" role="presentation"></div>
        @endif
        @if ($banner?->video_url)
            <video class="hero-image" src="{{ $banner->video_url }}" autoplay muted loop playsinline aria-hidden="true"></video>
        @endif
        <div class="container hero-inner">
            <span class="eyebrow">{{ __('site.hero.eyebrow') }}</span>
            <h1 id="hero-title">{{ $banner?->headline ?: __('site.hero.title') }}</h1>
            <p>{{ $banner?->subtitle ?: __('site.hero.subtitle') }}</p>
            <div class="hero-actions">
                <a class="button" href="{{ $banner?->cta_url ?: '#destinations' }}">{{ $banner?->cta_label ?: __('site.hero.cta') }} <span aria-hidden="true">↗</span></a>
                <a class="button button-outline" href="{{ route('pages.show', 'about') }}">{{ __('site.hero.cta_outline') }}</a>
            </div>
            <form class="search-panel" action="{{ route('home') }}#destinations" method="get" role="search">
                <input type="hidden" name="lang" value="{{ app()->getLocale() }}">
                <div class="search-control">
                    <label for="destination-category">{{ __('site.hero.search_destination') }}</label>
                    <select id="destination-category" name="category">
                        <option value="">{{ __('site.hero.all_categories') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <span class="search-divider" aria-hidden="true"></span>
                <div class="search-control">
                    <label for="destination-search">{{ __('site.hero.search_keyword') }}</label>
                    <input id="destination-search" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('site.hero.search_placeholder') }}">
                </div>
                <button class="search-button" type="submit" aria-label="{{ __('site.hero.search_action') }}">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8" stroke="currentColor" stroke-width="1.8"/><path d="m16 16 4.3 4.3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                </button>
            </form>
            <div class="hero-note">{{ __('site.hero.note') }}</div>
        </div>
    </section>

    <section class="section" id="experiences">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow" style="color:var(--stone)">{{ __('site.experiences.eyebrow') }}</span><h2>{{ __('site.experiences.title') }}</h2><p>{{ __('site.experiences.description') }}</p></div>
                <a class="text-link" href="{{ route('destinations.index') }}">{{ __('site.experiences.link') }} <span aria-hidden="true">→</span></a>
            </div>
            <div class="category-grid">
                @forelse ($categories as $category)
                    <a class="category-card" href="{{ route('destinations.index', ['category' => $category->slug]) }}">
                        <span class="category-icon">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="{{ $categoryIcons[$category->icon] ?? $categoryIcons['mountain'] }}" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>
                            <strong>{{ $category->name }}</strong>
                            <small>{{ __('site.destinations.count', ['count' => $category->destinations_count]) }}</small>
                        </span>
                    </a>
                @empty
                    <p>{{ __('site.destinations.empty_categories') }}</p>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section destination-section" id="destinations">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow" style="color:var(--stone)">{{ __('site.destinations.eyebrow') }}</span><h2>{{ __('site.destinations.title') }}</h2><p>{{ __('site.destinations.description') }}</p></div>
                <a class="text-link" href="{{ route('destinations.index') }}">{{ __('site.destinations.link') }} <span aria-hidden="true">→</span></a>
            </div>
            <div class="destination-grid">
                @forelse ($destinations as $destination)
                    <x-destination-card :destination="$destination" />
                @empty
                    <div class="empty-state">{{ __('site.destinations.empty') }}</div>
                @endforelse
            </div>
        </div>
    </section>

    <section class="section story-section" id="about">
        <div class="container story-grid">
            <div class="story-photo">
                <img src="https://images.unsplash.com/photo-1516026672322-bc52d61a55d5?auto=format&fit=crop&w=1200&q=85" alt="{{ __('site.about.photo_alt') }}" loading="lazy">
                <div class="photo-caption"><strong>{{ __('site.about.caption_title') }}</strong>{{ __('site.about.caption') }}</div>
            </div>
            <div class="story-copy">
                <span class="eyebrow" style="color:var(--stone)">{{ __('site.about.eyebrow') }}</span>
                <h2>{{ __('site.about.title') }}</h2>
                <p>{{ __('site.about.body') }}</p>
                <ul class="story-points">
                    <li><span class="check">✓</span>{{ __('site.about.point_1') }}</li>
                    <li><span class="check">✓</span>{{ __('site.about.point_2') }}</li>
                    <li><span class="check">✓</span>{{ __('site.about.point_3') }}</li>
                </ul>
                <a class="button" href="{{ route('pages.show', 'conservation-rules') }}">{{ __('site.about.cta') }} <span>↗</span></a>
            </div>
        </div>
    </section>

    <section class="section season-section">
        <div class="container">
            <div class="section-heading">
                <div><span class="eyebrow" style="color:#e7c96f">{{ __('site.season.eyebrow') }}</span><h2>{{ __('site.season.title') }}</h2><p>{{ __('site.season.description') }}</p></div>
            </div>
            <div class="season-strip" aria-label="{{ __('site.season.title') }}">
                @foreach ($monthNames as $number => $month)
                    @php($isBest = $bestMonths->contains((int) $number))
                    <div class="season-month {{ $isBest ? 'best' : '' }}"><b>{{ $month }}</b>{{ $isBest ? __('site.season.best') : __('site.season.check') }}</div>
                @endforeach
            </div>
            <p class="season-note">{{ __('site.season.note') }}</p>
        </div>
    </section>
@endsection
