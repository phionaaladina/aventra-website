{{-- Split call to action: text on a light mist panel (contrasts with the dark footer below), with the full traveller photo beside it so nothing is cropped away --}}
@php($banner = $page->section('banner'))
<section class="cta-split" aria-labelledby="photo-banner-heading">
    <div class="cta-split-content">
        <p class="hero-eyebrow cta-split-eyebrow mb-4">{{ $banner['eyebrow'] }}</p>
        <h2 id="photo-banner-heading" class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2.25rem]">{{ $banner['title'] }}</h2>
        <p class="mb-8 max-w-[520px] leading-[1.65] text-muted text-body">{{ $banner['text'] }}</p>
        <div class="flex flex-wrap gap-3">
            <a class="btn bg-teal leading-[normal] text-white text-[1rem]" href="{{ route('contact') }}">{{ $banner['button'] }}</a>
            <a class="btn cta-split-btn-outline leading-[normal] text-ink text-[1rem]" href="https://wa.me/{{ $site->section('contact')['whatsapp'] }}" target="_blank" rel="noopener noreferrer">{{ $banner['whatsapp_button'] }}</a>
        </div>
    </div>
    <div class="cta-split-media">
        <img class="cta-split-img object-[55%_32%]" {{ \App\Cms\WebPhoto::attributes($banner['image']) }}{{ \App\Cms\Media::style($banner, 'image') }} alt="{{ $banner['alt'] }}" loading="lazy" decoding="async" width="1067" height="1600">
    </div>
</section>
