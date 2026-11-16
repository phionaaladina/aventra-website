@php
    $heroSlides = [
        ['Connecting Flights, Destinations and Experiences.', 'International travel, thoughtfully arranged.', 'Explore Travel Services', route('services')],
        ['Wildlife Safaris', 'Wildlife-focused journeys in Uganda and beyond.', 'Explore Safaris', route('safaris')],
        ['Holiday Packages', 'Discover holidays, sightseeing, pilgrimages and cultural journeys.', 'Explore Tour Packages', route('tours')],
        ['Study Abroad & Internships', 'Admissions, scholarships, language preparation and internships abroad.', 'Explore Study Abroad', route('study-abroad')],
    ];
@endphp
<section id="home" class="home-hero" aria-roledescription="carousel" aria-label="Aventra highlights">
    <x-bg-video class="home-hero-video" src="hero-2.mp4" poster="african-elephant-on-the-grasslands-of-the-masai-ma.jpg" eager />
    <div class="wrap home-hero-content">
        {{-- White text on a dark gradient over the video; app.js rotates the slides and the dots switch them --}}
        <div class="hero-box rise" data-hero-slider>
            <div class="hero-slides">
                @foreach ($heroSlides as [$title, $line, $button, $url])
                    <div @class(['hero-slide', 'is-active' => $loop->first]) role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} of {{ $loop->count }}" @unless ($loop->first) aria-hidden="true" @endunless>
                        @if ($loop->first)
                            <h1 class="hero-slide-title">{{ $title }}</h1>
                        @else
                            <p class="hero-slide-title">{{ $title }}</p>
                        @endif
                        <p class="hero-slide-line">{{ $line }}</p>
                        <a class="btn hero-btn bg-teal text-white hover:bg-[#127a82]" href="{{ $url }}" @unless ($loop->first) tabindex="-1" @endunless>
                            {{ $button }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </a>
                    </div>
                @endforeach
            </div>
            <div class="hero-dots">
                @foreach ($heroSlides as [$title])
                    <button type="button" @class(['hero-dot', 'is-active' => $loop->first]) aria-label="Show slide {{ $loop->iteration }}: {{ $title }}" @if ($loop->first) aria-current="true" @endif></button>
                @endforeach
            </div>
        </div>
    </div>
</section>
