@php
    $tours = [
        ['Zanzibar', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water, white sand and palms', 'Beaches, coastal scenery and local culture.'],
        ['Uganda Holidays', 'kampala-city-skyline-at-sunset.jpg', 'Kampala city skyline at sunset', 'Local leisure, sightseeing and scenic getaways.'],
        ['Dubai', 'dubai-skyline-illuminated-at-night.jpg', 'Dubai skyline illuminated at night', 'City sights, shopping and leisure.'],
        ['Maldives', 'overwater-bungalows-above-clear-blue-water-in-the-.jpg', 'Overwater bungalows above clear blue water in the Maldives', 'An island escape tailored to your trip.'],
    ];

    $safaris = [
        ['Murchison Falls National Park', 'murchison-falls-cascading-through-a-green-landscap.jpg', 'Murchison Falls cascading through a green landscape in Uganda', 'River landscapes, wildlife and game drives.'],
        ['Queen Elizabeth National Park', 'lioness-resting-on-a-tree-branch-in-western-uganda.jpg', 'Lioness resting on a tree branch in western Uganda', 'Savannah wildlife and memorable landscapes.'],
        ['Bwindi Impenetrable National Park', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in the lush forests of western Uganda', 'Forest scenery and gorilla trekking, subject to permits.'],
        ['Pian Upe Wildlife Reserve', 'antelopes-in-dry-grasslands.jpg', 'Antelopes grazing in open dry grasslands', 'Open landscapes and wildlife in northeastern Uganda.'],
    ];
@endphp
<section id="featured-tours" class="section-pad bg-white">
    <div class="wrap">
        <x-section-heading eyebrow="See more of the world" title="Featured Tour Packages" intro="A few favourite destinations. Ask about a tailored journey anywhere in the world." :link="route('tours')" link-label="View all tour packages" />
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($tours as [$name, $image, $alt, $text])
                <x-highlight-card :image="$image" :alt="$alt" :title="$name" :text="$text">
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="trip" data-kind="Tour package" data-destination="{{ $name }}" data-interest="Tour Packages" href="{{ route('contact') }}">Enquire Now</a>
                </x-highlight-card>
            @endforeach
        </div>
    </div>
</section>

<section id="featured-safaris" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading eyebrow="Into the wild" title="Featured Safaris" intro="Wildlife journeys through parks, reserves and forests in Uganda and beyond." :link="route('safaris')" link-label="View all safaris" />
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($safaris as [$name, $image, $alt, $text])
                <x-highlight-card :image="$image" :alt="$alt" :title="$name" :text="$text">
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="trip" data-kind="Wildlife safari" data-destination="{{ $name }}" data-interest="Safaris" href="{{ route('contact') }}">Enquire Now</a>
                </x-highlight-card>
            @endforeach
        </div>
    </div>
</section>
