@php($programmes = $page->section('programmes'))
<section id="study-abroad-programmes" class="section-pad overflow-hidden">
    <div class="wrap grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        <div class="order-2 lg:order-1">
            <p class="eyebrow mb-3">{{ $programmes['eyebrow'] }}</p>
            <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">{{ $programmes['title'] }}</h2>
            <p class="body-copy mb-7 text-[1rem] max-w-lg">{{ $programmes['text'] }}</p>
            <div class="grid sm:grid-cols-2 gap-3 mb-8">
                @foreach ($page->items('programmes', 'items') as $programme)
                    <a class="programme-tile" href="{{ \App\Cms\Links::url($programme['link'] ?? null) }}">
                        <span class="programme-tile-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! \App\Cms\Icons::svg($programme['icon'] ?? null) !!}</svg>
                        </span>
                        <span>
                            <strong class="programme-tile-title">{{ $programme['title'] }}</strong>
                            <span class="programme-tile-text">{{ $programme['text'] ?? '' }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
            <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('study-abroad') }}">{{ $programmes['button'] }}</a>
        </div>

        {{-- Photo collage, mirrored from the safari spotlight: round inset bottom-left, badge on the right --}}
        <div class="spotlight-collage is-mirrored order-1 lg:order-2">
            <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $programmes['alt'] }}" src="{{ asset($programmes['image']) }}"{{ \App\Cms\Media::style($programmes, 'image') }}>
            <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $programmes['inset_alt'] }}" src="{{ asset($programmes['inset']) }}"{{ \App\Cms\Media::style($programmes, 'inset') }}>
            @if (filled($programmes['badge_title']))
                <p class="spotlight-badge">
                    <span class="spotlight-badge-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>
                    </span>
                    <span><strong>{{ $programmes['badge_title'] }}</strong><br>{{ $programmes['badge_text'] }}</span>
                </p>
            @endif
        </div>
    </div>
</section>
