@php
    $services = [
        ['Air Ticketing', 'airticket-web.jpg', 'Air tickets tucked in a passport beside a model plane and a globe', 'Ask about one-way, round-trip and multi-city flights worldwide.', 'Explore Air Ticketing', route('services').'#air-ticketing'],
        ['Tour Packages', 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg', 'Zanzibar coast with turquoise water and white sand', 'Discover holidays, sightseeing, pilgrimages and cultural journeys.', 'Explore Tour Packages', route('tours')],
        ['Safaris', 'african-elephant-on-the-grasslands-of-the-masai-ma.jpg', 'Safari vehicle with travellers watching an elephant herd on the grasslands', 'Wildlife-focused journeys in Uganda and beyond.', 'Explore Wildlife Safaris', route('safaris')],
        ['Visa Application Assistance', 'open-passport-with-travel-stamps.jpg', 'Open passport with travel stamps', 'Guidance on requirements and preparing applications.', 'Explore Visa Assistance', route('services').'#visas'],
        ['Hotel Bookings and Reservations', 'hotel.jpg', 'Warm hotel bedroom with wooden accents and a garden-view window', 'Ask about local and international accommodation.', 'Explore Hotel Bookings', route('services').'#hotels', ['hotel1.jpg', 'Modern hotel bedroom overlooking a city skyline at dusk']],
        ['Airport Transfers', 'airport.jpg', 'Businessman working on a laptop in the back seat of a private car', 'Arrange airport pick-ups, drop-offs and group transfers.', 'Explore Airport Transfers', route('services').'#airport-transfers'],
    ];
@endphp
<section id="travel-services" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading eyebrow="Plan with confidence" title="Our Travel Services" intro="Flights, tours, safaris and practical travel support, planned around your needs."/>
        {{-- All six services at once: photo tiles with the details over the photo (same tile style as Popular Trips).
             An optional 7th item [image, alt] adds a second photo that app.js crossfades in on hover and every few seconds. --}}
        <div class="service-grid">
            @foreach ($services as $service)
                @php
                    [$title, $image, $alt, $text, $label, $url] = $service;
                    $swapImage = $service[6] ?? null;
                @endphp
                <a class="trip-tile" href="{{ $url }}" @if ($swapImage) data-img-swap @endif>
                    <img class="trip-tile-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                    @if ($swapImage)
                        <img class="trip-tile-img img-swap-alt" loading="lazy" alt="{{ $swapImage[1] }}" src="{{ asset('images/'.$swapImage[0]) }}">
                    @endif
                    <span class="trip-tile-tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="trip-tile-body">
                        <span class="trip-tile-title">{{ $title }}</span>
                        <span class="trip-tile-text">{{ $text }}</span>
                        <span class="trip-tile-cta">
                            {{ $label }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex justify-center">
            <x-view-all-link :href="route('services')">View all services</x-view-all-link>
        </div>
    </div>
</section>
