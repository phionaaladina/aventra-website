{{-- Image card used on the home page; the whole card is one link, with a small text cue instead of a button --}}
@props(['image', 'alt', 'title', 'text', 'href', 'cta' => 'Explore'])
<a {{ $attributes->merge(['class' => 'card link-card flex flex-col', 'href' => $href]) }}>
    <img class="card-img" loading="lazy" alt="{{ $alt }}" src="{{ asset('images/'.$image) }}">
    <div class="p-6 flex flex-col flex-1">
        <h3 class="display mb-2 text-ink font-heading font-semibold text-[1.2rem]">{{ $title }}</h3>
        <p class="body-copy mb-4 flex-1 text-[0.98rem]">{{ $text }}</p>
        <span class="link-card-cta">
            {{ $cta }}
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </span>
    </div>
</a>
