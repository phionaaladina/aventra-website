<section id="about" class="section-pad">
    <div class="wrap">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
            <div class="image-frame h-[340px] lg:h-[510px]">
                <img class="object-[center_25%]" loading="eager" alt="Smiling Aventra travel agent at his desk handing over an air ticket" src="{{ asset('images/airticket2-large.jpg') }}">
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

@php
    $welcomePoints = [
        ['Honest guidance', '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>'],
        ['Step-by-step support', '<path d="M9 18h6"/><path d="M10 22h4"/><path d="M15.09 14c.18-.98.65-1.74 1.41-2.5A4.65 4.65 0 0 0 18 8 6 6 0 0 0 6 8c0 1 .23 2.23 1.5 3.5A4.61 4.61 0 0 1 8.91 14"/>'],
        ['Real opportunities worldwide', '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>'],
    ];
@endphp
{{-- Welcome note: text sits on the open sky of the photo on wide screens; on phones the photo sits above the text --}}
<section class="welcome-hero" aria-labelledby="welcome-heading">
    <img class="welcome-hero-img" loading="lazy" alt="" src="{{ asset('images/travel.jpg') }}">
    <div class="wrap welcome-hero-content">
        <div class="welcome-hero-text">
            <p class="eyebrow mb-3">A welcome from Aventra</p>
            <h2 id="welcome-heading" class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2.25rem] leading-[1.2]">Your dreams, beyond borders.</h2>
            <p class="body-copy mb-6 text-[1.0625rem]">Studying, working or travelling abroad can feel overwhelming. We make every step clearer, whether you are a student, a professional or a traveller.</p>
            <ul class="welcome-points mb-7">
                @foreach ($welcomePoints as [$label, $icon])
                    <li>
                        <span class="welcome-point-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $icon !!}</svg></span>
                        {{ $label }}
                    </li>
                @endforeach
            </ul>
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
