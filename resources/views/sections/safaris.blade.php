@php
    $safariGroups = [
        'Local Safaris · Uganda' => [
            ['Murchison Falls National Park', 'murchison-falls-cascading-through-a-green-landscap.jpg', 'Murchison Falls cascading through a green landscape in Uganda', 'River landscapes, wildlife and game drives.'],
            ['Queen Elizabeth National Park', 'lioness-resting-on-a-tree-branch-in-western-uganda.jpg', 'Lioness resting on a tree branch in western Uganda', 'Savannah wildlife and memorable landscapes.'],
            ['Bwindi Impenetrable National Park', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in the lush forests of western Uganda', 'Forest scenery and gorilla trekking, subject to permits.'],
            ['Pian Upe Wildlife Reserve', 'antelopes-in-dry-grasslands.jpg', 'Antelopes grazing in open dry grasslands', 'Open landscapes and wildlife in northeastern Uganda.'],
        ],
        'Regional Safaris · East Africa and beyond' => [
            ['Masai Mara, Kenya', 'african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'African elephant on the grasslands of the Masai Mara, Kenya', 'Savannah, wildlife viewing and game drives.'],
            ['Rwanda Wildlife Safaris', 'golden-monkey-in-a-lush-green-wildlife-habitat.jpg', 'Golden monkey in a lush green wildlife habitat', 'Wildlife, forests and nature experiences.'],
        ],
    ];
@endphp
<section id="safaris" class="section-pad bg-mist">
    <div class="wrap">
        <p class="eyebrow mb-3">Into the wild</p>
        <h2 class="display mb-4 leading-[normal] text-ink font-heading font-semibold text-[1.75rem]">Featured Safaris</h2>
        <p class="body-copy max-w-3xl mb-10 text-[1rem]">Wildlife journeys through parks, reserves and forests in Uganda and beyond. Availability and pricing vary with the destination, season, number of travellers, accommodation and requested itinerary. Send us your preferred dates to check availability and receive a quotation.</p>

        @foreach ($safariGroups as $group => $safaris)
            <h3 class="display mb-6 text-ink font-heading font-semibold text-[1.375rem] @unless ($loop->first) mt-14 @endunless">{{ $group }}</h3>
            <div class="grid sm:grid-cols-2 @if (count($safaris) > 2) lg:grid-cols-4 @endif gap-5">
                @foreach ($safaris as [$name, $image, $alt, $text])
                    <article class="card flex flex-col">
                        <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                        <div class="p-5 flex flex-col flex-1">
                            <h4 class="display mb-2 text-ink font-heading font-semibold text-[1.2rem]">{{ $name }}</h4>
                            <p class="body-copy mb-5 flex-1 text-[1rem]">{{ $text }}</p>
                            <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="Wildlife safari" data-destination="{{ $name }}" data-interest="Safaris" href="{{ route('contact') }}">Enquire About This Safari</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @endforeach

        <p class="body-copy mt-6 text-[0.95rem]">Dates, permits, accommodation and prices are confirmed for each proposal. An enquiry does not reserve a place.</p>

        @include('sections.trip-pricing', ['kind' => 'Wildlife safari'])
    </div>
</section>
