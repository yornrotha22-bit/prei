@extends('layouts.public')

@section('title', __('site.faqs_page.title'))

@section('content')
    <x-page-hero
        :title="__('site.faqs_page.title')"
        :subtitle="__('site.faqs_page.subtitle')"
        :eyebrow="__('site.nav_extra.faqs')"
        :breadcrumbs="[__('site.faqs_page.title') => null]"
    />

    <section class="section-tight">
        <div class="container">
            <div class="faq-list">
                @forelse ($faqs as $faq)
                    <details class="faq-item">
                        <summary>{{ $faq->question }}</summary>
                        <div class="prose">{!! $faq->answer !!}</div>
                    </details>
                @empty
                    <div class="empty-state">{{ __('site.faqs_page.empty') }}</div>
                @endforelse
            </div>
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
