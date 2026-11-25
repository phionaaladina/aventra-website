{{--
    Flight enquiry form shown open at the top of a page (overlapping the banner), laid out like an airline search box:
    row 1 the trip (from, to, dates, travellers & class in a drop-down panel), row 2 contact details and send,
    with an optional note. Sends the same fields as the flight pop-up (partials/forms/flight) and is saved the same way.
    Expects: $prefix (unique per page)
--}}
@php($forms = $site->section('enquiry_forms'))
<section class="flight-quote" aria-labelledby="{{ $prefix }}-title">
    <div class="wrap">
        <form id="{{ $prefix }}-form" class="enquiry-form flight-quote-card" novalidate method="post" action="{{ route('enquiries.store') }}">
            @csrf
            <input type="hidden" name="form_type" value="flight">
            <input type="hidden" name="interest" value="Air Ticketing">

            <div class="flight-quote-head">
                <div>
                    <h2 id="{{ $prefix }}-title" class="flight-quote-title">
                        <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                        {{ $forms['flight_title'] }}
                    </h2>
                    <p class="flight-quote-intro">{{ $forms['flight_intro'] }}</p>
                </div>
                <x-form.chips class="flight-quote-trip" name="trip_type" label="Trip type" :options="['Return', 'One way', 'Multi-city']" checked="Return" />
            </div>

            {{-- Row 1: the trip --}}
            <div class="flight-quote-row">
                <x-form.place :id="$prefix.'-origin'" name="origin" label="Flying from" source="airports" placeholder="City or airport" value="Entebbe (EBB), Uganda" required />
                <x-form.place :id="$prefix.'-destination'" name="destination" label="Flying to" source="airports" placeholder="City or airport, e.g. London" required />
                <div>
                    <label class="field-label" for="{{ $prefix }}-departure">Departure</label>
                    <input id="{{ $prefix }}-departure" name="departure" type="date" class="field" required>
                </div>
                <div data-hide-when="trip_type=One way">
                    <label class="field-label" for="{{ $prefix }}-return">Return</label>
                    <input id="{{ $prefix }}-return" name="return_date" type="date" class="field" required>
                </div>
                {{-- Travellers and class collapse into one box; the panel opens on click (app.js keeps the summary up to date) --}}
                <div class="pax-field">
                    <span class="field-label" aria-hidden="true">Travellers &amp; class</span>
                    <details class="pax" data-pax>
                        <summary class="field pax-summary">
                            <span class="sr-only">Travellers and class: </span>
                            <span data-pax-summary>1 traveller · Economy</span>
                            <svg class="pax-chevron" xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="pax-panel">
                            <div class="pax-steppers">
                                <x-form.stepper :id="$prefix.'-adults'" name="adults" label="Adults" hint="12+ years" :min="1" :max="9" />
                                <x-form.stepper :id="$prefix.'-children'" name="children" label="Children" hint="2–11 years" :max="8" />
                                <x-form.stepper :id="$prefix.'-infants'" name="infants" label="Infants" hint="Under 2" :max="4" />
                            </div>
                            <x-form.chips name="travel_class" label="Travel class" :options="['Economy', 'Premium Economy', 'Business', 'First']" checked="Economy" />
                            <button type="button" class="btn pax-done bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-pax-done>Done</button>
                        </div>
                    </details>
                </div>
            </div>

            {{-- Row 2: contact details and send --}}
            <div class="flight-quote-row">
                <div>
                    <label class="field-label" for="{{ $prefix }}-name">Full name</label>
                    <input id="{{ $prefix }}-name" name="full_name" autocomplete="name" class="field" required>
                </div>
                <div>
                    <label class="field-label" for="{{ $prefix }}-phone">Phone / WhatsApp</label>
                    <input id="{{ $prefix }}-phone" name="phone" type="tel" autocomplete="tel" class="field">
                </div>
                <div class="flight-quote-email">
                    <label class="field-label" for="{{ $prefix }}-email">Email address</label>
                    <input id="{{ $prefix }}-email" name="email" type="email" autocomplete="email" class="field">
                </div>
                <button class="btn flight-quote-submit bg-teal leading-[normal] text-white font-normal text-[1rem]" type="submit">
                    Send Flight Enquiry
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </button>
            </div>

            <div class="flight-quote-foot">
                <details class="flight-quote-note">
                    <summary>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
                        Add a note (optional)
                    </summary>
                    <label class="sr-only" for="{{ $prefix }}-message">Questions or special requests</label>
                    <textarea id="{{ $prefix }}-message" name="message" rows="2" class="field" placeholder="Questions or special requests, e.g. flexible dates, extra luggage"></textarea>
                </details>
                <p class="flight-quote-small">Include a phone number or email so we can reply. Please don’t send identity documents here.</p>
            </div>
            <p class="form-status text-sm" role="status" aria-live="polite"></p>
        </form>
    </div>
</section>
