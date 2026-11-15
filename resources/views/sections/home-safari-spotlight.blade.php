@php
    $highlights = [
        'Gorilla trekking in Bwindi, subject to permits',
        'Game drives in Murchison Falls and Queen Elizabeth',
        'Regional safaris in Kenya and Rwanda',
    ];

    $animals = [
        ['Mountain gorillas', 'Bwindi Impenetrable Forest', 'mountain-gorilla-in-the-lush-forests-of-western-ug.jpg', 'Mountain gorilla in a lush green forest'],
        ['Hippos', 'Kazinga Channel, Queen Elizabeth', 'hippo.jpg', 'Hippo walking beside its calf at the water’s edge'],
        ['Rothschild’s giraffes', 'Murchison Falls National Park', 'girafee.jpg', 'Group of giraffes standing together in green bush'],
        ['Grey crowned cranes', 'Uganda’s national bird', 'crane.jpg', 'Two grey crowned cranes facing each other'],
    ];
@endphp
<section id="safari-spotlight" class="section-pad overflow-hidden">
    <div class="wrap grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
        {{-- Photo collage: large photo, round inset and a floating badge --}}
        <div class="spotlight-collage">
            <img class="spotlight-main" loading="lazy" alt="Lion and lioness resting together on a rock" src="{{ asset('images/lion2.webp') }}" width="1280" height="853">
            <img class="spotlight-inset" loading="lazy" alt="Lion resting on the grass beside its cub" src="{{ asset('images/lion.jpg') }}" width="678" height="452">
            <p class="spotlight-badge">
                <span class="spotlight-badge-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><circle cx="5.5" cy="10" r="2.2"/><circle cx="9.5" cy="5.5" r="2.2"/><circle cx="14.5" cy="5.5" r="2.2"/><circle cx="18.5" cy="10" r="2.2"/><path d="M12 11c-3 0-6 3.6-6 6.4C6 19.4 7.5 20 9 20c1.2 0 2-.6 3-.6s1.8.6 3 .6c1.5 0 3-.6 3-2.6C18 14.6 15 11 12 11z"/></svg>
                </span>
                <span><strong>Big Five safaris</strong><br>Uganda &amp; East Africa</span>
            </p>
        </div>

        <div>
            <p class="eyebrow mb-3">Into the wild</p>
            <h2 class="display mb-5 text-ink font-heading font-semibold text-[1.75rem] md:text-[2rem]">Meet Uganda’s wildlife up close</h2>
            <p class="body-copy mb-6 text-[1rem] max-w-lg">From lions resting in the savannah to gorillas in misty forests, we plan safaris around your dates, budget and pace.</p>
            <ul class="spotlight-list mb-8">
                @foreach ($highlights as $highlight)
                    <li>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
                        {{ $highlight }}
                    </li>
                @endforeach
            </ul>
            <div class="flex flex-wrap gap-3">
                <a class="btn bg-teal leading-[normal] text-white font-normal text-[1rem]" href="{{ route('safaris') }}">Explore Safaris</a>
                <a class="btn enquiry-link border border-[#a9c4bf] bg-white leading-[normal] text-ink font-normal text-[1rem]" data-enquiry="trip" data-kind="Wildlife safari" data-interest="Safaris" href="{{ route('contact') }}">Plan a Safari</a>
            </div>
        </div>
    </div>

    {{-- Round animal "stickers" showing what visitors might see and where --}}
    <div class="wrap mt-14 lg:mt-20">
        <div class="animal-strip">
            <p class="animal-strip-title">Who you might meet</p>
            <ul class="animal-list">
                @foreach ($animals as [$name, $place, $image, $alt])
                    <li class="animal-item">
                        <img class="animal-photo" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
                        <span>
                            <strong class="animal-name">{{ $name }}</strong>
                            <span class="animal-place">{{ $place }}</span>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
