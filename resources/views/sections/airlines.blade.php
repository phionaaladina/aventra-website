@php
    $airlines = [
        'uganda-airlines' => 'Uganda Airlines',
        'brussels-airlines' => 'Brussels Airlines',
        'egyptair' => 'EgyptAir',
        'rwandair' => 'RwandAir',
        'kenya-airways' => 'Kenya Airways',
        'ethiopian-airlines' => 'Ethiopian Airlines',
        'qatar-airways' => 'Qatar Airways',
        'flydubai' => 'flydubai',
        'emirates' => 'Emirates',
        'airlink' => 'Airlink (South Africa)',
        'turkish-airlines' => 'Turkish Airlines',
        'klm' => 'KLM Royal Dutch Airlines',
        'air-tanzania' => 'Air Tanzania',
        'precision-air' => 'Precision Air',
        'united-airlines' => 'United Airlines',
        'air-arabia' => 'Air Arabia',
        'lufthansa' => 'Lufthansa',
        'air-china' => 'Air China',
        'air-india' => 'Air India',
        'china-southern' => 'China Southern Airlines',
    ];
@endphp
<section id="airlines" class="section-pad airlines" aria-labelledby="airlines-heading">
    <div class="wrap">
        <div class="text-center">
            <p class="eyebrow mb-3">Flights to wherever you are going</p>
            <h2 id="airlines-heading" class="display mb-10 text-ink font-heading font-semibold text-[1.75rem]">Some of Our Airline Networks</h2>
        </div>
        <ul class="airline-grid">
            @foreach ($airlines as $slug => $name)
                <li class="airline-logo" style="--i: {{ $loop->index }}">
                    <img src="{{ asset("images/airlines/{$slug}.png") }}" alt="{{ $name }}" title="{{ $name }}" width="400" height="160" loading="lazy">
                </li>
            @endforeach
        </ul>
    </div>
</section>
