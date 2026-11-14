@php
    $safaris = [
        ['Murchison Falls, Uganda', 'murchison-falls-cascading-through-a-green-landscap.jpg', 'Murchison Falls cascading through a green landscape in Uganda', 'Ask about the falls, scenic landscapes, wildlife and game-drive options.'],
        ['Queen Elizabeth National Park, Uganda', 'lioness-resting-on-a-tree-branch-in-western-uganda.jpg', 'Lioness resting on a tree branch in western Uganda', 'Enquire about savannah scenery, wildlife and possible game drives.'],
        ['Bwindi Impenetrable National Park, Uganda', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in the lush forests of western Uganda', 'Explore forest experiences and ask about relevant gorilla tour arrangements.'],
        ['Masai Mara National Reserve, Kenya', 'african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'African elephant on the grasslands of the Masai Mara, Kenya', 'Ask about wildlife, open savannah, landscapes and game-drive possibilities.'],
        ['Rwanda Wildlife Safaris', 'golden-monkey-in-a-lush-green-wildlife-habitat.jpg', 'Golden monkey in a lush green wildlife habitat', 'Enquire about the wildlife and nature experiences available for your selected trip.'],
    ];
@endphp
<section id="safaris" class="section-pad bg-mist">
    <div class="wrap">
        <h2 class="display mb-4 leading-[normal] text-ink font-heading font-semibold text-[1.75rem]">Safaris</h2>
        <p class="body-copy max-w-3xl mb-10 leading-[normal] text-muted font-normal text-[1rem]">Our safaris are available for different travel dates and arrangements. Availability and pricing may vary depending on the destination, season, number of travellers, accommodation and requested itinerary. Send us your preferred dates to check availability and receive a quotation.</p>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($safaris as [$name, $image, $alt, $text])
                <article class="card flex flex-col">
                    <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="display mb-2 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">{{ $name }}</h3>
                        <p class="body-copy mb-3 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">{{ $text }}</p>
                        <p class="mb-4 leading-[normal] text-teal font-normal text-[1rem]">Request a Quote · Check Availability</p>
                        <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="trip" data-kind="Wildlife safari" data-destination="{{ $name }}" data-interest="Safaris" href="{{ route('contact') }}">Check Availability &amp; Get a Quote</a>
                    </div>
                </article>
            @endforeach
        </div>

        @include('sections.trip-pricing', ['kind' => 'Wildlife safari'])
    </div>
</section>
