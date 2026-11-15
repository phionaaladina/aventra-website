@php
    $ugandaSafaris = [
        ['Murchison Falls National Park', 'Northwestern Uganda', 'murchison-falls-cascading-through-a-green-landscap.jpg', 'Murchison Falls cascading through a green landscape in Uganda', 'River landscapes, wildlife and game drives.', 'girafee.jpg', 'Rothschild’s giraffes standing together in green bush'],
        ['Queen Elizabeth National Park', 'Western Uganda', 'lioness-resting-on-a-tree-branch-in-western-uganda.jpg', 'Lioness resting on a tree branch in western Uganda', 'Savannah wildlife and memorable landscapes.', 'hippo.jpg', 'Hippo walking beside its calf at the water’s edge'],
        ['Bwindi Impenetrable National Park', 'Southwestern Uganda', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in the lush forests of western Uganda', 'Forest scenery and gorilla trekking, subject to permits.', null, ''],
        ['Pian Upe Wildlife Reserve', 'Northeastern Uganda', 'antelopes-in-dry-grasslands.jpg', 'Antelopes grazing in open dry grasslands', 'Open landscapes and wildlife in northeastern Uganda.', null, ''],
    ];

    $regionalSafaris = [
        ['Kenya', 'Masai Mara', 'african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'African elephant on the grasslands of the Masai Mara, Kenya', 'Savannah, wildlife viewing and game drives.', 'Enquire About Masai Mara'],
        ['Rwanda', 'Rwanda Wildlife Safaris', 'golden-monkey-in-a-lush-green-wildlife-habitat.jpg', 'Golden monkey in a lush green wildlife habitat', 'Wildlife, forests and nature experiences.', 'Enquire About Rwanda'],
    ];
@endphp
<section id="safaris" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-6">
            <p class="eyebrow mb-3">Into the wild</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Local Safaris · Uganda</h2>
            <p class="body-copy text-[1.0625rem]">Wildlife journeys through parks, reserves and forests in Uganda and beyond. Availability and pricing vary with the destination, season, number of travellers, accommodation and requested itinerary. Send us your preferred dates to check availability and receive a quotation.</p>
        </div>

        @foreach ($ugandaSafaris as [$name, $location, $image, $alt, $text, $inset, $insetAlt])
            <x-package-row
                :number="str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)"
                :title="$name" :text="$text" :location="$location"
                :image="$image" :alt="$alt" :inset="$inset" :inset-alt="$insetAlt"
                kind="Wildlife safari" interest="Safaris" button="Enquire About This Safari"
                :flip="$loop->even" />
        @endforeach

        <div class="mt-10 lg:mt-14">
            @include('partials.animal-strip')
        </div>
    </div>
</section>

<section id="regional-safaris" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">East Africa and beyond</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Regional Safaris</h2>
        </div>
        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($regionalSafaris as [$country, $subtitle, $image, $alt, $text, $button])
                <x-destination-card :name="$country" :subtitle="$subtitle" :text="$text" :image="$image" :alt="$alt" kind="Wildlife safari" interest="Safaris" :button="$button" />
            @endforeach
        </div>

        <p class="body-copy mt-6 text-[0.95rem]">Dates, permits, accommodation and prices are confirmed for each proposal. An enquiry does not reserve a place.</p>

        @include('sections.trip-pricing', ['kind' => 'Wildlife safari'])
    </div>
</section>
