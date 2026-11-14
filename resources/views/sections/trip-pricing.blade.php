{{-- Availability notes under the tour / safari grids. Expects: $kind ('Tour package' or 'Wildlife safari') --}}
<div class="grid md:grid-cols-3 gap-5 mt-14">
    <article class="soft-panel p-7">
        <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.25rem]">Upcoming Departures</h3>
        <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">No departures or package prices have been confirmed for publication. Enquire for current options.</p>
    </article>
    <article class="card p-7">
        <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.25rem]">Availability &amp; Pricing</h3>
        <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">Prices, itineraries and availability are confirmed individually. Sending an enquiry does not reserve a trip.</p>
    </article>
    <article class="card p-7 flex flex-col">
        <h3 class="display mb-3 leading-[normal] text-black font-heading font-semibold text-[1.25rem]">Somewhere else in mind?</h3>
        <p class="body-copy mb-5 flex-1 leading-[normal] text-muted font-normal text-[1rem]">Tell us any destination worldwide and we will put together a proposal for your dates.</p>
        <a class="btn enquiry-link bg-gold leading-[normal] text-ink font-normal text-[1rem] self-start" data-enquiry="trip" data-kind="{{ $kind }}" data-interest="{{ $kind === 'Wildlife safari' ? 'Safaris' : 'Tour Packages' }}" href="{{ route('contact') }}">Plan a Custom Trip</a>
    </article>
</div>
