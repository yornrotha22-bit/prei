@props([
    'title',
    'subtitle' => null,
    'eyebrow' => null,
    'image' => null,
    'breadcrumbs' => [],
])

<section @class(['page-hero', 'has-image' => filled($image)]) @if (filled($image)) style="background-image:url('{{ $image }}')" @endif>
    <div class="container">
        @if (count($breadcrumbs))
            <ul class="breadcrumb">
                <li><a href="{{ route('home') }}">{{ __('site.home_label') }}</a></li>
                @foreach ($breadcrumbs as $label => $url)
                    <li>
                        @if ($url)
                            <a href="{{ $url }}">{{ $label }}</a>
                        @else
                            <span>{{ $label }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        @endif

        @if (filled($eyebrow))
            <span class="eyebrow">{{ $eyebrow }}</span>
        @endif

        <h1>{{ $title }}</h1>

        @if (filled($subtitle))
            <p>{{ $subtitle }}</p>
        @endif
    </div>
</section>
