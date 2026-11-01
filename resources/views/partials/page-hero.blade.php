{{-- Inner-page banner. Expects: $image, $alt, $title, $text; optional $eyebrow --}}
<section class="page-hero">
    <img class="page-hero-img" loading="eager" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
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
