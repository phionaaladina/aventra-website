@php
    /*
     * Each card: id, title, image, alt, text, optional note, and buttons.
     * A button with 'enquiry' opens that pop-up form; otherwise it is a plain link.
     */
    $services = [
        [
            'id' => 'air-ticketing', 'title' => 'Air Ticketing',
            'image' => 'commercial-airliner-approaching-an-airport.jpg', 'alt' => 'Commercial airliner approaching an airport',
            'text' => 'Domestic and international flights, reservations, re-issues, cancellations, one-way, return and multi-city journeys, group bookings and corporate travel. Routes and fares are confirmed on enquiry.',
            'buttons' => [['label' => 'Enquire About Air Tickets', 'enquiry' => 'flight', 'interest' => 'Air Ticketing']],
        ],
        [
            'id' => 'visas', 'title' => 'Visa Application Assistance',
            'image' => 'open-passport-with-travel-stamps.jpg', 'alt' => 'Open passport with travel stamps',
            'text' => 'Documentation guidance, application and interview preparation for Canada, the United Kingdom, Schengen countries, Dubai and selected African countries. Requirements vary.',
            'note' => 'Advisory support only. Visa decisions rest with the embassy and approval is not guaranteed.',
            'buttons' => [['label' => 'Enquire About Visa Assistance', 'enquiry' => 'visa', 'interest' => 'Visa Application Assistance']],
        ],
        [
            'id' => 'hotels', 'title' => 'Hotel Bookings & Accommodation',
            'image' => 'bright-modern-hotel-room-with-neutral-decor.jpg', 'alt' => 'Bright modern hotel room with neutral decor',
            'text' => 'Local and international hotels, from budget to higher-rated options, for individuals, families, groups and corporate stays. Rates and availability are confirmed individually.',
            'buttons' => [['label' => 'Enquire About Accommodation', 'enquiry' => 'hotel', 'interest' => 'Hotel Bookings & Accommodation']],
        ],
        [
            'id' => 'airport-transfers', 'title' => 'Airport Transfers',
            'image' => 'taxis-lined-up-at-an-airport-transport-hub.jpg', 'alt' => 'Taxis lined up at an airport transport hub',
            'text' => 'Airport pick-ups, drop-offs and airport-to-hotel transport for individuals, families and groups. Vehicles, timings and prices are confirmed on enquiry.',
            'buttons' => [['label' => 'Enquire About Transfers', 'enquiry' => 'transfer', 'interest' => 'Airport Transfers']],
        ],
        [
            'id' => 'trips', 'title' => 'Tour Packages & Safaris',
            'image' => 'safari-vehicles-crossing-an-african-savanna.jpg', 'alt' => 'Safari vehicles crossing an African savanna',
            'text' => 'Holidays, pilgrimages and cultural journeys worldwide, plus wildlife safaris in Uganda and East Africa. Browse each collection, then request availability and a personalised quote.',
            'buttons' => [['label' => 'Tour Packages', 'url' => route('tours')], ['label' => 'Safaris', 'url' => route('safaris'), 'outline' => true]],
        ],
        [
            'id' => 'insurance', 'title' => 'Travel Insurance',
            'image' => 'passport-globe-and-suitcase-representing-travel-pr.jpg', 'alt' => 'Passport, globe and suitcase representing travel preparation',
            'text' => 'Ask about travel insurance when preparing for your journey. Providers, policies, cover, exclusions and prices are reviewed and confirmed with you before any purchase.',
            'buttons' => [['label' => 'Enquire About Insurance', 'enquiry' => 'general', 'interest' => 'Travel Insurance']],
        ],
    ];
@endphp
<section id="services" class="section-pad">
    <div class="wrap">
        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($services as $service)
                <article id="{{ $service['id'] }}" class="card service-card flex flex-col">
                    <img class="card-img" loading="lazy" alt="{{ $service['alt'] }}" src="{{ asset('images/'.$service['image']) }}">
                    <div class="flex flex-1 flex-col p-7">
                        <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.35rem]">{{ $service['title'] }}</h3>
                        <p class="body-copy text-[1rem]">{{ $service['text'] }}</p>
                        @isset($service['note'])
                            <p class="service-note">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                                {{ $service['note'] }}
                            </p>
                        @endisset
                        <div class="mt-auto flex flex-wrap gap-3 pt-6">
                            @foreach ($service['buttons'] as $button)
                                @isset($button['enquiry'])
                                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="{{ $button['enquiry'] }}" data-interest="{{ $button['interest'] }}" href="{{ route('contact') }}">{{ $button['label'] }}</a>
                                @else
                                    <a class="btn leading-[normal] font-normal text-[0.95rem] {{ ($button['outline'] ?? false) ? 'border border-[#a9c4bf] text-ink' : 'bg-teal text-white' }}" href="{{ $button['url'] }}">{{ $button['label'] }}</a>
                                @endisset
                            @endforeach
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
