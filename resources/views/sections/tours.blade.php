@php
    $holidays = [
        ['Zanzibar', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water, white sand and palms', 'Beaches, coastal scenery and local culture, shaped around your preferred dates.'],
        ['Uganda Holidays', 'Uganda-Equator-1.jpg', 'The Uganda Equator monument ring marking the line between north and south', 'Local leisure, sightseeing and scenic getaways across Uganda.'],
        ['Dubai', 'dubai-skyline-illuminated-at-night.jpg', 'Dubai skyline illuminated at night', 'City sights, shopping and leisure with an itinerary tailored to you.'],
        ['Maldives', 'overwater-bungalows-above-clear-blue-water-in-the-.jpg', 'Overwater bungalows above clear blue water in the Maldives', 'An island escape suited to your dates and accommodation preferences.'],
        ['Seychelles', 'seychelles-beach-with-granite-rocks-and-turquoise-.jpg', 'Seychelles beach with granite rocks and turquoise sea', 'Discover island landscapes and request a trip designed around your plans.'],
        ['Thailand', 'thailand.jpg', 'Wooden longtail boat on a white-sand beach below limestone cliffs in Thailand', 'Ask about a journey combining the places and experiences you prefer.'],
        ['Egypt', 'visitors-near-the-pyramids-of-giza-in-egypt.jpg', 'Visitors near the Pyramids of Giza in Egypt', 'Explore historic sights through a proposal matched to your travel dates.'],
        ['Mauritius', 'mauritius-beach-with-palms-and-clear-ocean.jpg', 'Mauritius beach with palms and clear ocean', 'Plan an island getaway based on your group and preferred accommodation.'],
        ['Georgia', 'historic-architecture-and-hillside-views-in-tbilis.jpg', 'Historic architecture and hillside views in Tbilisi, Georgia', 'Discover a destination with a journey planned around your interests.'],
    ];

    $cultural = [
        ['Namugongo Martyrs Shrine', 'Kampala, Uganda', 'uganda-martyrs-basilica-namugongo.jpg', 'The Basilica of the Uganda Martyrs at Namugongo', 'Pilgrimages and Ugandan heritage sightseeing.', 'Enquire About Namugongo'],
        ['Mecca and Medina', 'Saudi Arabia', 'kaaba-surrounded-by-pilgrims-in-mecca.jpg', 'The Grand Mosque and clock tower in Mecca', 'Ask about Hajj and Umrah arrangements.', 'Enquire About Pilgrimages'],
        ['Jerusalem and Bethlehem', 'The Holy Land', 'dome-of-the-rock-in-jerusalem.jpg', 'The Dome of the Rock above the Old City of Jerusalem', 'Enquire about Holy Land visits.', 'Enquire About Holy Land Tours'],
    ];
@endphp
<section id="packages" class="section-pad">
    <div class="wrap">
        <div id="holidays" class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">See more of the world</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Holiday Packages</h2>
            <p class="body-copy text-[1.0625rem]">These destinations are examples, not a complete list. Select a destination and your travel dates to enquire about availability and pricing, or ask about a tailored journey anywhere in the world. Costs depend on your dates, number of travellers and requested itinerary.</p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($holidays as [$name, $image, $alt, $text])
                <x-destination-card :name="$name" :text="$text" :image="$image" :alt="$alt" kind="Tour package" interest="Tour Packages" />
            @endforeach
        </div>

        {{-- Closing prompt for destinations not listed: bright gradient banner with a compass tile and a faint globe --}}
        <div class="explore-banner mt-10">
            <svg class="explore-banner-globe" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.6" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/><path d="M4.5 6.5h15"/><path d="M4.5 17.5h15"/></svg>
            <div class="explore-banner-body">
                <span class="explore-banner-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/></svg>
                </span>
                <div>
                    <p class="explore-banner-eyebrow">Don’t see your destination?</p>
                    <h3 class="display mb-2 text-white font-heading font-semibold text-[1.5rem] md:text-[1.875rem] leading-[1.2]">More places to explore</h3>
                    <p class="max-w-xl leading-[1.6] text-[#e6f4f6] text-[1.0625rem]">These are just examples. Tell us any country or city you have in mind and we will plan the journey around you.</p>
                </div>
            </div>
            <a class="btn enquiry-link explore-banner-btn shrink-0 bg-gold leading-[normal] text-ink font-bold text-[1rem]" data-enquiry="trip" data-kind="Tour package" data-interest="Tour Packages" href="{{ route('contact') }}">
                Enquire About a Holiday
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
    </div>
</section>

<section id="cultural" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-6">
            <p class="eyebrow mb-3">Faith and heritage</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Cultural, Historical and Sightseeing Experiences</h2>
        </div>

        @foreach ($cultural as [$name, $location, $image, $alt, $text, $button])
            <x-package-row
                :number="str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)"
                :title="$name" :text="$text" :location="$location"
                :image="$image" :alt="$alt"
                kind="Tour package" interest="Tour Packages" :button="$button"
                :flip="$loop->even" />
        @endforeach

        @include('sections.trip-pricing', ['kind' => 'Tour package'])
    </div>
</section>
