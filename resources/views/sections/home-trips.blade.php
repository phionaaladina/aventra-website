@php($trips = $page->section('trips'))
<section id="popular-trips" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading :eyebrow="$trips['eyebrow']" :title="$trips['title']" :intro="$trips['intro']"/>
        {{-- Photo mosaic: a large feature tile, a wide tile and two small tiles; each opens the trip enquiry pop-up --}}
        <div class="trip-mosaic">
            @foreach ($page->items('trips', 'items') as $trip)
                @php($isSafari = ($trip['type'] ?? null) === 'safari')
                <a @class(['trip-tile enquiry-link', 'is-feature' => $loop->first, 'is-wide' => $loop->iteration === 2]) data-enquiry="trip" data-kind="{{ $isSafari ? 'Wildlife safari' : 'Tour package' }}" data-destination="{{ $trip['name'] }}" data-interest="{{ $isSafari ? 'Safaris' : 'Tour Packages' }}" href="{{ route('contact') }}">
                    <img class="trip-tile-img" loading="lazy" alt="{{ $trip['alt'] ?? '' }}" src="{{ asset($trip['image']) }}"{{ \App\Cms\Media::style($trip, 'image') }}>
                    <span class="trip-tile-tag">{{ $isSafari ? 'Safari' : 'Holiday' }}</span>
                    <span class="trip-tile-body">
                        <span class="trip-tile-title">{{ $trip['name'] }}</span>
                        <span class="trip-tile-text">{{ $trip['text'] ?? '' }}</span>
                        <span class="trip-tile-cta">
                            Enquire now
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                        </span>
                    </span>
                </a>
            @endforeach
        </div>
        <div class="mt-10 flex flex-wrap justify-center gap-3">
            <x-view-all-link :href="route('tours')">{{ $trips['tours_button'] }}</x-view-all-link>
            <x-view-all-link :href="route('safaris')">{{ $trips['safaris_button'] }}</x-view-all-link>
        </div>
    </div>
</section>
