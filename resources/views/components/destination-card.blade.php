{{-- Destination photo tile (tours and safaris pages), in the same style as the home Travel Services tiles: the photo fills
     the tile with the name, description and an enquiry button over a white fade at the bottom --}}
@props(['name', 'text', 'image', 'alt', 'kind', 'interest', 'subtitle' => null, 'button' => null, 'frame' => ''])
{{-- With a place (subtitle) the heading reads on one line as "place, country", e.g. "Masai Mara, Kenya"; a place that already names the country is used as it is --}}
@php($heading = blank($subtitle) ? $name : (str_contains($subtitle, $name) ? rtrim(trim($subtitle), '.') : rtrim(trim($subtitle), '.').', '.$name))
<a {{ $attributes->merge(['class' => 'trip-tile is-destination enquiry-link']) }} data-enquiry="trip" data-kind="{{ $kind }}" data-destination="{{ $heading }}" data-interest="{{ $interest }}" href="{{ route('contact') }}">
    <img class="trip-tile-img" loading="lazy" alt="{{ $alt }}" {{ \App\Cms\WebPhoto::attributes($image) }}{{ $frame }}>
    <span class="trip-tile-body">
        <span class="trip-tile-title">{{ $heading }}</span>
        @if (filled($text))
            <span class="trip-tile-text">{{ $text }}</span>
        @endif
        <span class="trip-tile-cta">
            {{ $button ?? 'Enquire About '.$name }}
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </span>
    </span>
</a>
