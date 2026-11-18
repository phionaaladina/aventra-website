{{-- Inner-page banner: breadcrumb, page title and a short tagline. Expects: $image, $alt, $title; optional $eyebrow (tagline shown under the title), $position (CSS object-position focal point, e.g. '60% 30%'), and $video (file in public/videos, with $image as its poster) --}}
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
        <h1 class="display mb-3 text-white font-heading font-semibold text-[2.25rem] md:text-[2.75rem]">{{ $title }}</h1>
        @isset($eyebrow)
            <p class="page-hero-tagline">{{ $eyebrow }}</p>
        @endisset
    </div>
</section>
