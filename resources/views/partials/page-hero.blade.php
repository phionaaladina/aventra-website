{{-- Inner-page banner. Expects: $image, $alt, $title, $text; optional $eyebrow, $position (CSS object-position focal point, e.g. '60% 30%'), and $video (file in public/videos, with $image as its poster) --}}
<section class="page-hero">
    @isset($video)
        <x-bg-video class="page-hero-img" :src="$video" :poster="$image" />
    @else
        <img class="page-hero-img" loading="eager" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}" @isset($position) style="object-position: {{ $position }}" @endisset>
    @endisset
    <div class="wrap page-hero-content">
        <nav aria-label="Breadcrumb" class="page-hero-crumbs">
            <a href="{{ route('home') }}">Home</a>
            <span aria-hidden="true">/</span>
            <span aria-current="page">{{ $title }}</span>
        </nav>
        @isset($eyebrow)
            <p class="eyebrow mb-3 text-gold">{{ $eyebrow }}</p>
        @endisset
        <h1 class="display mb-4 text-white font-heading font-semibold text-[2.25rem] md:text-[2.75rem]">{{ $title }}</h1>
        <p class="max-w-2xl leading-[1.6] text-[#dcebe8] text-[1.0625rem]">{{ $text }}</p>
    </div>
</section>
