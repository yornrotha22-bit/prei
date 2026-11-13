@extends('layouts.public')
@section('title', __('site.experiences_page.title'))
@section('content')
    <x-page-hero
        :title="__('site.experiences_page.title')"
        :subtitle="__('site.experiences_page.subtitle')"
        :eyebrow="__('site.nav.experiences')"
        :breadcrumbs="[__('site.experiences_page.title') => null]"
    />
    @php
        $sections = [
            'trails' => $trails,
            'activities' => $activities,
            'accommodations' => $accommodations,
            'restaurants' => $restaurants,
        ];
    @endphp
    @foreach ($sections as $key => $items)
        <section class="section-tight {{ $loop->even ? 'surface' : '' }}" id="{{ $key }}">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <span class="eyebrow" style="color:var(--stone)">{{ __('site.nav.experiences') }}</span>
                        <h2>{{ __('site.experiences_page.'.$key) }}</h2>
                    </div>
                </div>
                @if ($items->isEmpty())
                    <div class="empty-state">{{ __('site.experiences_page.empty') }}</div>
                @else
                    <div class="post-list">
                        @foreach ($items as $item)
                            <article class="post-card" style="grid-template-columns:1fr">
                                <div>
                                    <h3>{{ $item->name }}</h3>
                                    @if ($item->destination)
                                        <p class="muted" style="margin:0 0 8px">
                                            <a href="{{ route('destinations.show', $item->destination) }}">📍 {{ $item->destination->name }}</a>
                                        </p>
                                    @endif
                                    <p>{{ \Illuminate\Support\Str::limit(strip_tags((string) $item->description), 220) }}</p>
                                    <div class="chip-row">
                                        @if ($key === 'trails')
                                            @if ($item->distance_km)
                                                <span class="chip">{{ $item->distance_km }} {{ __('site.experiences_page.km') }}</span>
                                            @endif
                                            @if ($item->duration_minutes)
                                                <span class="chip">{{ $item->duration_minutes }} {{ __('site.experiences_page.minutes') }}</span>
                                            @endif
                                            @if ($item->elevation_m)
                                                <span class="chip">{{ $item->elevation_m }} {{ __('site.experiences_page.meters') }}</span>
                                            @endif
                                            @if ($item->map_gpx)
                                                <a class="chip" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->map_gpx) }}" download>GPX</a>
                                            @endif
                                            @if ($item->map_pdf)
                                                <a class="chip" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($item->map_pdf) }}" target="_blank" rel="noopener">PDF</a>
                                            @endif
                                        @endif

                                        @if ($key === 'activities' && $item->duration)
                                            <span class="chip">{{ $item->duration }}</span>
                                        @endif

                                        @if ($key === 'restaurants' && $item->cuisine)
                                            <span class="chip">{{ __('site.experiences_page.cuisine') }}: {{ $item->cuisine }}</span>
                                        @endif

                                        @if ($key === 'accommodations' && $item->type)
                                            <span class="chip">{{ __('admin.accommodation.type_'.$item->type) }}</span>
                                        @endif

                                        @if ($item->difficulty)
                                            <span class="chip">{{ __('site.difficulty.'.$item->difficulty) }}</span>
                                        @endif

                                        @if (filled($item->price_from))
                                            <span class="chip">{{ __('site.experiences_page.from') }} ${{ number_format((float) $item->price_from, 2) }}</span>
                                        @endif

                                        @if ($item->phone)
                                            <a class="chip" href="tel:{{ preg_replace('/\s+/', '', $item->phone) }}">☎ {{ $item->phone }}</a>
                                        @endif
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                    {{ $items->links('partials.pagination') }}
                @endif
            </div>
        </section>
    @endforeach
    <section class="cta-band">
        <div class="container">
            <h2>{{ __('site.itineraries_page.title') }}</h2>
            <p>{{ __('site.itineraries_page.subtitle') }}</p>
            <a class="btn btn-gold" href="{{ route('itineraries.index') }}">{{ __('site.nav_extra.itineraries') }} ↗</a>
        </div>
    </section>
@endsection
