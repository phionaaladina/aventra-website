<section id="home" class="home-hero">
    <video class="home-hero-video" autoplay muted loop playsinline preload="auto" aria-hidden="true">
        <source src="{{ asset('videos/hero-2.mp4') }}" type="video/mp4">
    </video>
    <div class="wrap home-hero-content">
        <div class="rise max-w-2xl">
            <h1 class="display mb-6 text-white font-heading font-semibold text-[2.5rem] md:text-[3.5rem]">Study, Travel &amp; Work Without Borders.</h1>
            <p class="mb-8 max-w-xl leading-[1.6] text-[#dcebe8] text-[1.1875rem]">Aventra International Agency Ltd helps people access international education, career opportunities and travel services. Explore your options and take your next step with practical guidance.</p>
            <div class="flex flex-wrap gap-3">
                <a class="btn bg-teal leading-[normal] text-white text-[1rem]" href="{{ route('programs') }}">Explore Our Programs</a>
                <a class="btn border border-white/60 leading-[normal] text-white text-[1rem] hover:bg-white hover:text-ink" href="{{ route('services') }}">Explore Our Services</a>
            </div>
        </div>
    </div>
</section>
