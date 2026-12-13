@php
    $holidays = $page->section('holidays');
    $explore = $page->section('explore');
    $cultural = $page->section('cultural');
@endphp
@if ($page->shows('holidays'))
<section id="packages" class="section-pad">
    <div class="wrap">
        <div id="holidays" class="max-w-3xl mb-10">
            @if (filled($holidays['eyebrow']))
                <p class="eyebrow mb-3">{{ $holidays['eyebrow'] }}</p>
            @endif
            <h2 class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $holidays['title'] }}</h2>
            @if (filled($holidays['intro']))
                <p class="body-copy text-body">{{ $holidays['intro'] }}</p>
            @endif
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($page->items('holidays', 'items') as $holiday)
                <x-destination-card :name="$holiday['name']" :text="$holiday['text'] ?? ''" :image="$holiday['image']" :frame="\App\Cms\Media::style($holiday, 'image')" :alt="$holiday['alt'] ?? ''" :button="filled($holiday['button'] ?? null) ? $holiday['button'] : null" kind="Tour package" interest="Tour Packages" />
            @endforeach
        </div>

        @if ($page->shows('explore'))
        {{-- Closing prompt for destinations not listed: bright gradient banner with a compass tile and a faint globe --}}
        <div class="explore-banner mt-10">
            <svg class="explore-banner-globe" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="0.6" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/><path d="M4.5 6.5h15"/><path d="M4.5 17.5h15"/></svg>
            <div class="explore-banner-body">
                <span class="explore-banner-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/></svg>
                </span>
                <div>
                    <p class="explore-banner-eyebrow">{{ $explore['eyebrow'] }}</p>
                    <h3 class="display mb-2 text-white font-heading heading-size-[1.5rem] md:heading-size-[1.875rem] leading-[1.2]">{{ $explore['title'] }}</h3>
                    <p class="max-w-xl leading-[1.6] text-[#e6f4f6] text-body">{{ $explore['text'] }}</p>
                </div>
            </div>
            <a class="btn enquiry-link explore-banner-btn shrink-0 bg-gold leading-[normal] text-ink font-bold text-[1rem]" data-enquiry="trip" data-kind="Tour package" data-interest="Tour Packages" href="{{ route('contact') }}">
                {{ $explore['button'] }}
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </div>
        @endif
    </div>
</section>
@endif

@if ($page->shows('cultural'))
<section id="cultural" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-6">
            <p class="eyebrow mb-3">{{ $cultural['eyebrow'] }}</p>
            <h2 class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $cultural['title'] }}</h2>
        </div>

        @foreach ($page->items('cultural', 'items') as $trip)
            <x-package-row
                :title="$trip['name']" :text="$trip['text'] ?? ''" :location="$trip['location'] ?? ''"
                :image="$trip['image']" :frame="\App\Cms\Media::style($trip, 'image')" :alt="$trip['alt'] ?? ''"
                kind="Tour package" interest="Tour Packages" :button="$trip['button']"
                :flip="$loop->even" />
        @endforeach

        @include('sections.trip-pricing', ['kind' => 'Tour package'])
    </div>
</section>
@endif
