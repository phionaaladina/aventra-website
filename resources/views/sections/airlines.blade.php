{{-- Airline logo grid (Home and Our Services pages), from Site-wide settings --}}
@php($airlines = $site->section('airlines'))
<section id="airlines" class="section-pad airlines" aria-labelledby="airlines-heading">
    <div class="wrap">
        <div class="text-center">
            <p class="eyebrow mb-3">{{ $airlines['eyebrow'] }}</p>
            <h2 id="airlines-heading" class="display mb-10 text-ink font-heading heading-size-[1.75rem]">{{ $airlines['title'] }}</h2>
        </div>
        <ul class="airline-grid">
            @foreach ($site->items('airlines', 'items') as $airline)
                <li class="airline-logo" style="--i: {{ $loop->index }}">
                    <img {{ \App\Cms\WebPhoto::attributes($airline['logo'], 'logo') }} alt="{{ $airline['name'] }}" title="{{ $airline['name'] }}" width="400" height="160" loading="lazy">
                </li>
            @endforeach
        </ul>
    </div>
</section>
