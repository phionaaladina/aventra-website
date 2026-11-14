<section id="about" class="section-pad">
    <div class="wrap">
        <div class="grid lg:grid-cols-2 gap-10 items-center mb-10">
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
        <div class="grid md:grid-cols-2 gap-5">
            <article class="soft-panel p-7 bg-sun">
                <h3 class="display mb-3 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Our Vision</h3>
                <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">To be the world’s most trusted agency empowering individuals to achieve global success through education, travel, and career opportunities. We envision a world without borders, where talent and ambition are supported with the right guidance to study, work, and grow internationally.</p>
            </article>
            <article class="soft-panel p-7 bg-sun">
                <h3 class="display mb-3 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Our Mission</h3>
                <p class="body-copy leading-[normal] text-muted font-normal text-[1rem]">To provide transparent, reliable, and affordable guidance that connects people worldwide to quality education, secure visas, and international career opportunities. We partner with leading institutions and universities to deliver personalized support. From first consultation to arrival abroad, we are committed to integrity, excellence, and your success.</p>
            </article>
        </div>
        <article class="card welcome-card p-7 md:p-10 mt-5">
            <h3 class="display mb-4 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">A welcome from Aventra</h3>
            <p class="body-copy mb-3 leading-[normal] text-muted font-normal text-[1rem]">At Aventra International Agency, we exist for one reason and that is to help you achieve your dreams beyond borders.</p>
            <p class="body-copy mb-3 leading-[normal] text-muted font-normal text-[1rem]">We understand how overwhelming it can be to study, work, or travel abroad. That is why our team is committed to giving you honest guidance, step by step support, and real opportunities in destinations around the world.</p>
            <p class="body-copy mb-3 leading-[normal] text-muted font-normal text-[1rem]">Whether you are a student, a professional, or a traveler, your success is our priority. Thank you for trusting Aventra to be part of your journey.</p>
            <p class="leading-[normal] text-ink font-bold text-[1rem]">Let’s build your future together.</p>
        </article>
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
