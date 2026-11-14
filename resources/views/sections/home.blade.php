<section id="home" class="home-hero">
    <video class="home-hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true">
        <source src="{{ asset('videos/hero-2.mp4') }}" type="video/mp4">
    </video>
    <div class="wrap home-hero-content">
        <div class="rise max-w-[600px]">
            <p class="hero-eyebrow mb-4">International travel, thoughtfully arranged</p>
            <h1 class="display mb-5 text-white font-heading font-semibold text-[1.95rem] md:text-[2.5rem]">Connecting Flights, Destinations and <span class="text-gold">Experiences.</span></h1>
            <p class="mb-8 max-w-[480px] leading-[1.65] text-[#c3d6d3] text-[1rem]">Aventra International Agency Ltd brings together professional flight enquiries, memorable holidays, wildlife safaris and the practical services that make every journey easier.</p>
            <div class="flex flex-wrap items-center gap-3">
                <a class="btn hero-btn bg-teal text-white hover:bg-[#127a82]" href="{{ route('services') }}">
                    Explore Travel Services
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a class="btn hero-btn hero-btn-glass enquiry-link text-white" data-enquiry="trip" data-interest="Tour Packages" href="{{ route('contact') }}">Plan Your Journey</a>
            </div>
            <p class="hero-location mt-7">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" class="text-gold"><path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/></svg>
                Ntinda, Kampala, Uganda
            </p>
        </div>
    </div>
</section>
