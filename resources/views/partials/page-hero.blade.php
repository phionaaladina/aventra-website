{{-- Inner-page banner: breadcrumb, page title and a short tagline, from the page's "hero" section (image, alt, title, eyebrow, optional position and video) --}}
@php($hero = $page->section('hero'))
<section class="page-hero">
    @if (filled($hero['video'] ?? null))
        <x-bg-video class="page-hero-img" :src="$hero['video']" :poster="$hero['image']" />
    @else
        <img class="page-hero-img" loading="eager" alt="{{ $hero['alt'] }}" src="{{ asset($hero['image']) }}" @if (filled($hero['position'] ?? null)) style="object-position: {{ $hero['position'] }}" @endif>
    @endif
    {{-- The photo shows in full (no wash); the text sits on a solid teal panel so it stays readable on any photo --}}
    <div class="wrap page-hero-content">
        <div class="page-hero-panel">
            <nav aria-label="Breadcrumb" class="page-hero-crumbs">
                <a href="{{ route('home') }}">Home</a>
                <span aria-hidden="true">/</span>
                <span aria-current="page">{{ $hero['title'] }}</span>
            </nav>
            <h1 class="display mb-3 text-white font-heading font-semibold text-[2.25rem] md:text-[2.75rem]">{{ $hero['title'] }}</h1>
            @if (filled($hero['eyebrow']))
                <p class="page-hero-tagline">{{ $hero['eyebrow'] }}</p>
            @endif
        </div>
    </div>
</section>
