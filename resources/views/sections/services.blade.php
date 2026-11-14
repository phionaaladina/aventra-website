<section id="services" class="section-pad">
    <div class="wrap">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-5">
            <article id="air-ticketing" class="card flex flex-col">
                <img class="card-img" loading="lazy" alt="Commercial airliner approaching an airport" src="{{ asset('images/commercial-airliner-approaching-an-airport.jpg') }}">
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">Air Ticketing</h3>
                    <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1rem]">Ask about domestic and international flights, reservations, ticket re-issuance, cancellations, one way and return tickets, multi city journeys, group bookings and corporate travel management. Routes, fares and conditions are confirmed on enquiry.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="flight" data-interest="Air Ticketing" href="{{ route('contact') }}">Enquire About Air Tickets</a>
                </div>
            </article>
            <article id="visas" class="card flex flex-col">
                <img class="card-img" loading="lazy" alt="Open passport with travel stamps" src="{{ asset('images/open-passport-with-travel-stamps.jpg') }}">
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">Visa Application Assistance</h3>
                    <p class="body-copy mb-4 leading-[normal] text-muted font-normal text-[1.0625rem]">Get documentation guidance, application and interview preparation, and support during the visa process. Enquire about Canada, the United Kingdom, Schengen destinations, Dubai and selected African countries. Requirements vary.</p>
                    <p class="rounded-xl p-4 mb-5 flex-1 bg-sand leading-[normal] text-umber font-normal text-[1.0625rem]">Aventra provides advisory and documentation assistance only. Visa decisions are made solely by the respective embassies and high commissions. Visa approval is not guaranteed.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="visa" data-interest="Visa Application Assistance" href="{{ route('contact') }}">Enquire About Visa Assistance</a>
                </div>
            </article>
            <article id="hotels" class="card flex flex-col">
                <img class="card-img" loading="lazy" alt="Bright modern hotel room with neutral decor" src="{{ asset('images/bright-modern-hotel-room-with-neutral-decor.jpg') }}">
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">Hotel Bookings &amp; Accommodation</h3>
                    <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">Ask about local and international hotels, budget and higher rated options, and group, family or corporate stays. Early check in and airport transfer coordination may be available upon request. Rates and availability need confirmation.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="hotel" data-interest="Hotel Bookings &amp; Accommodation" href="{{ route('contact') }}">Enquire About Accommodation</a>
                </div>
            </article>
            <article id="trips" class="card flex flex-col">
                <img class="card-img" loading="lazy" alt="Safari vehicles crossing an African savanna" src="{{ asset('images/safari-vehicles-crossing-an-african-savanna.jpg') }}">
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">Safaris &amp; Tour Packages</h3>
                    <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">Browse separate collections of international tour destinations and wildlife safaris, then request availability and a personalised quote.</p>
                    <div class="flex flex-wrap gap-3"><a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('tours') }}">Tour Packages</a><a class="btn border border-[#a9c4bf] leading-[normal] text-ink font-normal text-[1rem]" href="{{ route('safaris') }}">Safaris</a></div>
                </div>
            </article>
            <article id="insurance" class="card flex flex-col">
                <img class="card-img" loading="lazy" alt="Passport, globe and suitcase representing travel preparation" src="{{ asset('images/passport-globe-and-suitcase-representing-travel-pr.jpg') }}">
                <div class="p-6 flex flex-col flex-1">
                    <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.4375rem]">Travel Insurance</h3>
                    <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1.0625rem]">Ask Aventra about travel insurance when preparing for a journey. Providers, policies, coverage, exclusions and prices must be reviewed and confirmed before any purchase.</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="Travel Insurance" href="{{ route('contact') }}">Enquire About Travel Insurance</a>
                </div>
            </article>
        </div>
    </div>
</section>
