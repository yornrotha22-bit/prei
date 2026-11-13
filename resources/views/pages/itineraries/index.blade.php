@extends('layouts.public')

@section('title', __('site.itineraries_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.itineraries_page.title')"
        :subtitle="__('site.itineraries_page.subtitle')"
        :eyebrow="__('site.nav_extra.itineraries')"
        :breadcrumbs="[__('site.itineraries_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            <div class="destination-grid">
                @forelse ($itineraries as $itinerary)
                    <article class="destination-card">
                        <a class="destination-photo" href="{{ route('itineraries.show', $itinerary) }}"
                           @unless ($itinerary->image) style="background:linear-gradient(150deg,#e2ece5 0%,#c6dccd 60%,#a9c8b6 100%)" @endunless>
                            @if ($itinerary->image)
                                <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($itinerary->image) }}" alt="{{ $itinerary->title }}" loading="lazy">
                            @endif
                            <span class="destination-tag">{{ __('site.itineraries_page.days', ['count' => $itinerary->duration_days]) }}</span>
                        </a>
                        <div class="destination-body">
                            <h3><a href="{{ route('itineraries.show', $itinerary) }}">{{ $itinerary->title }}</a></h3>
                            <p>{{ $itinerary->summary }}</p>
                            <a class="card-link" href="{{ route('itineraries.show', $itinerary) }}">{{ __('site.common.view_details') }}&nbsp; ↗</a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">{{ __('site.itineraries_page.empty') }}</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
