@extends('layouts.public')

@php
    $cover = $post->cover_image ? app(\App\Support\CloudinaryImageStorage::class)->url($post->cover_image) : null;
@endphp

@section('title', $post->meta_title ?: $post->title)
@section('description', $post->meta_description ?: $post->excerpt)

@section('content')
    <x-page-hero
        :title="$post->title"
        :subtitle="$post->excerpt"
        :eyebrow="$post->published_at?->translatedFormat('d M Y')"
        :image="$cover"
        :breadcrumbs="[__('site.posts_page.title') => route('posts.index'), $post->title => null]"
    />

    <section class="section-tight">
        <div class="container detail-grid">
            <article class="prose">
                {!! $post->body !!}
            </article>

            <aside>
                @if ($post->tags)
                    <div class="sidebar-card">
                        <h3>{{ __('site.nav_extra.posts') }}</h3>
                        <div class="chip-row">
                            @foreach ((array) $post->tags as $tag)
                                @if (filled($tag))
                                    <span class="chip">{{ $tag }}</span>
                                @endif
                            @endforeach
                        </div>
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
                    <div><h2>{{ __('site.posts_page.related') }}</h2></div>
                    <a class="text-link" href="{{ route('posts.index') }}">{{ __('site.common.all') }} <span aria-hidden="true">→</span></a>
                </div>
                <div class="post-list">
                    @foreach ($related as $item)
                        <article class="post-card">
                            <div>
                                <time>{{ $item->published_at?->translatedFormat('d M Y') }}</time>
                                <h3><a href="{{ route('posts.show', $item) }}">{{ $item->title }}</a></h3>
                                <p>{{ $item->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $item->body), 140) }}</p>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
