{{--
    Flight enquiry on the home page: text and tick-list on the left, a closed boarding-pass card on the right.
    Its button opens the flight pop-up (partials/forms/flight).
--}}
@php($flights = $page->section('flights'))
<section id="flights" class="flight-feature section-pad" aria-labelledby="flights-heading">
    <div class="wrap flight-feature-grid">
        <div>
            @if (filled($flights['eyebrow'] ?? null))
                <p class="eyebrow mb-3">{{ $flights['eyebrow'] }}</p>
            @endif
            <h2 id="flights-heading" class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2.1rem]">{{ $flights['title'] }}</h2>
            @if (filled($flights['intro'] ?? null))
                <p class="body-copy mb-7 max-w-lg text-[1.0625rem]">{{ $flights['intro'] }}</p>
            @endif
            @if ($points = $page->items('flights', 'points'))
                <ul class="flight-feature-points">
                    @foreach ($points as $point)
                        <li>
                            <span class="flight-feature-tick" aria-hidden="true">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            {{ $point }}
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div class="flight-pass">
            <div class="flight-pass-photo">
                <img src="{{ asset($flights['image'] ?? 'images/commercial-airliner-approaching-an-airport.jpg') }}"{{ \App\Cms\Media::style($flights, 'image') }} alt="{{ $flights['alt'] ?? '' }}" loading="lazy" width="1280" height="853">
                <div class="flight-pass-head">
                    <span class="flight-pass-brand">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                        Aventra Air Ticketing
                    </span>
                    <span class="flight-pass-tag">Boarding pass</span>
                </div>
            </div>

            <div class="flight-pass-route" aria-hidden="true">
                <div>
                    <span class="flight-pass-label">From</span>
                    <strong>Any city</strong>
                </div>
                <span class="flight-pass-line">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                </span>
                <div class="text-right">
                    <span class="flight-pass-label">To</span>
                    <strong>Anywhere</strong>
                </div>
            </div>

            <div class="flight-pass-stub">
                <a class="btn enquiry-link flight-pass-btn bg-gold leading-[normal] text-ink text-[1rem]" data-enquiry="flight" data-interest="Air Ticketing" href="{{ route('contact') }}">
                    {{ $flights['button'] }}
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                @if (filled($flights['note'] ?? null))
                    <p class="flight-pass-note">{{ $flights['note'] }}</p>
                @endif
            </div>
        </div>
    </div>
</section>
