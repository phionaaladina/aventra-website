{{-- Inner-page banner: page title and a short tagline, from the page's "hero" section (image, alt, title, eyebrow, optional position and video) --}}
@php($hero = $page->section('hero'))
<section @class(['page-hero', 'is-dark-text' => ($hero['text'] ?? 'light') === 'dark'])>
    @if (filled($hero['video'] ?? null))
        <x-bg-video class="page-hero-img" :src="$hero['video']" :poster="$hero['image']" :media="$hero" media-key="image" legacy-position="position" eager />
    @else
        <img class="page-hero-img" loading="eager" fetchpriority="high" alt="{{ $hero['alt'] }}" {{ \App\Cms\WebPhoto::attributes($hero['image'], 'full') }}{{ \App\Cms\Media::style($hero, 'image', 'position') }}>
    @endif
    {{-- The photo shows in full (no wash or panel); the title has a thin, sharp edge that makes it look raised --}}
    <div class="wrap page-hero-content">
        <div class="page-hero-panel">
            <h1 class="display mb-3 text-white font-heading font-semibold text-[2.25rem] md:text-[2.75rem]">{{ $hero['title'] }}</h1>
            @if (filled($hero['eyebrow']))
                <p class="page-hero-tagline">{{ $hero['eyebrow'] }}</p>
            @endif
        </div>
    </div>
</section>
