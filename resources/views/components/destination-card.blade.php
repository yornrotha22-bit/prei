@props(['destination'])

@php
    use Illuminate\Support\Facades\Storage;
    use Illuminate\Support\Str;

    $monthNames = __('site.months');
    $bestMonths = collect(is_array($destination->best_months) ? $destination->best_months : [])
        ->filter()
        ->map(fn ($month) => $monthNames[(int) $month] ?? null)
        ->filter()
        ->implode(' · ');
    $difficultyLabel = $destination->difficulty ? __('site.difficulty.'.$destination->difficulty) : null;
    $hasDifficulty = $difficultyLabel && $difficultyLabel !== 'site.difficulty.'.$destination->difficulty;
@endphp

<article class="destination-card">
    <a class="destination-photo" href="{{ route('destinations.show', $destination) }}"
       @unless ($destination->cover_image) style="background:linear-gradient(150deg,#e2ece5 0%,#c6dccd 60%,#a9c8b6 100%)" @endunless>
        @if ($destination->cover_image)
            <img src="{{ app(\App\Support\CloudinaryImageStorage::class)->url($destination->cover_image) }}" alt="{{ $destination->name }}" loading="lazy">
        @endif
        @if ($destination->category)
            <span class="destination-tag">{{ $destination->category->name }}</span>
        @endif
    </a>
    <div class="destination-body">
        <div class="destination-meta">
            @if ($bestMonths !== '')
                <span>✦ {{ __('site.destinations.best_time') }} · {{ $bestMonths }}</span>
            @endif
            @if ($hasDifficulty)
                <span>⛰ {{ __('site.destinations.difficulty') }} · {{ $difficultyLabel }}</span>
            @endif
        </div>
        <h3><a href="{{ route('destinations.show', $destination) }}">{{ $destination->name }}</a></h3>
        <p>{{ $destination->summary ?: Str::limit(strip_tags((string) $destination->description), 110) }}</p>
        <a class="card-link" href="{{ route('destinations.show', $destination) }}">{{ __('site.destinations.card_cta') }}&nbsp; ↗</a>
    </div>
</article>
