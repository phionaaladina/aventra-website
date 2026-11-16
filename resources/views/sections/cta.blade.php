{{-- Closing call to action. Optional: $image (file in public/images) shows a photo on the right that fades into the band --}}
<section class="pb-16 lg:pb-24">
    <div class="wrap">
        <div @class(['cta-band rounded-[26px] bg-ink', 'p-8 md:p-12 grid md:grid-cols-[1fr_auto] gap-8 items-center' => ! isset($image), 'cta-band-photo' => isset($image)])>
            @isset($image)
                <img class="cta-band-img" loading="lazy" alt="" src="{{ asset('images/'.$image) }}">
            @endisset
            <div class="cta-band-text">
                <h2 class="display mb-3 leading-[normal] text-white font-heading font-semibold text-[1.6875rem]">Ready to take your next step?</h2>
                <p class="leading-[1.6] text-[#cfe1de] font-normal text-[1.0625rem] max-w-xl">Tell us what you would like to explore and Aventra will help you understand the practical next step. You can also <a class="underline text-white" href="{{ route('faqs') }}">read our FAQs</a>.</p>
            </div>
            <div class="cta-band-actions flex flex-wrap gap-3">
                <a class="btn bg-gold leading-[normal] text-ink text-[1rem]" href="{{ route('contact') }}">Contact Us</a>
                <a class="btn border border-[#4d7378] leading-[normal] text-white text-[1rem]" href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>
