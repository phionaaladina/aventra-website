{{--
    Closing call to action, from the page's "cta" section:
    - title, text: heading and paragraph; button: primary button label; interest labels the contact-form message (passed as ?interest=)
    - show_faq_link: false hides the "read our FAQs" sentence (e.g. on the FAQs page itself)
    - style "plain": dark box with no photo
    - style "photo": a light card with the image on the right fading into white, so it does not repeat the dark green footer
    - style "cover": the image fills the whole card under a dark neutral wash, with white text on top; position sets its focal point (CSS object-position); credit shows a small photo credit
--}}
@php
    $cta = $page->section('cta');
    $style = filled($cta['image'] ?? null) ? ($cta['style'] ?? 'plain') : 'plain';
    $isPlain = $style === 'plain';
    $isLightCard = $style === 'photo';
    $isCover = $style === 'cover';
    $ctaHref = filled($cta['interest'] ?? null) ? route('contact', ['interest' => $cta['interest']]) : route('contact');
    $labels = $site->section('labels');
    $showFaqLink = ($cta['show_faq_link'] ?? true) && filled($labels['faq_link']);
@endphp
<section class="pb-16 lg:pb-24">
    <div class="wrap">
        <div @class([
            'cta-band rounded-[26px]',
            'bg-teal p-8 md:p-12 grid md:grid-cols-[1fr_auto] gap-8 items-center' => $isPlain,
            'cta-band-photo' => $isLightCard,
            'cta-band-cover' => $isCover,
        ])>
            @if ($isCover)
                <img class="cta-band-cover-img" loading="lazy" alt="" {{ \App\Cms\WebPhoto::attributes($cta['image'], 'full') }}{{ \App\Cms\Media::style($cta, 'image', 'position') }}>
                @if (filled($cta['credit'] ?? null))
                    <small class="cta-band-credit">{{ $cta['credit'] }}</small>
                @endif
            @elseif ($isLightCard)
                <img class="cta-band-img" loading="lazy" alt="" {{ \App\Cms\WebPhoto::attributes($cta['image']) }}{{ \App\Cms\Media::style($cta, 'image', 'position') }}>
            @endif
            <div class="cta-band-text">
                <h2 @class(['display mb-3 leading-[normal] font-heading heading-size-[1.6875rem]', 'text-white' => ! $isLightCard, 'text-ink' => $isLightCard, 'md:heading-size-[2rem]' => $isCover])>{{ $cta['title'] }}</h2>
                <p @class(['leading-[1.6] text-body max-w-xl', 'text-[#cfe1de]' => $isPlain, 'text-muted' => $isLightCard, 'text-white' => $isCover])>
                    {{ $cta['text'] }}
                    @if ($showFaqLink)
                        {{ $labels['faq_text'] }} <a @class(['underline', 'text-white' => ! $isLightCard, 'text-teal font-semibold' => $isLightCard]) href="{{ route('faqs') }}">{{ $labels['faq_link'] }}</a>.
                    @endif
                </p>
            </div>
            <div class="cta-band-actions flex flex-wrap gap-3">
                <a class="btn bg-gold leading-[normal] text-ink text-[1rem]" href="{{ $ctaHref }}">{{ $cta['button'] }}</a>
                <a @class([
                    'btn border leading-[normal] text-[1rem]',
                    'border-white/50 text-white' => $isPlain,
                    'border-teal text-teal' => $isLightCard,
                    'cta-band-ghost border-white/70 text-white' => $isCover,
                ]) href="https://wa.me/{{ $site->section('contact')['whatsapp'] }}" target="_blank" rel="noopener noreferrer">{{ $site->section('labels')['whatsapp_button'] }}</a>
            </div>
        </div>
    </div>
</section>
