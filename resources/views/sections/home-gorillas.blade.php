{{-- Gorilla trekking feature: dark section with the gorilla video in a large frame, the mother and baby photo overlapping its corner, and the text beside it --}}
@php($gorillas = $page->section('gorillas'))
<section id="gorilla-trekking" class="gorilla-feature section-pad overflow-hidden" aria-labelledby="gorilla-heading">
    <div class="wrap grid lg:grid-cols-[1.1fr_.9fr] gap-14 lg:gap-16 items-center">
        <div class="gorilla-media">
            <div class="gorilla-video">
                @if (filled($gorillas['video']))
                    <x-bg-video class="gorilla-video-el" :src="$gorillas['video']" :poster="$gorillas['poster']" :media="$gorillas" />
                @else
                    <img class="gorilla-video-el" loading="lazy" alt="" {{ \App\Cms\WebPhoto::attributes($gorillas['poster']) }}{{ \App\Cms\Media::style($gorillas, 'poster') }}>
                @endif
                @if (filled($gorillas['video_label']))
                    <span class="gorilla-video-label">
                        <span class="gorilla-video-dot" aria-hidden="true"></span>
                        {{ $gorillas['video_label'] }}
                    </span>
                @endif
            </div>
            <figure class="gorilla-photo">
                <img loading="lazy" alt="{{ $gorillas['alt'] }}" {{ \App\Cms\WebPhoto::attributes($gorillas['image']) }}{{ \App\Cms\Media::style($gorillas, 'image') }} width="720" height="1080">
            </figure>
        </div>

        <div>
            @if (filled($gorillas['eyebrow'] ?? null))
                <p class="hero-eyebrow mb-4">{{ $gorillas['eyebrow'] }}</p>
            @endif
            <h2 id="gorilla-heading" class="display mb-5 text-white font-heading heading-size-[1.9rem] md:heading-size-[2.4rem] leading-[1.15]">{{ $gorillas['title'] }}</h2>
            <p class="mb-7 max-w-lg text-[#d6eaea] text-body leading-[1.7]">{{ $gorillas['text'] }}</p>
            <ul class="gorilla-list mb-7">
                @foreach ($page->items('gorillas', 'highlights') as $highlight)
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $highlight }}
                    </li>
                @endforeach
            </ul>
            <div class="flex flex-wrap gap-3">
                <a class="btn enquiry-link bg-gold leading-[normal] text-ink text-[1rem]" data-enquiry="trip" data-kind="Gorilla trekking" data-interest="Safaris" data-destination="Uganda" href="{{ route('contact') }}">{{ $gorillas['primary_button'] }}</a>
                <a class="btn border border-white/50 leading-[normal] text-white text-[1rem] hover:bg-white/10" href="{{ route('safaris') }}">{{ $gorillas['secondary_button'] }}</a>
            </div>
            @if (filled($gorillas['note']))
                <p class="mt-6 text-[#b9d3d1] text-[0.88rem]">{{ $gorillas['note'] }}</p>
            @endif
        </div>
    </div>
</section>
