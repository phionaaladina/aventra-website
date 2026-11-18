{{--
    Closing call to action. Optional wording (defaults to the general message):
    - $title, $text: heading and paragraph for the page
    - $button: primary button label; $interest labels the contact-form message (passed as ?interest=)
    - $faqLink: false hides the "read our FAQs" sentence (e.g. on the FAQs page itself)
    Optional photo (files in public/images):
    - $image: a light card with the photo on the right fading into white, so it does not repeat the dark green footer
    - $background: the photo fills the whole card under a dark neutral wash, with white text on top; $position sets its focal point (CSS object-position); $credit shows a small photo credit (for licences that require attribution)
--}}
@php
    $isLightCard = isset($image) && ! isset($background);
    $isPlain = ! isset($image) && ! isset($background);
    $ctaTitle = $title ?? 'Ready to take your next step?';
    $ctaText = $text ?? 'Tell us what you would like to explore and Aventra will help you understand the practical next step.';
    $ctaButton = $button ?? 'Contact Us';
    $ctaHref = isset($interest) ? route('contact', ['interest' => $interest]) : route('contact');
    $showFaqLink = $faqLink ?? true;
@endphp
<section class="pb-16 lg:pb-24">
    <div class="wrap">
        <div @class([
            'cta-band rounded-[26px]',
            'bg-ink p-8 md:p-12 grid md:grid-cols-[1fr_auto] gap-8 items-center' => $isPlain,
            'cta-band-photo' => $isLightCard,
            'cta-band-cover' => isset($background),
        ])>
            @isset($background)
                <img class="cta-band-cover-img" loading="lazy" alt="" src="{{ asset('images/'.$background) }}" @isset($position) style="object-position: {{ $position }}" @endisset>
                @isset($credit)
                    <small class="cta-band-credit">{{ $credit }}</small>
                @endisset
            @elseif ($isLightCard)
                <img class="cta-band-img" loading="lazy" alt="" src="{{ asset('images/'.$image) }}">
            @endisset
            <div class="cta-band-text">
                <h2 @class(['display mb-3 leading-[normal] font-heading font-semibold text-[1.6875rem]', 'text-white' => ! $isLightCard, 'text-ink' => $isLightCard, 'md:text-[2rem]' => isset($background)])>{{ $ctaTitle }}</h2>
                <p @class(['leading-[1.6] font-normal text-[1.0625rem] max-w-xl', 'text-[#cfe1de]' => $isPlain, 'text-muted' => $isLightCard, 'text-white' => isset($background)])>
                    {{ $ctaText }}
                    @if ($showFaqLink)
                        You can also <a @class(['underline', 'text-white' => ! $isLightCard, 'text-teal font-semibold' => $isLightCard]) href="{{ route('faqs') }}">read our FAQs</a>.
                    @endif
                </p>
            </div>
            <div class="cta-band-actions flex flex-wrap gap-3">
                <a class="btn bg-gold leading-[normal] text-ink text-[1rem]" href="{{ $ctaHref }}">{{ $ctaButton }}</a>
                <a @class([
                    'btn border leading-[normal] text-[1rem]',
                    'border-white/50 text-white' => $isPlain,
                    'border-teal text-teal' => $isLightCard,
                    'cta-band-ghost border-white/70 text-white' => isset($background),
                ]) href="https://wa.me/256786306670" target="_blank" rel="noopener noreferrer">WhatsApp Us</a>
            </div>
        </div>
    </div>
</section>
