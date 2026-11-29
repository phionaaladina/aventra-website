{{--
    Wide trip row (tours and safaris pages): photo collage on one side, numbered details on the other.
    $flip puts the photo on the right; $inset adds a round second photo; $position is the photo's focus point (CSS object-position); the button opens the trip enquiry pop-up.
--}}
@props(['number', 'title', 'text', 'location', 'image', 'position' => null, 'alt', 'inset' => null, 'insetAlt' => '', 'kind', 'interest', 'button' => 'Enquire About This Trip', 'flip' => false])
<article {{ $attributes->merge(['class' => 'package-row grid md:grid-cols-2 gap-10 lg:gap-16 items-center']) }}>
    <div @class(['spotlight-collage', 'is-mirrored md:order-2' => $flip])>
        <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $alt }}" src="{{ asset($image) }}" @if (filled($position)) style="object-position: {{ $position }}" @endif>
        @if ($inset)
            <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $insetAlt }}" src="{{ asset($inset) }}">
        @endif
    </div>
    <div @class(['package-text', 'md:order-1' => $flip])>
        <span class="package-number" aria-hidden="true">{{ $number }}</span>
        <p class="package-location">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
            {{ $location }}
        </p>
        <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.5rem] md:text-[1.75rem]">{{ $title }}</h3>
        <p class="body-copy mb-7 text-[1.0625rem] max-w-md">{{ $text }}</p>
        <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="{{ $kind }}" data-destination="{{ $title }}" data-interest="{{ $interest }}" href="{{ route('contact') }}">{{ $button }}</a>
    </div>
</article>
