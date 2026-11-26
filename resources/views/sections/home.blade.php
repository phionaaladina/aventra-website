@php($hero = $page->section('hero'))
<section id="home" class="home-hero" aria-roledescription="carousel" aria-label="Aventra highlights">
    {{-- No still photo while the videos load (the teal background shows instead). The fallback photo only appears for
         visitors who have turned off motion or are saving data (app.js) --}}
    @php($everySlideHasVideo = collect($page->items('hero', 'slides'))->every(fn (array $slide): bool => filled($slide['video'] ?? null)))
    <img @class(['home-hero-video home-hero-still object-cover', 'is-shown' => blank($hero['video']) && ! $everySlideHasVideo]) loading="lazy" alt="" src="{{ asset($hero['poster']) }}" data-hero-still>
    @if (filled($hero['video']) && ! $everySlideHasVideo)
        <x-bg-video class="home-hero-video" :src="$hero['video']" eager data-hero-video />
    @endif
    {{-- Headlines with their own video: each clip fades in over the main video while its headline shows (app.js) --}}
    @foreach ($page->items('hero', 'slides') as $slide)
        @if (filled($slide['video'] ?? null))
            <video class="home-hero-video home-hero-slide-video" muted loop playsinline preload="auto" aria-hidden="true" data-slide-video="{{ $loop->index }}" @if (filled($slide['video_position'] ?? null)) style="object-position: {{ $slide['video_position'] }}" @endif>
                <source src="{{ asset($slide['video']) }}" type="video/mp4">
            </video>
        @endif
    @endforeach
    <div class="wrap home-hero-content">
        {{-- White text on a dark gradient over the video; app.js rotates the slides on its own and the arrows step through them --}}
        <div class="hero-box rise" data-hero-slider>
            <div class="hero-slides">
                @foreach ($page->items('hero', 'slides') as $slide)
                    <div @class(['hero-slide', 'is-active' => $loop->first]) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @unless ($loop->first) aria-hidden="true" @endunless>
                        @if ($loop->first)
                            <h1 class="hero-slide-title">{{ $slide['title'] }} <span class="hero-accent">{{ $slide['accent'] ?? '' }}</span></h1>
                        @else
                            <p class="hero-slide-title">{{ $slide['title'] }} <span class="hero-accent">{{ $slide['accent'] ?? '' }}</span></p>
                        @endif
                        <div class="hero-actions">
                            <a class="btn hero-btn hero-btn-primary" href="{{ \App\Cms\Links::url($slide['link'] ?? null) }}" @unless ($loop->first) tabindex="-1" @endunless>
                                {{ $slide['button'] }}
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Right of the banner: the flight enquiry card (opens the flight pop-up, partials/forms/flight). On wide screens,
             a headline with a photo card swaps it in place of the flight card while that headline shows (app.js) --}}
        <div class="hero-side rise" data-hero-side>
            @foreach ($page->items('hero', 'slides') as $slide)
                @if (filled($slide['image'] ?? null))
                    <figure class="hero-photo" data-slide-photo="{{ $loop->index }}" aria-hidden="true">
                        <img loading="lazy" alt="{{ $slide['alt'] ?? '' }}" src="{{ asset($slide['image']) }}">
                    </figure>
                @endif
            @endforeach
            @php($forms = $site->section('enquiry_forms'))
            <aside class="hero-flight" aria-labelledby="hero-flight-title" data-hero-flight>
                <button type="button" class="hero-flight-close" aria-label="Close the flight enquiry box" data-hero-flight-close>
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
                </button>
                <div>
                    <p class="hero-flight-eyebrow">Flights worldwide</p>
                    <h2 id="hero-flight-title" class="hero-flight-title">{{ $forms['flight_title'] }}</h2>
                </div>
                <p class="hero-flight-intro">{{ $forms['flight_intro'] }}</p>
                <div class="hero-flight-route" aria-hidden="true">
                    <span class="flight-quote-stop"><strong>EBB</strong>Entebbe</span>
                    <span class="flight-quote-path">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="currentColor" stroke="none"><path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/></svg>
                    </span>
                    <span class="flight-quote-stop"><strong>ANY</strong>Worldwide</span>
                </div>
                <a class="btn hero-flight-btn enquiry-link bg-gold leading-[normal] text-ink text-[1rem]" data-enquiry="flight" data-interest="Air Ticketing" href="{{ route('contact') }}">
                    Get a Flight Quote
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </aside>
        </div>
    </div>
    {{-- Back / forward arrows at the far left and right edges, halfway down the banner --}}
    <button type="button" class="hero-arrow hero-arrow-prev" data-hero-prev aria-label="Previous slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
    </button>
    <button type="button" class="hero-arrow hero-arrow-next" data-hero-next aria-label="Next slide">
        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
    </button>
</section>
