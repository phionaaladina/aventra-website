@php
    $services = [
        ['Air Ticketing', 'passengers-waiting-beside-aircraft-at-an-airport-t.jpg', 'Passengers waiting beside aircraft at an airport terminal', 'Ask about one-way, round-trip and multi-city flights worldwide.', 'Explore Air Ticketing', route('services').'#air-ticketing'],
        ['Tour Packages', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water and white sand', 'Discover holidays, sightseeing, pilgrimages and cultural journeys.', 'Explore Tour Packages', route('tours')],
        ['Safaris', 'safari-vehicles-crossing-an-african-savanna.jpg', 'Safari vehicles crossing an African savanna', 'Wildlife-focused journeys in Uganda and beyond.', 'Explore Wildlife Safaris', route('safaris')],
        ['Visa Application Assistance', 'open-passport-with-travel-stamps.jpg', 'Open passport with travel stamps', 'Guidance on requirements and preparing applications.', 'Explore Visa Assistance', route('services').'#visas'],
        ['Hotel Bookings and Reservations', 'bright-modern-hotel-room-with-neutral-decor.jpg', 'Bright modern hotel room with neutral decor', 'Ask about local and international accommodation.', 'Explore Hotel Bookings', route('services').'#hotels'],
        ['Airport Transfers', 'taxis-lined-up-at-an-airport-transport-hub.jpg', 'Taxis lined up at an airport transport hub', 'Arrange airport pick-ups, drop-offs and group transfers.', 'Explore Airport Transfers', route('services').'#airport-transfers'],
    ];
@endphp
<section id="travel-services" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading eyebrow="Plan with confidence" title="Our Travel Services" intro="Flights, tours, safaris and practical travel support, planned around your needs." :link="route('services')" link-label="View all services" />
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($services as [$title, $image, $alt, $text, $label, $url])
                <x-highlight-card :image="$image" :alt="$alt" :title="$title" :text="$text">
                    <a class="btn bg-teal leading-[normal] text-white font-normal text-[0.95rem]" href="{{ $url }}">{{ $label }}</a>
                </x-highlight-card>
            @endforeach
        </div>
    </div>
</section>
