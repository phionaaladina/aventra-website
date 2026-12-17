@php
    $local = $page->section('local');
    $regional = $page->section('regional');
@endphp
@if ($page->shows('local'))
<section id="safaris" class="section-pad">
    <div class="wrap">
        <div class="max-w-3xl mb-6">
            @if (filled($local['eyebrow'] ?? null))
                <p class="eyebrow mb-3">{{ $local['eyebrow'] }}</p>
            @endif
            <h2 class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $local['title'] }}</h2>
            @if (filled($local['intro']))
                <p class="body-copy text-body">{{ $local['intro'] }}</p>
            @endif
        </div>

        @foreach ($page->items('local', 'items') as $safari)
            <x-package-row
                :title="$safari['name']" :text="$safari['text'] ?? ''" :location="$safari['location'] ?? ''"
                :image="$safari['image']" :frame="\App\Cms\Media::style($safari, 'image', 'position')" :inset-frame="\App\Cms\Media::style($safari, 'inset')" :alt="$safari['alt'] ?? ''" :inset="filled($safari['inset'] ?? null) ? $safari['inset'] : null" :inset-alt="$safari['inset_alt'] ?? ''"
                kind="Wildlife safari" interest="Safaris" :button="$local['button']"
                :flip="$loop->even" />
        @endforeach

        <div class="mt-10 lg:mt-14">
            @include('partials.animal-strip')
        </div>
    </div>
</section>
@endif

@if ($page->shows('regional'))
<section id="regional-safaris" class="section-pad bg-mist">
    <div class="wrap">
        <div class="max-w-3xl mb-10">
            <p class="eyebrow mb-3">{{ $regional['eyebrow'] }}</p>
            <h2 class="display mb-4 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $regional['title'] }}</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($page->items('regional', 'items') as $safari)
                <x-destination-card :name="$safari['name']" :subtitle="$safari['subtitle'] ?? null" :text="$safari['text'] ?? ''" :image="$safari['image']" :frame="\App\Cms\Media::style($safari, 'image')" :alt="$safari['alt'] ?? ''" kind="Wildlife safari" interest="Safaris" :button="$safari['button']" />
            @endforeach
        </div>

        @if (filled($regional['note']))
            <p class="body-copy mt-6 text-body">{{ $regional['note'] }}</p>
        @endif

        @include('sections.trip-pricing', ['kind' => 'Wildlife safari'])
    </div>
</section>
@endif
