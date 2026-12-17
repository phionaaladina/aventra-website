@php
    $internships = $page->section('internships');
@endphp
<section id="work-programmes" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-8">
            <h2 class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $internships['title'] }}</h2>
            @if (filled($internships['intro']))
                <p class="body-copy text-body">{{ $internships['intro'] }}</p>
            @endif
        </div>

        {{-- Each internship is a wide photo with a white panel overlapping its edge; rows alternate sides --}}
        <div class="intern-rows">
            @php($hasSwap = filled($internships['hospitality_swap']))
            <article id="hospitality" class="intern-row">
                <div class="intern-media" @if ($hasSwap) data-img-swap @endif>
                    <img loading="lazy" alt="{{ $internships['hospitality_alt'] }}" {{ \App\Cms\WebPhoto::attributes($internships['hospitality_image']) }}{{ \App\Cms\Media::style($internships, 'hospitality_image') }}>
                    @if ($hasSwap)
                        <img class="img-swap-alt" loading="lazy" alt="{{ $internships['hospitality_swap_alt'] }}" {{ \App\Cms\WebPhoto::attributes($internships['hospitality_swap']) }}{{ \App\Cms\Media::style($internships, 'hospitality_swap') }}>
                    @endif
                </div>
                <div class="intern-panel">
                    <h3 class="display mb-2 text-ink font-heading heading-size-[1.5rem]">{{ $internships['hospitality_title'] }}</h3>
                    <p class="body-copy mb-5 text-body">{{ $internships['hospitality_text'] }}</p>
                    <a class="btn bg-teal leading-[normal] text-white font-normal text-[0.95rem]" href="{{ route('internships') }}">{{ $internships['hospitality_button'] }}</a>
                </div>
            </article>
        </div>
        @if (filled($internships['note']))
            <p class="body-copy mt-8 text-[0.88rem]">{{ $internships['note'] }}</p>
        @endif
    </div>
</section>
