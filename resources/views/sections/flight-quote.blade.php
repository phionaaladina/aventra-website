{{--
    Flight quote bar, shown open at the top of a page so visitors can start a flight enquiry straight away.
    "Get a quote" opens the flight enquiry pop-up with these answers filled in (app.js); without JS it goes to the contact page.
    Expects: $prefix (unique per page)
--}}
<section class="flight-quote" aria-labelledby="{{ $prefix }}-title">
    <div class="wrap">
        <form class="flight-quote-card" data-flight-quote novalidate method="get" action="{{ route('contact') }}">
            <input type="hidden" name="interest" value="Air Ticketing">
            <div class="flight-quote-head">
                <h2 id="{{ $prefix }}-title" class="flight-quote-title">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                    {{ $site->section('enquiry_forms')['flight_title'] }}
                </h2>
                <x-form.chips name="trip_type" label="Trip type" :options="['Return', 'One way', 'Multi-city']" checked="Return" />
            </div>
            <div class="flight-quote-fields">
                <x-form.place :id="$prefix.'-origin'" name="origin" label="Flying from" source="airports" placeholder="City or airport, e.g. Entebbe" value="Entebbe (EBB), Uganda" required />
                <x-form.place :id="$prefix.'-destination'" name="destination" label="Flying to" source="airports" placeholder="City or airport, e.g. London" required />
                <div>
                    <label class="field-label" for="{{ $prefix }}-departure">Departure date</label>
                    <input id="{{ $prefix }}-departure" name="departure" type="date" class="field" required>
                </div>
                <div data-hide-when="trip_type=One way">
                    <label class="field-label" for="{{ $prefix }}-return">Return date</label>
                    <input id="{{ $prefix }}-return" name="return_date" type="date" class="field" required>
                </div>
                <button class="btn flight-quote-submit bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">
                    Get a Quote
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </div>
        </form>
    </div>
</section>
