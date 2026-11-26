{{--
    Slim flight call to action at the top of a page (overlapping the bottom of the banner).
    The button opens the flight enquiry pop-up (partials/forms/flight); without JS it goes to the contact page.
    Expects: $prefix (unique per page)
--}}
@php($forms = $site->section('enquiry_forms'))
<section class="flight-quote" aria-labelledby="{{ $prefix }}-title">
    <div class="wrap">
        <div class="flight-quote-card">
            <span class="flight-quote-icon" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
            </span>

            <div class="flight-quote-text">
                <h2 id="{{ $prefix }}-title" class="flight-quote-title">{{ $forms['flight_title'] }}</h2>
                <p class="flight-quote-intro">{{ $forms['flight_intro'] }}</p>
            </div>

            <div class="flight-quote-route" aria-hidden="true">
                <span class="flight-quote-stop"><strong>EBB</strong>Entebbe</span>
                <span class="flight-quote-path">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                </span>
                <span class="flight-quote-stop"><strong>ANY</strong>Worldwide</span>
            </div>

            <div class="flight-quote-actions">
                <a class="btn enquiry-link bg-gold leading-[normal] text-ink text-[1rem]" data-enquiry="flight" data-interest="Air Ticketing" href="{{ route('contact') }}">
                    Get a Flight Quote
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a class="btn flight-quote-ghost border border-white/50 leading-[normal] text-white text-[1rem]" href="https://wa.me/{{ $site->section('contact')['whatsapp'] }}" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>
