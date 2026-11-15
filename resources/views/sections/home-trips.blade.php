@php
    $trips = [
        ['Zanzibar', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water, white sand and palms', 'Beaches, coastal scenery and local culture.', 'Tour package', 'Tour Packages'],
        ['Bwindi Impenetrable National Park', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in the lush forests of western Uganda', 'Forest scenery and gorilla trekking, subject to permits.', 'Wildlife safari', 'Safaris'],
        ['Dubai', 'dubai-skyline-illuminated-at-night.jpg', 'Dubai skyline illuminated at night', 'City sights, shopping and leisure.', 'Tour package', 'Tour Packages'],
        ['Murchison Falls National Park', 'murchison-falls-cascading-through-a-green-landscap.jpg', 'Murchison Falls cascading through a green landscape in Uganda', 'River landscapes, wildlife and game drives.', 'Wildlife safari', 'Safaris'],
    ];
@endphp
<section id="popular-trips" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading eyebrow="See more of the world" title="Popular Trips" intro="A few favourite holidays and safaris. Ask about a tailored journey anywhere in the world."/>
        {{-- Photo mosaic: a large feature tile, a wide tile and two small tiles; each opens the trip enquiry pop-up --}}
        <div class="trip-mosaic">
            @foreach ($trips as [$name, $image, $alt, $text, $kind, $interest])
                <a @class(['trip-tile enquiry-link', 'is-feature' => $loop->first, 'is-wide' => $loop->iteration === 2]) data-enquiry="trip" data-kind="{{ $kind }}" data-destination="{{ $name }}" data-interest="{{ $interest }}" href="{{ route('contact') }}">
                    <img class="trip-tile-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                    <span class="trip-tile-tag">{{ $kind === 'Wildlife safari' ? 'Safari' : 'Holiday' }}</span>
                    <span class="trip-tile-body">
                        <span class="trip-tile-title">{{ $name }}</span>
                        <span class="trip-tile-text">{{ $text }}</span>
                        <span class="trip-tile-cta">
                            Enquire now
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <x-view-all-link :href="route('tours')">View tour packages</x-view-all-link>
            <x-view-all-link :href="route('safaris')">View safaris</x-view-all-link>
        </div>
    </div>
</section>
