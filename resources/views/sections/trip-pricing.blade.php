{{-- Availability notes under the tour / safari grids: one card holding two icon notes and a custom-trip prompt. Expects: $kind ('Tour package' or 'Wildlife safari') --}}
<div class="card trip-notes mt-14">
    <div class="trip-notes-items">
        <article class="trip-note">
            <span class="trip-note-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg></span>
            <div>
                <h3 class="display mb-1.5 leading-[normal] text-ink font-heading font-semibold text-[1.125rem]">Upcoming Departures</h3>
                <p class="body-copy leading-[1.55] text-muted font-normal text-[0.97rem]">No departures or package prices have been confirmed for publication. Enquire for current options.</p>
            </div>
        </article>
        <article class="trip-note">
            <span class="trip-note-icon" aria-hidden="true"><svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/></svg></span>
            <div>
                <h3 class="display mb-1.5 leading-[normal] text-ink font-heading font-semibold text-[1.125rem]">Availability &amp; Pricing</h3>
                <p class="body-copy leading-[1.55] text-muted font-normal text-[0.97rem]">Prices, itineraries and availability are confirmed individually. Sending an enquiry does not reserve a trip.</p>
            </div>
        </article>
    </div>
    <div class="trip-notes-cta">
        <h3 class="display mb-1.5 leading-[normal] text-ink font-heading font-semibold text-[1.125rem]">Somewhere else in mind?</h3>
        <p class="body-copy mb-5 leading-[1.55] text-muted font-normal text-[0.97rem]">Tell us any destination worldwide and we will put together a proposal for your dates.</p>
        <a class="btn enquiry-link bg-gold leading-[normal] text-ink font-bold text-[1rem]" data-enquiry="trip" data-kind="{{ $kind }}" data-interest="{{ $kind === 'Wildlife safari' ? 'Safaris' : 'Tour Packages' }}" href="{{ route('contact') }}">Plan a Custom Trip</a>
    </div>
</div>
