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
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach ($trips as [$name, $image, $alt, $text, $kind, $interest])
                <x-highlight-card class="enquiry-link" :image="$image" :alt="$alt" :title="$name" :text="$text" :href="route('contact')" cta="Enquire now" data-enquiry="trip" :data-kind="$kind" :data-destination="$name" :data-interest="$interest" />
            @endforeach
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <x-view-all-link :href="route('tours')">View tour packages</x-view-all-link>
            <x-view-all-link :href="route('safaris')">View safaris</x-view-all-link>
        </div>
    </div>
</section>
