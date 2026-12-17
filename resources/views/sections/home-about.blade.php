<section id="about-aventra" class="section-pad">
    <div class="wrap grid lg:grid-cols-2 gap-10 lg:gap-14 items-center">
        <div class="image-frame h-[300px] lg:h-[420px]">
            <img loading="lazy" alt="Aventra consultant shaking hands with a client" {{ \App\Cms\WebPhoto::attributes('images/professionals-discussing-plans-in-a-modern-office.jpg') }}>
        </div>
        <div>
            <h2 class="display mb-5 text-ink font-heading heading-size-[1.75rem]">About Us</h2>
            <p class="body-copy mb-4 text-body">Aventra International Agency Ltd is a Uganda-based international travel and tourism agency serving individuals, families, groups and organisations.</p>
            <p class="body-copy mb-7 text-body">Our approach combines personalised guidance, transparency and dependable support across travel, education and career enquiries.</p>
            <div class="flex flex-wrap gap-3">
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('contact') }}">Talk to Aventra</a>
                <a class="btn border border-[#a9c4bf] bg-white leading-[normal] text-ink font-normal text-[1rem]" href="{{ route('about') }}">More About Us</a>
            </div>
        </div>
    </div>
</section>
