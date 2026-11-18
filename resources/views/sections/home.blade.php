@php
    // [title, gold-highlighted end of title, button label, button link]
    $heroSlides = [
        ['Connecting flights, destinations and', 'experiences', 'Explore Travel Services', route('services')],
        ['Unforgettable wildlife', 'safaris', 'Explore Safaris', route('safaris')],
        ['Holiday packages to', 'iconic places', 'Explore Tour Packages', route('tours')],
        ['Study abroad and', 'internships', 'Explore Study Abroad', route('study-abroad')],
    ];
@endphp
<section id="home" class="home-hero" aria-roledescription="carousel" aria-label="Aventra highlights">
    <x-bg-video class="home-hero-video" src="hero.mp4" poster="african-elephant-on-the-grasslands-of-the-masai-ma.jpg" eager data-hero-video />
    <div class="wrap home-hero-content">
        {{-- White text on a dark gradient over the video; app.js rotates the slides on its own and the arrows step through them --}}
        <div class="hero-box rise" data-hero-slider>
            <div class="hero-slides">
                @foreach ($heroSlides as [$title, $accent, $button, $url])
                    <div @class(['hero-slide', 'is-active' => $loop->first]) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @unless ($loop->first) aria-hidden="true" @endunless>
                        @if ($loop->first)
                            <h1 class="hero-slide-title">{{ $title }} <span class="hero-accent">{{ $accent }}</span></h1>
                        @else
                            <p class="hero-slide-title">{{ $title }} <span class="hero-accent">{{ $accent }}</span></p>
                        @endif
                        <div class="hero-actions">
                            <a class="btn hero-btn hero-btn-primary" href="{{ $url }}" @unless ($loop->first) tabindex="-1" @endunless>
                                {{ $button }}
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </a>
                            <a class="btn hero-btn hero-btn-glass text-white" href="{{ route('contact') }}" @unless ($loop->first) tabindex="-1" @endunless>Talk to Us</a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="hero-arrows">
                <button type="button" class="hero-arrow" data-hero-prev aria-label="Previous slide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m15 18-6-6 6-6"/></svg>
                </button>
                <button type="button" class="hero-arrow" data-hero-next aria-label="Next slide">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 18 6-6-6-6"/></svg>
                </button>
            </div>
        </div>
    </div>
</section>
