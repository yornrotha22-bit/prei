@extends('layouts.public')

@section('title', __('site.destinations_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.destinations_page.title')"
        :subtitle="__('site.destinations_page.subtitle')"
        :eyebrow="__('site.nav.destinations')"
        :breadcrumbs="[__('site.destinations_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            <form class="filters" method="get" action="{{ route('destinations.index') }}">
                <input type="hidden" name="lang" value="{{ app()->getLocale() }}">

                <div class="field">
                    <label for="filter-category">{{ __('site.destinations_page.filter_category') }}</label>
                    <select class="select" id="filter-category" name="category">
                        <option value="">{{ __('site.common.all') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="filter-difficulty">{{ __('site.destinations_page.filter_difficulty') }}</label>
                    <select class="select" id="filter-difficulty" name="difficulty">
                        <option value="">{{ __('site.common.all') }}</option>
                        @foreach (['easy', 'moderate', 'hard'] as $level)
                            <option value="{{ $level }}" @selected(request('difficulty') === $level)>{{ __('site.difficulty.'.$level) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="field">
                    <label for="filter-search">{{ __('site.destinations_page.filter_search') }}</label>
                    <input class="input" id="filter-search" name="q" type="search" value="{{ request('q') }}" placeholder="{{ __('site.hero.search_placeholder') }}">
                </div>

                <button class="btn" type="submit">{{ __('site.common.filter') }}</button>
                <a class="btn btn-ghost" href="{{ route('destinations.index', ['lang' => app()->getLocale()]) }}">{{ __('site.common.reset') }}</a>
            </form>

            <p class="muted">{{ __('site.destinations_page.results', ['count' => $destinations->total()]) }}</p>

            <div class="destination-grid">
                @forelse ($destinations as $destination)
                    <x-destination-card :destination="$destination" />
                @empty
                    <div class="empty-state">{{ __('site.destinations_page.empty') }}</div>
                @endforelse
            </div>

            @include('partials.pagination', ['paginator' => $destinations])
        </div>
    </section>
@endsection
