{{-- Dark destination card (tours and safaris pages): photo, large gold name, short description and an enquiry button --}}
@props(['name', 'text', 'image', 'alt', 'kind', 'interest', 'subtitle' => null, 'button' => null, 'frame' => ''])
<article {{ $attributes->merge(['class' => 'destination-card']) }}>
    <div class="destination-card-media">
        <img class="destination-card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset($image) }}"{{ $frame }}>
    </div>
    <div class="destination-card-body">
        <h3 class="destination-card-name">{{ $name }}</h3>
        @if ($subtitle)
            <p class="destination-card-subtitle">{{ $subtitle }}</p>
        @endif
        <p class="destination-card-text">{{ $text }}</p>
        <a class="destination-card-link enquiry-link" data-enquiry="trip" data-kind="{{ $kind }}" data-destination="{{ $name }}" data-interest="{{ $interest }}" href="{{ route('contact') }}">
            {{ $button ?? 'Enquire About '.$name }}
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    </div>
</article>
