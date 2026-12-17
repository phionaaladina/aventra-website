@php
    $about = $page->section('about');
    $welcome = $page->section('welcome');
    $values = $page->section('values');
@endphp
@if ($page->shows('about'))
<section id="about" class="section-pad">
    <div class="wrap">
        <div class="grid lg:grid-cols-2 gap-10 items-center">
            <div class="image-frame h-[340px] lg:h-[510px]">
                <img class="object-[center_25%]" loading="eager" alt="{{ $about['alt'] }}" {{ \App\Cms\WebPhoto::attributes($about['image']) }}{{ \App\Cms\Media::style($about, 'image') }}>
            </div>
            <div>
                @if (filled($about['eyebrow'] ?? null))
                    <p class="eyebrow mb-3">{{ $about['eyebrow'] }}</p>
                @endif
                <h2 class="display mb-5 text-ink font-heading heading-size-[1.75rem]">{{ $about['title'] }}</h2>
                @foreach ($page->items('about', 'paragraphs') as $paragraph)
                    <p @class(['body-copy text-body', 'mb-4' => ! $loop->last, 'mb-7' => $loop->last])>{{ $paragraph }}</p>
                @endforeach
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('contact') }}">{{ $about['button'] }}</a>
            </div>
        </div>
    </div>
</section>
@endif

{{-- Welcome note: text sits on the open sky of the photo on wide screens; on phones the photo sits above the text --}}
@if ($page->shows('welcome'))
<section class="welcome-hero" aria-labelledby="welcome-heading">
    <img class="welcome-hero-img" loading="lazy" alt="" {{ \App\Cms\WebPhoto::attributes($welcome['image'], 'full') }}{{ \App\Cms\Media::style($welcome, 'image') }}>
    <div class="wrap welcome-hero-content">
        <div class="welcome-hero-text">
            @if (filled($welcome['eyebrow'] ?? null))
                <p class="eyebrow mb-3">{{ $welcome['eyebrow'] }}</p>
            @endif
            <h2 id="welcome-heading" class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2.25rem] leading-[1.2]">{{ $welcome['title'] }}</h2>
            <p class="body-copy mb-6 text-body">{{ $welcome['text'] }}</p>
            <ul class="welcome-points mb-7">
                @foreach ($page->items('welcome', 'points') as $point)
                    <li>
                        <span class="welcome-point-icon"><svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! \App\Cms\Icons::svg($point['icon'] ?? null) !!}</svg></span>
                        {{ $point['label'] }}
                    </li>
                @endforeach
            </ul>
            @if (filled($welcome['signoff']))
                <p class="welcome-signoff">{{ $welcome['signoff'] }}</p>
            @endif
        </div>
    </div>
</section>
@endif

@if ($page->shows('values'))
<section id="values" class="section-pad bg-mist">
    <div class="wrap text-center">
        @if (filled($values['eyebrow'] ?? null))
            <p class="eyebrow mb-3">{{ $values['eyebrow'] }}</p>
        @endif
        <h2 class="display mb-9 text-ink font-heading heading-size-[1.75rem]">{{ $values['title'] }}</h2>
        <ul class="values-list">
            @foreach ($page->items('values', 'items') as $value)
                <li class="value-pill">{{ $value }}</li>
            @endforeach
        </ul>
    </div>
</section>
@endif
