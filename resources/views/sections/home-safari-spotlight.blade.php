@php($safari = $page->section('safari'))
<section id="safari-spotlight" class="section-pad overflow-hidden">
    <div class="wrap grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        {{-- Photo collage: large photo, round inset and a floating badge --}}
        <div class="spotlight-collage">
            <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $safari['alt'] }}" {{ \App\Cms\WebPhoto::attributes($safari['image']) }} width="1280" height="853" @if (filled($safari['position'] ?? null)) style="object-position: {{ $safari['position'] }}" @endif>
            <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $safari['inset_alt'] }}" {{ \App\Cms\WebPhoto::attributes($safari['inset'], 'small') }} width="678" height="452">
            @if (filled($safari['badge_title']))
                <p class="spotlight-badge">
                    <span class="spotlight-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5.5" cy="10" r="2.2"/><circle cx="9.5" cy="5.5" r="2.2"/><circle cx="14.5" cy="5.5" r="2.2"/><circle cx="18.5" cy="10" r="2.2"/><path d="M12 11c-3 0-6 3.6-6 6.4C6 19.4 7.5 20 9 20c1.2 0 2-.6 3-.6s1.8.6 3 .6c1.5 0 3-.6 3-2.6C18 14.6 15 11 12 11z"/></svg>
                    </span>
                    <span><strong>{{ $safari['badge_title'] }}</strong><br>{{ $safari['badge_text'] }}</span>
                </p>
            @endif
        </div>

        <div>
            @if (filled($safari['eyebrow'] ?? null))
                <p class="eyebrow mb-3">{{ $safari['eyebrow'] }}</p>
            @endif
            <h2 class="display mb-5 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $safari['title'] }}</h2>
            <p class="body-copy mb-6 text-body max-w-lg">{{ $safari['text'] }}</p>
            <ul class="spotlight-list mb-8">
                @foreach ($page->items('safari', 'highlights') as $highlight)
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $highlight }}
                    </li>
                @endforeach
            </ul>
            <div class="flex flex-wrap gap-3">
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('safaris') }}">{{ $safari['primary_button'] }}</a>
                <a class="btn enquiry-link border border-[#a9c4bf] bg-white leading-[normal] text-ink font-normal text-[1rem]" data-enquiry="trip" data-kind="Wildlife safari" data-interest="Safaris" href="{{ route('contact') }}">{{ $safari['secondary_button'] }}</a>
            </div>
        </div>
    </div>

    {{-- Round animal "stickers" showing what visitors might see and where --}}
    <div class="wrap mt-14 lg:mt-20">
        @include('partials.animal-strip')
    </div>
</section>
