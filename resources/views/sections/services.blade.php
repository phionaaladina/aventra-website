@php
    /*
     * Each service row: anchor, title, short label, photo (+ optional round inset or crossfade photo), text, optional note and a button.
     * The button either opens an enquiry pop-up form or links to a page.
     */
    $services = collect($page->items('services', 'items'))
        ->map(fn (array $service) => $service + ['anchor' => null])
        ->map(fn (array $service) => array_merge($service, ['anchor' => $service['anchor'] ?: \Illuminate\Support\Str::slug($service['title'])]));
@endphp
<section id="services" class="section-pad">
    <div class="wrap">
        <nav class="service-jump" aria-label="Jump to a service">
            @foreach ($services as $service)
                <a href="#{{ $service['anchor'] }}">{{ $service['title'] }}</a>
            @endforeach
        </nav>

        @foreach ($services as $service)
            @php($swapPhotos = collect([['image' => $service['swap'] ?? null, 'alt' => $service['swap_alt'] ?? '', 'image_x' => $service['swap_x'] ?? null, 'image_y' => $service['swap_y'] ?? null, 'image_zoom' => $service['swap_zoom'] ?? null]])->concat($service['slideshow'] ?? [])->filter(fn (array $photo): bool => filled($photo['image'] ?? null)))
            @php($hasSwap = $swapPhotos->isNotEmpty())
            <article id="{{ $service['anchor'] }}" class="package-row grid md:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div @class(['spotlight-collage', 'is-mirrored md:order-2' => $loop->even]) @if ($hasSwap) data-img-swap @endif>
                    {{-- Optional video in place of the main photo; the photo shows while it loads (x-bg-video plays it only on screen) --}}
                    @if (filled($service['video'] ?? null))
                        <x-bg-video class="spotlight-main" :src="$service['video']" :poster="$service['image']" :media="$service" />
                    @else
                        <img class="spotlight-main" loading="lazy" decoding="async" alt="{{ $service['alt'] ?? '' }}" src="{{ asset($service['image']) }}"{{ \App\Cms\Media::style($service, 'image') }}>
                    @endif
                    {{-- Optional extra photos (second photo, then slideshow photos), crossfaded in turn by app.js on hover and every few seconds --}}
                    @foreach ($swapPhotos as $photo)
                        <img class="spotlight-main img-swap-alt" loading="lazy" decoding="async" alt="{{ $photo['alt'] ?? '' }}" src="{{ asset($photo['image']) }}"{{ \App\Cms\Media::style($photo, 'image') }}>
                    @endforeach
                    @if (filled($service['inset'] ?? null))
                        <img class="spotlight-inset" loading="lazy" decoding="async" alt="{{ $service['inset_alt'] ?? '' }}" src="{{ asset($service['inset']) }}"{{ \App\Cms\Media::style($service, 'inset') }}>
                    @endif
                </div>
                <div @class(['package-text', 'md:order-1' => $loop->even])>
                    <span class="package-number" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    @if (filled($service['label'] ?? null))
                        <p class="package-location">{{ $service['label'] }}</p>
                    @endif
                    <h2 class="display mb-3 text-ink font-heading font-semibold text-[1.5rem] md:text-[1.85rem]">{{ $service['title'] }}</h2>
                    <p class="body-copy text-[1.0625rem] max-w-lg">{{ $service['text'] ?? '' }}</p>
                    @if (filled($service['note'] ?? null))
                        <p class="service-note">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
                            {{ $service['note'] }}
                        </p>
                    @endif
                    <div class="flex flex-wrap gap-3 pt-7">
                        @if (($service['action'] ?? 'enquiry') === 'enquiry')
                            <a class="btn enquiry-link bg-teal leading-[normal] text-white font-normal text-[1rem]" data-enquiry="{{ $service['enquiry'] ?? 'general' }}" data-interest="{{ $service['interest'] ?? $service['title'] }}" href="{{ route('contact') }}">{{ $service['button'] }}</a>
                        @else
                            <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ \App\Cms\Links::url($service['link'] ?? null) }}">{{ $service['button'] }}</a>
                        @endif
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>
