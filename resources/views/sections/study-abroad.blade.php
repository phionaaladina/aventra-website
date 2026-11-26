@php
    $study = $page->section('study');
    $scholarships = $page->section('scholarships');
@endphp
<section id="study-programmes" class="section-pad overflow-hidden">
    <div class="wrap">
        <article id="study" class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <div class="order-2 lg:order-1">
                <p class="eyebrow mb-3">{{ $study['eyebrow'] }}</p>
                <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem] md:text-[2.25rem]">{{ $study['title'] }}</h2>
                <p class="body-copy mb-6 text-[1.0625rem] max-w-lg">{{ $study['text'] }}</p>
                <ul class="spotlight-list mb-6">
                    @foreach ($page->items('study', 'support') as $item)
                        <li>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                            {{ $item }}
                        </li>
                    @endforeach
                </ul>
                @if (filled($study['note']))
                    <p class="body-copy mb-7 text-[0.95rem]">{{ $study['note'] }}</p>
                @endif
                <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="Study Abroad" href="{{ route('contact') }}">{{ $study['button'] }}</a>
            </div>

            <div class="spotlight-collage is-mirrored order-1 lg:order-2">
                <img class="spotlight-main" loading="eager" alt="{{ $study['alt'] }}" src="{{ asset($study['image']) }}">
                <img class="spotlight-inset" loading="eager" alt="{{ $study['inset_alt'] }}" src="{{ asset($study['inset']) }}">
                @if (filled($study['badge_title']))
                    <p class="spotlight-badge">
                        <span class="spotlight-badge-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21.42 10.92a1 1 0 0 0-.02-1.84l-8.57-3.9a2 2 0 0 0-1.66 0l-8.57 3.9a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/></svg>
                        </span>
                        <span><strong>{{ $study['badge_title'] }}</strong><br>{{ $study['badge_text'] }}</span>
                    </p>
                @endif
            </div>
        </article>
    </div>
</section>

<section id="scholarships-ielts" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">{{ $scholarships['eyebrow'] }}</p>
            <h2 class="display text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">{{ $scholarships['title'] }}</h2>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <article id="china-scholarships" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="{{ $scholarships['china_alt'] }}" src="{{ asset($scholarships['china_image']) }}">
                    @if (filled($scholarships['china_badge']))
                        <span class="feature-badge">{{ $scholarships['china_badge'] }}</span>
                    @endif
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">{{ $scholarships['china_title'] }}</h3>
                    <p class="body-copy mb-6 flex-1 text-[1rem]">{{ $scholarships['china_text'] }}</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="China Scholarships" data-destination="China" href="{{ route('contact') }}">{{ $scholarships['china_button'] }}</a>
                </div>
            </article>

            <article id="uk-scholarships" class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="{{ $scholarships['uk_alt'] }}" src="{{ asset($scholarships['uk_image']) }}">
                    @if (filled($scholarships['uk_badge']))
                        <span class="feature-badge">{{ $scholarships['uk_badge'] }}</span>
                    @endif
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">{{ $scholarships['uk_title'] }}</h3>
                    <p class="body-copy mb-6 flex-1 text-[1rem]">{{ $scholarships['uk_text'] }}</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="UK Partial Scholarships" data-destination="United Kingdom" href="{{ route('contact') }}">{{ $scholarships['uk_button'] }}</a>
                </div>
            </article>

            <article id="ielts"class="card feature-card flex flex-col">
                <div class="feature-card-media">
                    <img class="card-img" loading="lazy" alt="{{ $scholarships['ielts_alt'] }}" src="{{ asset($scholarships['ielts_image']) }}">
                    @if (filled($scholarships['ielts_badge']))
                        <span class="feature-badge">{{ $scholarships['ielts_badge'] }}</span>
                    @endif
                </div>
                <div class="p-7 md:p-8 flex flex-col flex-1">
                    <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.4rem]">{{ $scholarships['ielts_title'] }}</h3>
                    <ul class="skill-chips mb-4" aria-label="IELTS skills covered">
                        @foreach ($page->items('scholarships', 'ielts_skills') as $skill)
                            <li>{{ $skill }}</li>
                        @endforeach
                    </ul>
                    <p class="body-copy mb-6 flex-1 text-[1rem]">{{ $scholarships['ielts_text'] }}</p>
                    <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="IELTS" href="{{ route('contact') }}">{{ $scholarships['ielts_button'] }}</a>
                </div>
            </article>
        </div>
    </div>
</section>
