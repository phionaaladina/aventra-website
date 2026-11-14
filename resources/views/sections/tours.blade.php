@php
    $tours = [
        ['Zanzibar', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water, white sand and palms', 'Explore beaches, coastal scenery and a trip shaped around your preferred dates.'],
        ['Dubai', 'dubai-skyline-illuminated-at-night.jpg', 'Dubai skyline illuminated at night', 'Plan a city escape with an itinerary tailored to your travel preferences.'],
        ['Maldives', 'overwater-bungalows-above-clear-blue-water-in-the-.jpg', 'Overwater bungalows above clear blue water in the Maldives', 'Enquire about an island holiday suited to your dates and accommodation preferences.'],
        ['Seychelles', 'seychelles-beach-with-granite-rocks-and-turquoise-.jpg', 'Seychelles beach with granite rocks and turquoise sea', 'Discover island landscapes and request a trip designed around your plans.'],
        ['Thailand', 'golden-temple-in-bangkok-thailand.jpg', 'Golden temple in Bangkok, Thailand', 'Ask about a journey combining the places and experiences you prefer.'],
        ['Egypt', 'visitors-near-the-pyramids-of-giza-in-egypt.jpg', 'Visitors near the Pyramids of Giza in Egypt', 'Explore historic sights through a proposal matched to your travel dates.'],
        ['Mauritius', 'mauritius-beach-with-palms-and-clear-ocean.jpg', 'Mauritius beach with palms and clear ocean', 'Plan an island getaway based on your group and preferred accommodation.'],
        ['Georgia', 'historic-architecture-and-hillside-views-in-tbilis.jpg', 'Historic architecture and hillside views in Tbilisi, Georgia', 'Discover a destination with a journey planned around your interests.'],
    ];
@endphp
<section id="packages" class="section-pad bg-mist">
    <div class="wrap">
        <h2 class="display mb-4 leading-[normal] text-black font-heading font-semibold text-[1.75rem]">Tour Packages</h2>
        <p class="body-copy max-w-3xl mb-10 leading-[normal] text-muted font-normal text-[1.0625rem]">Our tour packages are available for different destinations and travel preferences. Select your preferred destination and travel dates to enquire about availability and pricing. Package costs and arrangements depend on your chosen dates, number of travellers and requested itinerary. Contact us to check availability and receive a quotation tailored to your trip.</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($tours as [$name, $image, $alt, $text])
                <article class="card flex flex-col">
                    <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="display mb-2 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">{{ $name }}</h3>
                        <p class="body-copy mb-3 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">{{ $text }}</p>
                        <p class="mb-4 leading-[normal] text-teal font-normal text-[1rem]">Request a Quote</p>
                        <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="Tour package" data-destination="{{ $name }}" data-interest="Tour Packages" href="{{ route('contact') }}">Check Availability &amp; Get a Quote</a>
                    </div>
                </article>
            @endforeach
        </div>

        @include('sections.trip-pricing', ['kind' => 'Tour package'])
    </div>
</section>
