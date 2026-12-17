{{--
    Wide trip row (tours, safaris and paid internships pages): photo collage on one side, details on the other.
    $flip puts the photo on the right; $inset adds a round second photo; $frame / $insetFrame place the photos as set in the admin (App\Cms\Media::style); the button opens the trip enquiry pop-up,
    or the page at $href when one is given.
--}}
@props(['title', 'text', 'location' => '', 'image', 'frame' => '', 'alt', 'inset' => null, 'insetAlt' => '', 'insetFrame' => '', 'kind' => '', 'interest' => '', 'href' => null, 'button' => null, 'flip' => false])
<article {{ $attributes->merge(['class' => 'package-row grid md:grid-cols-2 gap-10 lg:gap-16 items-center']) }}>
    <div @class(['spotlight-collage', 'is-mirrored md:order-2' => $flip])>
        <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $alt }}" {{ \App\Cms\WebPhoto::attributes($image) }}{{ $frame }}>
        @if ($inset)
            <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $insetAlt }}" {{ \App\Cms\WebPhoto::attributes($inset, 'small') }}{{ $insetFrame }}>
        @endif
    </div>
    <div @class(['package-text', 'md:order-1' => $flip])>
        @if (filled($location))
            <p class="package-location">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                {{ $location }}
            </p>
        @endif
        <h3 class="display mb-3 text-ink font-heading heading-size-[1.5rem] md:heading-size-[1.75rem]">{{ $title }}</h3>
        <p class="body-copy mb-7 text-body max-w-md">{{ $text }}</p>
        @if ($href)
            <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ $href }}">{{ $button }}<span class="sr-only">: {{ $title }}</span></a>
        @else
            <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="{{ $kind }}" data-destination="{{ $title }}" data-interest="{{ $interest }}" href="{{ route('contact') }}">{{ $button ?? $site->section('labels')['trip_row'] }}</a>
        @endif
    </div>
</article>
