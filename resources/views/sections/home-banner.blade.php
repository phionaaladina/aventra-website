{{-- Split call to action: text on a light mist panel (contrasts with the dark footer below), with the full traveller photo beside it so nothing is cropped away --}}
<section class="cta-split" aria-labelledby="photo-banner-heading">
    <div class="cta-split-content">
        <p class="hero-eyebrow cta-split-eyebrow mb-4">Uganda and beyond</p>
        <h2 id="photo-banner-heading" class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2.25rem]">Ready to plan your next journey?</h2>
        <p class="mb-8 max-w-[520px] leading-[1.65] text-muted text-[1.0625rem]">Gorilla trekking, game drives, island escapes and flights worldwide, planned around you.</p>
        <div class="flex flex-wrap gap-3">
            <a class="btn bg-teal leading-[normal] text-white hover:bg-[#127a82] text-[1rem]" href="{{ route('contact') }}">Talk to Aventra</a>
            <a class="btn cta-split-btn-outline leading-[normal] text-ink text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
        </div>
    </div>
    <div class="cta-split-media">
        <img class="cta-split-img object-[55%_32%]" src="{{ asset('images/man-web.jpg') }}" alt="A smiling traveller with a backpack giving a peace sign on a city bridge" loading="lazy" decoding="async" width="1067" height="1600">
    </div>
</section>
