@php
    /*
     * Each service row: id, title, short label, photo (+ optional round inset), text, optional note, and buttons.
     * A button with 'enquiry' opens that pop-up form; otherwise it is a plain link.
     */
    $services = [
        [
            'id' => 'air-ticketing', 'title' => 'Air Ticketing', 'label' => 'One-way, return and multi-city',
            'image' => 'airticket-web.jpg', 'alt' => 'Air tickets tucked in a passport beside a model plane and a globe',
            'inset' => 'airticket2-web.jpg', 'insetAlt' => 'Smiling travel agent at his desk handing over an air ticket',
            'text' => 'Domestic and international flights, reservations, re-issues, cancellations, one-way, return and multi-city journeys, group bookings and corporate travel. Routes and fares are confirmed on enquiry.',
            'buttons' => [['label' => 'Enquire About Air Tickets', 'enquiry' => 'flight', 'interest' => 'Air Ticketing']],
        ],
        [
            'id' => 'visas', 'title' => 'Visa Application Assistance', 'label' => 'Canada · UK · Schengen · Dubai',
            'image' => 'open-passport-with-travel-stamps.jpg', 'alt' => 'Open passport with travel stamps',
            'inset' => 'couple.jpg', 'insetAlt' => 'Happy couple holding up their passports beside a suitcase at an airport',
            'text' => 'Documentation guidance, application and interview preparation for Canada, the United Kingdom, Schengen countries, Dubai and selected African countries. Requirements vary.',
            'note' => 'Advisory support only. Visa decisions rest with the embassy and approval is not guaranteed.',
            'buttons' => [['label' => 'Enquire About Visa Assistance', 'enquiry' => 'visa', 'interest' => 'Visa Application Assistance']],
        ],
        [
            'id' => 'hotels', 'title' => 'Hotel Bookings & Accommodation', 'label' => 'Local and international stays',
            'image' => 'hotel1.jpg', 'alt' => 'Modern hotel bedroom overlooking a city skyline at dusk',
            'swap' => 'hotel.jpg', 'swapAlt' => 'Warm hotel bedroom with wooden accents and a garden-view window',
            'text' => 'Local and international hotels, from budget to higher-rated options, for individuals, families, groups and corporate stays. Rates and availability are confirmed individually.',
            'buttons' => [['label' => 'Enquire About Accommodation', 'enquiry' => 'hotel', 'interest' => 'Hotel Bookings & Accommodation']],
        ],
        [
            'id' => 'airport-transfers', 'title' => 'Airport Transfers', 'label' => 'Pick-ups and drop-offs',
            'image' => 'airport.jpg', 'alt' => 'Businessman working on a laptop in the back seat of a private car',
            'text' => 'Airport pick-ups, drop-offs and airport-to-hotel transport for individuals, families and groups. Vehicles, timings and prices are confirmed on enquiry.',
            'buttons' => [['label' => 'Enquire About Transfers', 'enquiry' => 'transfer', 'interest' => 'Airport Transfers']],
        ],
        [
            'id' => 'tour-packages', 'title' => 'Tour Packages', 'label' => 'Holidays, sightseeing and pilgrimages',
            'image' => 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'alt' => 'Zanzibar coast with turquoise water and white sand',
            'inset' => 'dubai-skyline-illuminated-at-night.jpg', 'insetAlt' => 'Dubai skyline illuminated at night',
            'text' => 'Holidays, sightseeing, pilgrimages and cultural journeys worldwide. Browse the collection, then request availability and a personalised quote.',
            'buttons' => [['label' => 'Explore Tour Packages', 'url' => route('tours')]],
        ],
        [
            'id' => 'safaris', 'title' => 'Safaris', 'label' => 'Uganda and East Africa',
            'image' => 'safari-vehicles-crossing-an-african-savanna.jpg', 'alt' => 'Safari vehicles crossing an African savanna',
            'inset' => 'lion.jpg', 'insetAlt' => 'Lion resting on the grass beside its cub',
            'text' => 'Wildlife-focused journeys through parks, reserves and forests in Uganda and East Africa. Dates, permits and prices are confirmed for each proposal.',
            'buttons' => [['label' => 'Explore Wildlife Safaris', 'url' => route('safaris')]],
        ],
    ];
@endphp
<section id="services" class="section-pad">
    <div class="wrap">
        <nav class="service-jump" aria-label="Jump to a service">
            @foreach ($services as $service)
                <a href="#{{ $service['id'] }}">{{ $service['title'] }}</a>
            @endforeach
        </nav>

        @foreach ($services as $service)
            <article id="{{ $service['id'] }}" class="package-row grid md:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div @class(['spotlight-collage', 'is-mirrored md:order-2' => $loop->even]) @isset($service['swap']) data-img-swap @endisset>
                    <img class="spotlight-main" loading="eager" alt="{{ $service['alt'] }}" src="{{ asset('images/'.$service['image']) }}">
                    {{-- Optional second photo, crossfaded in by app.js on hover and every few seconds --}}
                    @isset($service['swap'])
                        <img class="spotlight-main img-swap-alt" loading="eager" alt="{{ $service['swapAlt'] }}" src="{{ asset('images/'.$service['swap']) }}">
                    @endisset
                    @isset($service['inset'])
                        <img class="spotlight-inset" loading="eager" alt="{{ $service['insetAlt'] }}" src="{{ asset('images/'.$service['inset']) }}">
                    @endisset
                </div>
                <div @class(['package-text', 'md:order-1' => $loop->even])>
                    <span class="package-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <p class="package-location">{{ $service['label'] }}</p>
                    <h2 class="display mb-3 text-ink font-heading font-semibold text-[1.5rem] md:text-[1.85rem]">{{ $service['title'] }}</h2>
                    <p class="body-copy text-[1.0625rem] max-w-lg">{{ $service['text'] }}</p>
                    @isset($service['note'])
                        <p class="service-note">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            {{ $service['note'] }}
                        </p>
                    @endisset
                    <div class="flex flex-wrap gap-3 pt-7">
                        @foreach ($service['buttons'] as $button)
                            @isset($button['enquiry'])
                                <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="{{ $button['enquiry'] }}" data-interest="{{ $button['interest'] }}" href="{{ route('contact') }}">{{ $button['label'] }}</a>
                            @else
                                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ $button['url'] }}">{{ $button['label'] }}</a>
                            @endisset
                        @endforeach
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
