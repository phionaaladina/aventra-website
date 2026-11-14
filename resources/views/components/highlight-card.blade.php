{{-- Image card used by the home page highlights; the slot holds the card's button(s) --}}
@props(['image', 'alt', 'title', 'text'])
<article {{ $attributes->merge(['class' => 'card flex flex-col']) }}>
    <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
    <div class="p-6 flex flex-col flex-1">
        <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.2rem]">{{ $title }}</h3>
        <p class="body-copy mb-5 flex-1 text-[0.98rem]">{{ $text }}</p>
        <div class="flex flex-wrap gap-2">{{ $slot }}</div>
    </div>
</article>
