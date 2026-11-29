{{-- Outlined "view all" pill link with an arrow, placed below a home page card grid --}}
@props(['href'])
<a {{ $attributes->merge(['class' => 'view-all-link', 'href' => $href]) }}>
    {{ $slot }}
    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
</a>
