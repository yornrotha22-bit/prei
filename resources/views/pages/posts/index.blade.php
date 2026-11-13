@extends('layouts.public')

@section('title', __('site.posts_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.posts_page.title')"
        :subtitle="__('site.posts_page.subtitle')"
        :eyebrow="__('site.nav_extra.posts')"
        :breadcrumbs="[__('site.posts_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            <div class="post-list">
                @forelse ($posts as $post)
                    <article class="post-card">
                        <a href="{{ route('posts.show', $post) }}">
                            @if ($post->cover_image)
                                <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($post->cover_image) }}" alt="{{ $post->title }}" loading="lazy" style="width:100%;height:175px;object-fit:cover;border-radius:14px">
                            @else
                                <div style="height:175px;border-radius:14px;background:linear-gradient(150deg,#e2ece5,#a9c8b6)"></div>
                            @endif
                        </a>
                        <div>
                            <time datetime="{{ $post->published_at?->toAtomString() }}">
                                {{ __('site.posts_page.published_on') }} {{ $post->published_at?->translatedFormat('d M Y') }}
                            </time>
                            <h3><a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a></h3>
                            <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags((string) $post->body), 160) }}</p>
                            <a class="card-link" href="{{ route('posts.show', $post) }}">{{ __('site.common.read_more') }} ↗</a>
                        </div>
                    </article>
                @empty
                    <div class="empty-state">{{ __('site.posts_page.empty') }}</div>
                @endforelse
            </div>

            @include('partials.pagination', ['paginator' => $posts])
        </div>
    </section>
@endsection
