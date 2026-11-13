@extends('layouts.public')

@section('title', __('site.contact.title'))

@section('content')
    <x-page-hero
        :title="__('site.contact.title')"
        :subtitle="__('site.contact.subtitle')"
        :eyebrow="__('site.nav_extra.contact')"
        :breadcrumbs="[__('site.contact.title') => null]"
    />

    <section class="section-tight">
        <div class="container contact-grid">
            <div class="sidebar-card">
                @if (session('contact_success'))
                    <div class="alert alert-success">{{ session('contact_success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-error">
                        <ul style="margin:0;padding-left:1.2em">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{ route('contact.store', ['lang' => app()->getLocale()]) }}">
                    @csrf

                    <div class="form-grid">
                        <div class="field">
                            <label for="contact-name">{{ __('site.contact.name') }} *</label>
                            <input class="input" id="contact-name" name="name" type="text" value="{{ old('name') }}" required maxlength="120">
                        </div>

                        <div class="field">
                            <label for="contact-email">{{ __('site.contact.email') }} *</label>
                            <input class="input" id="contact-email" name="email" type="email" value="{{ old('email') }}" required maxlength="180">
                        </div>

                        <div class="field">
                            <label for="contact-phone">{{ __('site.contact.phone') }}</label>
                            <input class="input" id="contact-phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="40">
                        </div>

                        <div class="field">
                            <label for="contact-subject">{{ __('site.contact.subject') }}</label>
                            <input class="input" id="contact-subject" name="subject" type="text" value="{{ old('subject') }}" maxlength="160">
                        </div>

                        <div class="field field-full">
                            <label for="contact-message">{{ __('site.contact.message') }} *</label>
                            <textarea class="textarea" id="contact-message" name="message" required maxlength="5000">{{ old('message') }}</textarea>
                        </div>
                    </div>

                    <p class="form-note">{{ __('site.contact.required_hint') }}</p>

                    <button class="btn btn-gold" type="submit">{{ __('site.contact.send') }} ↗</button>
                </form>
            </div>

            <aside>
                <div class="sidebar-card">
                    <h3>{{ __('site.contact.aside_title') }}</h3>
                    <ul class="fact-list">
                        @if ($address = \App\Models\Setting::localized('contact_address'))
                            <li><span>📍</span><strong>{{ $address }}</strong></li>
                        @endif
                        @if ($phone = \App\Models\Setting::get('contact_phone'))
                            <li><span>☎</span><strong><a href="tel:{{ preg_replace('/\s+/', '', $phone) }}">{{ $phone }}</a></strong></li>
                        @endif
                        @if ($email = \App\Models\Setting::get('contact_email'))
                            <li><span>✉</span><strong><a href="mailto:{{ $email }}">{{ $email }}</a></strong></li>
                        @endif
                        @if ($telegram = \App\Models\Setting::get('contact_telegram'))
                            <li><span>Telegram</span><strong>{{ $telegram }}</strong></li>
                        @endif
                        @if ($whatsapp = \App\Models\Setting::get('contact_whatsapp'))
                            <li><span>WhatsApp</span><strong>{{ $whatsapp }}</strong></li>
                        @endif
                    </ul>
                </div>

                <div class="sidebar-card">
                    <h3>{{ __('site.faqs_page.title') }}</h3>
                    <p class="muted" style="margin-top:0">{{ __('site.faqs_page.subtitle') }}</p>
                    <a class="card-link" href="{{ route('faqs.index') }}">{{ __('site.common.read_more') }} ↗</a>
                </div>
            </aside>
        </div>
    </section>
@endsection
