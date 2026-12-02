@php($services = $page->section('services'))
<section id="travel-services" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading :eyebrow="$services['eyebrow']" :title="$services['title']" :intro="$services['intro']"/>
        {{-- All services at once: photo tiles with the details over the photo (same tile style as Popular Trips).
             An optional second photo is crossfaded in by app.js on hover and every few seconds. --}}
        <div class="service-grid">
            @foreach ($page->items('services', 'items') as $service)
                @php($hasSwap = filled($service['swap_image'] ?? null))
                <a class="trip-tile" href="{{ \App\Cms\Links::url($service['link'] ?? null) }}" @if ($hasSwap) data-img-swap @endif>
                    <img class="trip-tile-img" loading="lazy" alt="{{ $service['alt'] ?? '' }}" src="{{ asset($service['image']) }}"{{ \App\Cms\Media::style($service, 'image') }}>
                    @if ($hasSwap)
                        <img class="trip-tile-img img-swap-alt" loading="lazy" alt="{{ $service['swap_alt'] ?? '' }}" src="{{ asset($service['swap_image']) }}"{{ \App\Cms\Media::style($service, 'swap_image') }}>
                    @endif
                    <span class="trip-tile-tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    <span class="trip-tile-body">
                        <span class="trip-tile-title">{{ $service['title'] }}</span>
                        <span class="trip-tile-text">{{ $service['text'] ?? '' }}</span>
                        <span class="trip-tile-cta">
                            {{ $service['button'] }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex justify-center">
            <x-view-all-link :href="route('services')">{{ $services['view_all'] }}</x-view-all-link>
        </div>
    </div>
</section>
