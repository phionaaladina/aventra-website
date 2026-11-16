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

        <div class="card mt-8 flex flex-col md:flex-row md:items-center justify-between gap-5 p-6 md:p-8">
            <div>
                <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.25rem]">More places to explore</h3>
                <p class="body-copy text-[1rem]">Explore these examples or request a journey to another country or city.</p>
            </div>
            <a class="btn enquiry-link shrink-0 bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="Tour package" data-interest="Tour Packages" href="{{ route('contact') }}">Enquire About a Holiday</a>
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
