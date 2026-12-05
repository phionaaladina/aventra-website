@php($services = $page->section('services'))
<section id="travel-services" class="section-pad bg-mist">
    <div class="wrap">
        <x-section-heading :eyebrow="$services['eyebrow']" :title="$services['title']" :intro="$services['intro']"/>
        {{-- White cards: photo on top, then the title, a short line and a teal button (the client's preferred style).
             An optional second photo is crossfaded in by app.js every few seconds. --}}
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($page->items('services', 'items') as $service)
                @php($hasSwap = filled($service['swap_image'] ?? null))
                <article class="card service-card flex flex-col">
                    <div class="service-card-media" @if ($hasSwap) data-img-swap @endif>
                        <img class="card-img" loading="lazy" alt="{{ $service['alt'] ?? '' }}" src="{{ asset($service['image']) }}"{{ \App\Cms\Media::style($service, 'image') }}>
                        @if ($hasSwap)
                            <img class="card-img img-swap-alt" loading="lazy" alt="{{ $service['swap_alt'] ?? '' }}" src="{{ asset($service['swap_image']) }}"{{ \App\Cms\Media::style($service, 'swap_image') }}>
                        @endif
                    </div>
                    <div class="p-8 flex flex-col flex-1">
                        <h3 class="service-card-title">{{ $service['title'] }}</h3>
                        <p class="service-card-text flex-1">{{ $service['text'] ?? '' }}</p>
                        <div>
                            <a class="btn service-card-btn" href="{{ \App\Cms\Links::url($service['link'] ?? null) }}">{{ $service['button'] }}</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-10 flex justify-center">
            <x-view-all-link :href="route('services')">{{ $services['view_all'] }}</x-view-all-link>
        </div>
    </div>
</section>
