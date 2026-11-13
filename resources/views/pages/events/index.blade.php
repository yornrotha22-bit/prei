@extends('layouts.public')

@section('title', __('site.events_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.events_page.title')"
        :subtitle="__('site.events_page.subtitle')"
        :eyebrow="__('site.nav_extra.events')"
        :breadcrumbs="[__('site.events_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            <div class="section-heading">
                <div><h2>{{ __('site.events_page.upcoming') }}</h2></div>
            </div>

            <div class="event-list">
                @forelse ($upcoming as $event)
                    <article class="event-item">
                        <div class="event-date">
                            <b>{{ $event->starts_at?->format('d') }}</b>
                            <span>{{ $event->starts_at?->translatedFormat('M Y') }}</span>
                        </div>
                        <div>
                            <h3>{{ $event->title }}</h3>
                            <p class="muted" style="margin:0 0 8px">
                                @if ($event->venue)
                                    📍 {{ $event->venue }}
                                @endif
                                @if ($event->starts_at)
                                    · 🕒 {{ $event->starts_at->translatedFormat('d M Y H:i') }}
                                @endif
                                @if ($event->ends_at)
                                    – {{ $event->ends_at->translatedFormat('H:i') }}
                                @endif
                            </p>
                            <div class="prose">{!! $event->description !!}</div>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">{{ __('site.events_page.empty') }}</div>
                @endforelse
            </div>
        </div>
    </section>

    @if ($past->isNotEmpty())
        <section class="section-tight surface">
            <div class="container">
                <div class="section-heading">
                    <div><h2>{{ __('site.events_page.past') }}</h2></div>
                </div>

                <div class="event-list">
                    @foreach ($past as $event)
                        <article class="event-item">
                            <div class="event-date">
                                <b>{{ $event->starts_at?->format('d') }}</b>
                                <span>{{ $event->starts_at?->translatedFormat('M Y') }}</span>
                            </div>
                            <div>
                                <h3>{{ $event->title }}</h3>
                                @if ($event->venue)
                                    <p class="muted" style="margin:0">📍 {{ $event->venue }}</p>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
