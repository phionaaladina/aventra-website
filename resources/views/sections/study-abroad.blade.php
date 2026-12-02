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
                <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $study['alt'] }}" src="{{ asset($study['image']) }}"{{ \App\Cms\Media::style($study, 'image') }}>
                <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $study['inset_alt'] }}" src="{{ asset($study['inset']) }}"{{ \App\Cms\Media::style($study, 'inset') }}>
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

{{-- Scholarships: the China and UK cards side by side (country name over the photo, fact tags, short text), then the IELTS panel across the full width --}}
@php
    $scholarshipCards = [
        'china' => ['anchor' => 'china-scholarships', 'interest' => 'China Scholarships', 'destination' => 'China'],
        'uk' => ['anchor' => 'uk-scholarships', 'interest' => 'UK Partial Scholarships', 'destination' => 'United Kingdom'],
    ];
    $skillIcons = [
        'listening' => '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
        'reading' => '<path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>',
        'writing' => '<path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L7 19l-4 1 1-4Z"/>',
        'speaking' => '<path d="M12 2a3 3 0 0 0-3 3v7a3 3 0 0 0 6 0V5a3 3 0 0 0-3-3Z"/><path d="M19 10v2a7 7 0 0 1-14 0v-2"/><path d="M12 19v3"/>',
    ];
    $defaultSkillIcon = '<path d="M20 6 9 17l-5-5"/>';
@endphp
<section id="scholarships-ielts" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">{{ $scholarships['eyebrow'] }}</p>
            <h2 class="display mb-4 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">{{ $scholarships['title'] }}</h2>
            @if (filled($scholarships['intro'] ?? null))
                <p class="body-copy text-[1.0625rem]">{{ $scholarships['intro'] }}</p>
            @endif
        </div>

        <div class="grid md:grid-cols-2 gap-6">
            @foreach ($scholarshipCards as $key => $card)
                <article id="{{ $card['anchor'] }}" class="scholar-card">
                    <div class="scholar-media">
                        <img loading="lazy" alt="{{ $scholarships["{$key}_alt"] }}" src="{{ asset($scholarships["{$key}_image"]) }}"{{ \App\Cms\Media::style($scholarships, "{$key}_image") }}>
                        @if (filled($scholarships["{$key}_badge"] ?? null))
                            <span class="scholar-badge"><span class="scholar-badge-dot" aria-hidden="true"></span>{{ $scholarships["{$key}_badge"] }}</span>
                        @endif
                        @if (filled($scholarships["{$key}_country"] ?? null))
                            <p class="scholar-country"><span>Study in</span>{{ $scholarships["{$key}_country"] }}</p>
                        @endif
                    </div>
                    <div class="scholar-body">
                        <h3 class="display text-ink font-heading font-semibold text-[1.35rem]">{{ $scholarships["{$key}_title"] }}</h3>
                        @if ($facts = $page->items('scholarships', "{$key}_facts"))
                            <ul class="scholar-facts">
                                @foreach ($facts as $fact)
                                    <li>
                                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                        {{ $fact }}
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                        {{-- An empty line in the text starts a new paragraph --}}
                        <div class="flex-1">
                            @foreach (preg_split('/\R\s*\R/',trim((string) $scholarships["{$key}_text"])) as $paragraph)
                                <p class="body-copy mb-3 text-[1rem]">{{ $paragraph }}</p>
                            @endforeach
                        </div>
                        <a class="btn enquiry-link self-start bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="study" data-interest="{{ $card['interest'] }}" data-destination="{{ $card['destination'] }}" href="{{ route('contact') }}">{{ $scholarships["{$key}_button"] }}</a>
                    </div>
                </article>
            @endforeach
        </div>
        @if (filled($scholarships['scholarships_note'] ?? null))
            <p class="body-copy mt-5 text-[0.88rem]">{{ $scholarships['scholarships_note'] }}</p>
        @endif

        <article id="ielts" class="ielts-panel mt-12">
            <div class="ielts-media">
                <img loading="lazy" alt="{{ $scholarships['ielts_alt'] }}" src="{{ asset($scholarships['ielts_image']) }}"{{ \App\Cms\Media::style($scholarships, 'ielts_image') }}>
                @if (filled($scholarships['ielts_badge']))
                    <span class="feature-badge">{{ $scholarships['ielts_badge'] }}</span>
                @endif
            </div>
            <div class="ielts-body">
                @if (filled($scholarships['ielts_eyebrow'] ?? null))
                    <p class="eyebrow mb-2">{{ $scholarships['ielts_eyebrow'] }}</p>
                @endif
                <h3 class="display mb-3 text-ink font-heading font-semibold text-[1.5rem] md:text-[1.75rem]">{{ $scholarships['ielts_title'] }}</h3>
                <p class="body-copy mb-6 text-[1rem]">{{ $scholarships['ielts_text'] }}</p>

                <ul class="ielts-skills mb-6" aria-label="IELTS skills covered">
                    @foreach ($page->items('scholarships', 'ielts_skills') as $skill)
                        <li>
                            <span class="ielts-skill-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $skillIcons[strtolower(trim($skill))] ?? $defaultSkillIcon !!}</svg>
                            </span>
                            {{ $skill }}
                        </li>
                    @endforeach
                </ul>

                @if ($points = $page->items('scholarships', 'ielts_points'))
                    <ul class="ielts-points mb-7">
                        @foreach ($points as $point)
                            <li>
                                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="general" data-interest="IELTS" href="{{ route('contact') }}">{{ $scholarships['ielts_button'] }}</a>
                @if (filled($scholarships['ielts_note'] ?? null))
                    <p class="body-copy mt-5 text-[0.85rem]">{{ $scholarships['ielts_note'] }}</p>
                @endif
            </div>
        </article>
    </div>
</section>
