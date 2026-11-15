<section id="about" class="section-pad">
    <div class="wrap">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
            <div class="image-frame h-[340px] lg:h-[510px]">
                <img loading="eager" alt="Aventra consultant shaking hands with a client" src="{{ asset('images/professionals-discussing-plans-in-a-modern-office.jpg') }}">
            </div>
            <div>
                <p class="eyebrow mb-3">About us</p>
                <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem]">About Aventra</h2>
                <p class="body-copy mb-4 text-[1rem]">Aventra International Agency Ltd is a Uganda-based international travel and tourism agency serving individuals, families, groups and organisations.</p>
                <p class="body-copy mb-4 text-[1rem]">Our approach combines personalised guidance, transparency and dependable support across travel, education and career enquiries.</p>
                <p class="body-copy mb-7 text-[1rem]">From air ticketing, visas, hotels and airport transfers to tour packages, safaris, study abroad and international careers, we support clients from their first consultation through the relevant application, preparation or booking process.</p>
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('contact') }}">Talk to Aventra</a>
            </div>
        </div>
    </div>
</section>

{{-- Welcome note on a full-width photo with a dark overlay (same banner style as the home page) --}}
<section class="photo-banner welcome-banner" aria-labelledby="welcome-heading">
    <img class="photo-banner-img" loading="lazy" alt="" src="{{ asset('images/commercial-airliner-approaching-an-airport.jpg') }}">
    <div class="wrap photo-banner-content">
        <div class="welcome-glass">
            <span class="welcome-quote" aria-hidden="true">“</span>
            <p class="hero-eyebrow mb-4">A welcome from Aventra</p>
            <h2 id="welcome-heading" class="display mb-5 text-white font-heading font-semibold text-[1.4rem] md:text-[1.75rem] leading-[1.35]">At Aventra International Agency, we exist for one reason and that is to help you achieve your dreams beyond borders.</h2>
            <p class="welcome-text">We understand how overwhelming it can be to study, work, or travel abroad. That is why our team is committed to giving you honest guidance, step by step support, and real opportunities in destinations around the world.</p>
            <p class="welcome-text">Whether you are a student, a professional, or a traveler, your success is our priority. Thank you for trusting Aventra to be part of your journey.</p>
            <p class="welcome-signoff">Let’s build your future together.</p>
        </div>
    </div>
</section>

@php
    $values = ['Integrity', 'Transparency', 'Professionalism', 'Personalised Guidance', 'Reliability', 'Commitment to Client Support'];
@endphp
<section id="values" class="section-pad bg-mist">
    <div class="wrap text-center">
        <p class="eyebrow mb-3">What guides us</p>
        <h2 class="display mb-9 text-ink font-heading font-semibold text-[1.75rem]">Our Core Values</h2>
        <ul class="values-list">
            @foreach ($values as $value)
                <li class="value-pill">{{ $value }}</li>
            @endforeach
        </ul>
    </div>
</section>
