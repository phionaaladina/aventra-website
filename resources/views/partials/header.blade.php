@php
    // The last item (Contact) is shown as the call-to-action button
    $navItems = config('navigation.main');
    $cta = array_pop($navItems);
    $childUrl = fn (array $child): string => route($child['route']).'#'.$child['anchor'];

    // Dropdown icons (Lucide paths), keyed by the child's anchor
    $dropdownIcons = [
        'air-ticketing' => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
        'visas' => '<rect width="16" height="20" x="4" y="2" rx="2"/><circle cx="12" cy="10" r="3"/><path d="M8 17h8"/>',
        'hotels' => '<path d="M2 20v-8a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v8"/><path d="M4 10V6a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v4"/><path d="M12 4v6"/><path d="M2 18h20"/>',
        'airport-transfers' => '<path d="M19 17h2c.6 0 1-.4 1-1v-3c0-.9-.7-1.7-1.5-1.9C18.7 10.6 16 10 16 10s-1.3-1.4-2.2-2.3c-.5-.4-1.1-.7-1.8-.7H5c-.6 0-1.1.4-1.4.9l-1.4 2.9A3.7 3.7 0 0 0 2 12v4c0 .6.4 1 1 1h2"/><circle cx="7" cy="17" r="2"/><path d="M9 17h6"/><circle cx="17" cy="17" r="2"/>',
        'hospitality' => '<path d="M3 20a1 1 0 0 1-1-1v-1a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v1a1 1 0 0 1-1 1Z"/><path d="M20 16a8 8 0 1 0-16 0"/><path d="M12 4v4"/><path d="M10 4h4"/>',
        'agriculture' => '<path d="M7 20h10"/><path d="M10 20c5.5-2.5.8-6.4 3-10"/><path d="M9.5 9.4c1.1.8 1.8 2.2 2.3 3.7-2 .4-3.5.4-4.8-.3-1.2-.6-2.3-1.9-3-4.2 2.8-.5 4.4 0 5.5.8z"/><path d="M14.1 6a7 7 0 0 0-1.1 4c1.9-.1 3.3-.6 4.3-1.4 1-1 1.6-2.3 1.7-4.6-2.7.1-4 1-4.9 2z"/>',
        'careers' => '<path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/>',
        'study' => '<path d="M21.42 10.92a1 1 0 0 0-.02-1.84l-8.57-3.9a2 2 0 0 0-1.66 0l-8.57 3.9a1 1 0 0 0 0 1.83l8.57 3.91a2 2 0 0 0 1.66 0z"/><path d="M22 10v6"/><path d="M6 12.5V16a6 3 0 0 0 12 0v-3.5"/>',
        'china-scholarships' => '<circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/>',
        'safaris' => '<path d="m8 3 4 8 5-5 5 15H2L8 3z"/>',
        'regional-safaris' => '<circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/>',
        'ielts' => '<path d="M12 7v14"/><path d="M3 18a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1h5a4 4 0 0 1 4 4 4 4 0 0 1 4-4h5a1 1 0 0 1 1 1v13a1 1 0 0 1-1 1h-6a3 3 0 0 0-3 3 3 3 0 0 0-3-3z"/>',
    ];
@endphp
<header id="site-header" class="site-header z-40">
    <div class="scroll-progress" aria-hidden="true"></div>
    <div class="wrap header-bar flex items-center justify-between gap-5">
        <a href="{{ route('home') }}" aria-label="Aventra home" class="shrink-0">
            <img class="header-logo" width="514" height="317" loading="eager" alt="Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes" src="{{ asset('images/logo-header-transparent.png') }}">
        </a>
        <nav aria-label="Main navigation" class="hidden xl:flex items-center gap-6 whitespace-nowrap">
            <ul class="flex items-center gap-0.5">
                @foreach ($navItems as $item)
                    @php($current = request()->routeIs($item['route']))
                    @isset($item['children'])
                        <li class="has-dropdown">
                            <div class="flex items-center">
                                <a class="nav-link pr-1" href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a>
                                <button type="button" class="dropdown-toggle" aria-expanded="false" aria-controls="{{ $item['route'] }}-menu" aria-label="Show {{ strtolower($item['label']) }} menu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </div>
                            <div id="{{ $item['route'] }}-menu" class="dropdown @if (count($item['children']) > 4) dropdown-wide @endif">
                                <div class="dropdown-panel">
                                    <ul class="dropdown-grid">
                                        @foreach ($item['children'] as $child)
                                            <li>
                                                <a class="dropdown-link" href="{{ $childUrl($child) }}">
                                                    <span class="dropdown-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $dropdownIcons[$child['anchor']] ?? '<circle cx="12" cy="12" r="9"/>' !!}</svg>
                                                    </span>
                                                    <span>
                                                        <span class="dropdown-title">{{ $child['title'] }}</span>
                                                        <span class="dropdown-desc">{{ $child['description'] }}</span>
                                                    </span>
                                                </a>
                                            </li>
                                        @endforeach
                                    </ul>
                                    <a class="dropdown-all" href="{{ route($item['route']) }}">
                                        View all {{ strtolower($item['label']) }}
                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                                    </a>
                                </div>
                            </div>
                        </li>
                    @else
                        <li><a class="nav-link" href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                    @endisset
                @endforeach
            </ul>
            <a class="btn nav-cta bg-sun hover:bg-gold leading-[normal] text-ink font-bold" href="{{ route($cta['route']) }}" @if (request()->routeIs($cta['route'])) aria-current="page" @endif>
                {{ $cta['label'] }}
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </nav>
        <button id="menu-toggle" type="button" class="xl:hidden rounded-xl border border-[#cbdad5] p-3 shrink-0 text-ink transition-colors hover:bg-mist" aria-label="Open navigation" aria-expanded="false" aria-controls="mobile-nav"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16"/><path d="M4 12h16"/><path d="M4 19h16"/></svg></button>
    </div>
    <nav id="mobile-nav" aria-label="Mobile navigation" class="xl:hidden border-t border-[#e3eae5] bg-white" hidden="">
        <div class="wrap grid gap-1 py-4">
            @foreach ($navItems as $item)
                @php($current = request()->routeIs($item['route']))
                @isset($item['children'])
                    <details class="mobile-group">
                        <summary class="mobile-link" @if ($current) aria-current="page" @endif>
                            {{ $item['label'] }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="grid pl-4 pb-2">
                            <a class="mobile-sublink font-bold" href="{{ route($item['route']) }}">All {{ strtolower($item['label']) }}</a>
                            @foreach ($item['children'] as $child)
                                <a class="mobile-sublink" href="{{ $childUrl($child) }}">{{ $child['title'] }}</a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a class="mobile-link" href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endisset
            @endforeach
            <a class="btn nav-cta bg-sun hover:bg-gold mt-3 leading-[normal] text-ink font-bold text-[1rem]" href="{{ route($cta['route']) }}">{{ $cta['label'] }}</a>
        </div>
    </nav>
</header>
