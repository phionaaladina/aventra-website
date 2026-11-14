<section id="contact" class="section-pad">
    <div class="wrap grid lg:grid-cols-[.8fr_1.2fr] gap-10">
        <div>
            <h2 class="display mb-6 leading-[normal] text-ink font-heading font-semibold text-[1.5625rem]">Get in touch</h2>
            <address class="not-italic space-y-3">
                <p class="leading-[normal] text-ink font-normal text-[1.0625rem]">Aventra International Agency Ltd</p>
                <p class="leading-[normal] text-muted font-normal text-[1rem]">Ntinda, Kampala, Uganda</p>
                <a class="block underline leading-[normal] text-ink font-normal text-[1rem]" href="tel:+256786306670">Phone: +256 786 306 670</a>
                @foreach (config('navigation.emails') as $email => $label)
                    <p class="leading-[normal] text-[1rem]">
                        <span class="text-muted">{{ $label }}:</span>
                        <a class="underline text-ink" href="mailto:{{ $email }}">{{ $email }}</a>
                    </p>
                @endforeach
                <a class="block underline leading-[normal] text-ink font-normal text-[1rem]" href="https://www.aventraug.com" target="_blank" rel="noopener noreferrer">Website: www.aventraug.com</a>
            </address>
            <a class="btn mt-6 bg-teal leading-[normal] text-white font-normal text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">Enquire on WhatsApp</a>
            <h3 class="mt-10 mb-3 leading-[normal] text-ink font-normal text-[1.1875rem]">Follow Aventra</h3>
            @include('partials.socials')
            <p class="body-copy mt-3 leading-[normal] text-muted font-normal text-[1rem]">Follow Aventra on Instagram, Facebook, TikTok, LinkedIn and X for updates.</p>
        </div>
        <div class="card p-6 md:p-9">
            <h3 class="display mb-6 leading-[normal] text-ink font-heading font-semibold text-[1.1875rem]">Send an enquiry</h3>
            @include('partials.forms.general', ['prefix' => 'contact'])
        </div>
    </div>
</section>
