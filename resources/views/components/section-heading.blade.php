{{-- Section intro with an optional "view all" link on the right; "centered" puts the words in the middle with no link --}}
@props(['eyebrow' => null, 'title', 'intro' => null, 'link' => null, 'linkLabel' => null, 'centered' => false])
<div {{ $attributes->merge(['class' => $centered ? 'mb-10 flex flex-col items-center text-center' : 'mb-10 flex flex-col md:flex-row md:items-end justify-between gap-5']) }}>
    <div class="max-w-2xl">
        @if (filled($eyebrow))
            <p class="eyebrow mb-3">{{ $eyebrow }}</p>
        @endif
        <h2 class="display mb-3 text-ink font-heading heading-size-[1.75rem]">{{ $title }}</h2>
        @if ($intro)
            <p class="body-copy text-body">{{ $intro }}</p>
        @endif
    </div>
    @if ($link)
        <a class="view-all-link shrink-0" href="{{ $link }}">
            {{ $linkLabel }}
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
    @endif
</div>
