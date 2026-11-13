@extends('layouts.public')

@php
    use Illuminate\Support\Facades\Storage;

    $monthNames = __('site.months');
    $bestMonthNumbers = collect(is_array($destination->best_months) ? $destination->best_months : [])
        ->map(fn ($month) => (int) $month)
        ->all();
    $bestMonths = collect($bestMonthNumbers)
        ->sort()
        ->map(fn ($month) => $monthNames[$month] ?? null)
        ->filter()
        ->values()
        ->all();

    $cover = $destination->cover_image ? app(\App\Support\CloudinaryImageStorage::class)->url($destination->cover_image) : null;
    $coordinates = ($destination->latitude && $destination->longitude)
        ? $destination->latitude.','.$destination->longitude
        : null;
    $externalMapUrl = $destination->location_url
        ?: ($coordinates ? 'https://www.google.com/maps/search/?api=1&query='.$coordinates : null);
@endphp

@section('title', $destination->meta_title ?: $destination->name)
@section('description', $destination->meta_description ?: strip_tags((string) $destination->summary))

@section('content')
    <x-page-hero
        :title="$destination->name"
        :subtitle="$destination->summary"
        :eyebrow="$destination->category?->name"
        :image="$cover"
        :breadcrumbs="[__('site.nav.destinations') => route('destinations.index'), $destination->name => null]"
    />

    <section class="section-tight">
        <div class="container detail-grid">
            <div>
                <div class="chip-row" style="margin-bottom:22px">
                    @if ($bestMonths)
                        <span class="chip">✦ {{ implode(' · ', $bestMonths) }}</span>
                    @endif
                    @if ($destination->difficulty)
                        <span class="chip">⛰ {{ __('site.difficulty.'.$destination->difficulty) }}</span>
                    @endif
                    <span class="chip">👁 {{ number_format($destination->views) }} {{ __('site.common.views') }}</span>
                </div>

                <section class="season-block" aria-labelledby="best-months-title">
                    <h2 class="season-title" id="best-months-title">🗓 {{ __('site.destinations_page.best_months_title') }}</h2>
                    <p class="season-hint">{{ __('site.destinations_page.best_months_hint') }}</p>
                    <div class="season-strip season-strip--light">
                        @foreach ($monthNames as $number => $month)
                            <div @class(['season-month', 'best' => in_array((int) $number, $bestMonthNumbers, true)])>
                                <b>{{ $month }}</b>{{ in_array((int) $number, $bestMonthNumbers, true) ? __('site.season.best') : __('site.season.check') }}
                            </div>
                        @endforeach
                    </div>
                </section>

                @if ($destination->description)
                    <h2 class="section-subtitle">{{ __('site.destinations_page.about') }}</h2>
                    <div class="prose">{!! $destination->description !!}</div>
                @endif

                @if ($destination->history)
                    <h2 class="section-subtitle">{{ __('site.destinations_page.history') }}</h2>
                    <div class="prose">{!! $destination->history !!}</div>
                @endif

                @if ($destination->how_to_get_there)
                    <h2 class="section-subtitle">{{ __('site.destinations_page.how_to_get_there') }}</h2>
                    <div class="prose">{!! $destination->how_to_get_there !!}</div>
                @endif

                @if ($destination->rules)
                    <h2 class="section-subtitle">{{ __('site.destinations_page.rules') }}</h2>
                    <div class="prose">{!! $destination->rules !!}</div>
                @endif

                @if ($destination->images->isNotEmpty())
                    <h2 class="section-subtitle">{{ __('site.common.gallery') }}</h2>
                    <div class="media-grid">
                        @foreach ($destination->images as $image)
                            <a href="{{ app(\App\Support\CloudinaryImageStorage::class)->url($image->path) }}" target="_blank" rel="noopener">
                                <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($image->path) }}" alt="{{ $image->alt_text ?: $destination->name }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @endif

                @php
                    $nearbySections = [
                        'trails' => $destination->trails,
                        'activities' => $destination->activities,
                        'accommodations' => $destination->accommodations,
                        'restaurants' => $destination->restaurants,
                    ];
                    $hasNearby = collect($nearbySections)->contains(fn ($items) => $items->isNotEmpty());
                @endphp

                @if ($hasNearby)
                    <h2 class="section-subtitle">{{ __('site.destinations_page.nearby') }}</h2>

                    @foreach ($nearbySections as $key => $items)
                        @continue($items->isEmpty())
                        <h3 class="nearby-heading">{{ __('site.destinations_page.'.$key) }}</h3>
                        <div class="post-list">
                            @foreach ($items as $item)
                                <div class="post-card" style="grid-template-columns:1fr">
                                    <div>
                                        <h3>{{ $item->name }}</h3>
                                        <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $item->description), 160) }}</p>
                                        @if ($key === 'trails')
                                            <div class="chip-row">
                                                @if ($item->distance_km)
                                                    <span class="chip">{{ $item->distance_km }} {{ __('site.experiences_page.km') }}</span>
                                                @endif
                                                @if ($item->duration_minutes)
                                                    <span class="chip">{{ $item->duration_minutes }} {{ __('site.experiences_page.minutes') }}</span>
                                                @endif
                                                @if ($item->elevation_m)
                                                    <span class="chip">{{ $item->elevation_m }} {{ __('site.experiences_page.meters') }}</span>
                                                @endif
                                                @if ($item->difficulty)
                                                    <span class="chip">{{ __('site.difficulty.'.$item->difficulty) }}</span>
                                                @endif
                                                @if ($item->map_gpx)
                                                    <a class="chip" href="{{ Storage::disk('public')->url($item->map_gpx) }}" download>GPX</a>
                                                @endif
                                                @if ($item->map_pdf)
                                                    <a class="chip" href="{{ Storage::disk('public')->url($item->map_pdf) }}" target="_blank" rel="noopener">PDF</a>
                                                @endif
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                @endif
            </div>

            <aside>
                <div class="sidebar-card">
                    <h3>{{ __('site.destinations_page.about') }}</h3>
                    <ul class="fact-list">
                        @if ($destination->category)
                            <li><span>{{ __('site.destinations_page.filter_category') }}</span><strong>{{ $destination->category->name }}</strong></li>
                        @endif
                        @if ($bestMonths)
                            <li><span>{{ __('site.destinations.best_time') }}</span><strong>{{ implode(' · ', $bestMonths) }}</strong></li>
                        @endif
                        @if ($destination->difficulty)
                            <li><span>{{ __('site.destinations_page.filter_difficulty') }}</span><strong>{{ __('site.difficulty.'.$destination->difficulty) }}</strong></li>
                        @endif
                        @if ($destination->opening_hours)
                            <li><span>{{ __('site.destinations_page.opening_hours') }}</span><strong>{{ $destination->opening_hours }}</strong></li>
                        @endif
                        @if ((float) $destination->entrance_fee > 0)
                            <li><span>{{ __('site.destinations_page.entrance_fee') }}</span><strong>{{ number_format((float) $destination->entrance_fee, 2) }} USD</strong></li>
                        @endif
                        <li><span>{{ __('site.common.views') }}</span><strong>{{ number_format($destination->views) }}</strong></li>
                    </ul>
                </div>

                @if ($externalMapUrl)
                    <div class="sidebar-card">
                        <h3>{{ __('site.destinations_page.map') }}</h3>

                        <p style="margin:12px 0 0">
                            <a class="card-link" href="{{ $externalMapUrl }}" target="_blank" rel="noopener">
                                {{ __('site.destinations_page.open_map') }} ↗
                            </a>
                        </p>
                    </div>
                @endif

                <div class="sidebar-card">
                    <h3>{{ __('site.contact.title') }}</h3>
                    <p class="muted" style="margin-top:0">{{ __('site.contact.subtitle') }}</p>
                    <a class="btn btn-gold" href="{{ route('contact.show') }}">{{ __('site.contact.send') }} ↗</a>
                </div>
            </aside>
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="section-tight surface">
            <div class="container">
                <div class="section-heading">
                    <div><h2>{{ __('site.destinations_page.related') }}</h2></div>
                    <a class="text-link" href="{{ route('destinations.index') }}">{{ __('site.destinations.link') }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="destination-grid">
                    @foreach ($related as $item)
                        <x-destination-card :destination="$item" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
