@extends('layouts.public')

@section('title', $page->meta_title ?: $page->title)
@section('description', $page->meta_description ?: \Illuminate\Support\Str::limit(strip_tags((string) $page->content), 150))

@section('content')
    <x-page-hero
        :title="$page->title"
        :eyebrow="__('site.nav.about')"
        :breadcrumbs="[$page->title => null]"
    />

    <section class="section-tight">
        <div class="container detail-grid">
            <article class="prose">
                {!! $page->content !!}
            </article>

            <aside>
                <div class="sidebar-card">
                    <h3>{{ __('site.footer.explore') }}</h3>
                    <nav class="footer-links" style="color:#4d5c53">
                        <a href="{{ route('destinations.index') }}">{{ __('site.nav.destinations') }}</a>
                        <a href="{{ route('experiences.index') }}">{{ __('site.nav.experiences') }}</a>
                        <a href="{{ route('itineraries.index') }}">{{ __('site.nav_extra.itineraries') }}</a>
                        <a href="{{ route('posts.index') }}">{{ __('site.nav_extra.posts') }}</a>
                        <a href="{{ route('events.index') }}">{{ __('site.nav_extra.events') }}</a>
                        <a href="{{ route('gallery.index') }}">{{ __('site.nav_extra.gallery') }}</a>
                        <a href="{{ route('faqs.index') }}">{{ __('site.nav_extra.faqs') }}</a>
                    </nav>
                </div>

                <div class="sidebar-card">
                    <h3>{{ __('site.contact.title') }}</h3>
                    <p class="muted" style="margin-top:0">{{ __('site.contact.subtitle') }}</p>
                    <a class="btn btn-gold" href="{{ route('contact.show') }}">{{ __('site.contact.send') }} ↗</a>
                </div>
            </aside>
        </div>
    </section>
@endsection
