@extends('layouts.public')

@php
    $cover = $itinerary->image ? app(\App\Support\CloudinaryImageStorage::class)->url($itinerary->image) : null;
@endphp

@section('title', $itinerary->title)

@section('content')
    <x-page-hero
        :title="$itinerary->title"
        :subtitle="$itinerary->summary"
        :eyebrow="__('site.itineraries_page.days', ['count' => $itinerary->duration_days])"
        :image="$cover"
        :breadcrumbs="[__('site.itineraries_page.title') => route('itineraries.index'), $itinerary->title => null]"
    />

    <section class="section-tight">
        <div class="container">
            @if ($itinerary->days->isEmpty())
                <div class="empty-state">{{ __('site.itineraries_page.empty') }}</div>
            @else
                <ul class="timeline">
                    @foreach ($itinerary->days as $day)
                        <li>
                            <time>{{ __('site.itineraries_page.day', ['number' => $day->day_number]) }}@if ($day->time) · {{ $day->time }}@endif</time>
                            <h4>{{ $day->title }}</h4>
                            @if ($day->description)
                                <p>{{ $day->description }}</p>
                            @endif
                            <div class="chip-row" style="margin-top:10px">
                                @if ($day->destination)
                                    <a class="chip" href="{{ route('destinations.show', $day->destination) }}">📍 {{ $day->destination->name }}</a>
                                @endif
                                @foreach ((array) ($day->activities ?? []) as $activity)
                                    @if (filled($activity))
                                        <span class="chip">{{ $activity }}</span>
                                    @endif
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </section>

    <section class="cta-band">
        <div class="container">
            <h2>{{ __('site.contact.title') }}</h2>
            <p>{{ __('site.contact.subtitle') }}</p>
            <a class="btn btn-gold" href="{{ route('contact.show') }}">{{ __('site.contact.send') }} ↗</a>
        </div>
    </section>
@endsection
