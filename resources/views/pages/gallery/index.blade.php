@extends('layouts.public')

@section('title', __('site.gallery_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.gallery_page.title')"
        :subtitle="__('site.gallery_page.subtitle')"
        :eyebrow="__('site.nav_extra.gallery')"
        :breadcrumbs="[__('site.gallery_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            @if ($images->isEmpty())
                <div class="empty-state">{{ __('site.gallery_page.empty') }}</div>
            @else
                <div class="gallery-grid">
                    @foreach ($images as $image)
                        <figure>
                            <a href="{{ app(\App\Support\CloudinaryImageStorage::class)->url($image->image_path) }}" target="_blank" rel="noopener">
                                <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($image->image_path) }}" alt="{{ $image->alt_text ?: $image->title }}" loading="lazy">
                            </a>
                            @if ($image->title)
                                <figcaption>{{ $image->title }}</figcaption>
                            @endif
                        </figure>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection
