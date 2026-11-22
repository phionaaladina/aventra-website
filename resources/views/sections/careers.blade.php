@php
    $internships = $page->section('internships');
    $careers = $page->section('careers');
@endphp
<section id="work-programmes" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-8">
            <p class="eyebrow mb-3">{{ $internships['eyebrow'] }}</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">{{ $internships['title'] }}</h2>
            @if (filled($internships['intro']))
                <p class="body-copy text-[1.0625rem]">{{ $internships['intro'] }}</p>
            @endif
        </div>

        {{-- Each internship is a wide photo with a white panel overlapping its edge; the second row is mirrored --}}
        <div class="intern-rows">
            @php($hasSwap = filled($internships['hospitality_swap']))
            <article id="hospitality" class="intern-row">
                <div class="intern-media" @if ($hasSwap) data-img-swap @endif>
                    <img loading="lazy" alt="{{ $internships['hospitality_alt'] }}" src="{{ asset($internships['hospitality_image']) }}">
                    @if ($hasSwap)
                        <img class="img-swap-alt" loading="lazy" alt="{{ $internships['hospitality_swap_alt'] }}" src="{{ asset($internships['hospitality_swap']) }}">
                    @endif
                    @if (filled($internships['hospitality_badge']))
                        <span class="feature-badge">{{ $internships['hospitality_badge'] }}</span>
                    @endif
                </div>
                <div class="intern-panel">
                    <span class="intern-number" aria-hidden="true">01</span>
                    <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.35rem]">{{ $internships['hospitality_title'] }}</h3>
                    <p class="body-copy mb-5 text-[0.95rem]">{{ $internships['hospitality_text'] }}</p>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="general" data-interest="Hospitality Internships" href="{{ route('contact') }}">{{ $internships['hospitality_button'] }}</a>
                </div>
            </article>

            <article id="agriculture" class="intern-row is-flipped">
                <div class="intern-media">
                    <img loading="lazy" alt="{{ $internships['agriculture_alt'] }}" src="{{ asset($internships['agriculture_image']) }}">
                    @if (filled($internships['agriculture_badge']))
                        <span class="feature-badge">{{ $internships['agriculture_badge'] }}</span>
                    @endif
                </div>
                <div class="intern-panel">
                    <span class="intern-number" aria-hidden="true">02</span>
                    <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.35rem]">{{ $internships['agriculture_title'] }}</h3>
                    <p class="body-copy mb-3 text-[0.95rem]">{{ $internships['agriculture_text'] }}</p>
                    <ul class="internship-facts mb-5">
                        @foreach ($page->items('internships', 'agriculture_facts') as $fact)
                            <li>{{ $fact }}</li>
                        @endforeach
                    </ul>
                    <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[0.95rem]" data-enquiry="general" data-interest="Agriculture Paid Internships" href="{{ route('contact') }}">{{ $internships['agriculture_button'] }}</a>
                </div>
            </article>
        </div>
        @if (filled($internships['note']))
            <p class="body-copy mt-8 text-[0.88rem]">{{ $internships['note'] }}</p>
        @endif
    </div>
</section>

<section id="careers" class="section-pad bg-mist" aria-labelledby="career-heading">
    <div class="wrap grid lg:grid-cols-[1fr_.8fr] gap-10 lg:gap-14 items-center">
        <div>
            <p class="eyebrow mb-3">{{ $careers['eyebrow'] }}</p>
            <h2 id="career-heading" class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">{{ $careers['title'] }}</h2>
            <p class="body-copy mb-4 text-[1.0625rem]">{{ $careers['text'] }}</p>
            @if (filled($careers['note']))
                <p class="body-copy mb-7 text-[1rem]">{{ $careers['note'] }}</p>
            @endif
            <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="International Career Opportunities" href="{{ route('contact') }}">{{ $careers['button'] }}</a>
        </div>
        <div class="image-frame h-72 lg:h-[380px]">
            <img loading="lazy" alt="{{ $careers['alt'] }}" src="{{ asset($careers['image']) }}">
        </div>
    </div>
</section>
