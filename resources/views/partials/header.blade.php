@php
    // The last item (Contact) is shown as the call-to-action button
    $navItems = config('navigation.main');
    $cta = array_pop($navItems);
    // A dropdown link goes to a section of a page (anchor) or to its own page (route parameters)
    $childUrl = fn (array $child): string => route($child['route'], $child['params'] ?? []).(filled($child['anchor'] ?? null) ? '#'.$child['anchor'] : '');
    // A top-level item with an anchor jumps to a section of another page, so it is never marked as the current page
    $itemUrl = fn (array $item): string => route($item['route']).(filled($item['anchor'] ?? null) ? '#'.$item['anchor'] : '');
@endphp
<header id="site-header" class="site-header z-40">
    @include('partials.topbar')
    <div class="scroll-progress" aria-hidden="true"></div>
    <div class="wrap header-bar flex items-center justify-between gap-5">
        <a href="{{ route('home') }}" aria-label="Aventra home" class="shrink-0">
            <img class="header-logo" width="514" height="317" loading="eager" alt="{{ $site->section('brand')['logo_alt'] }}" src="{{ asset($site->section('brand')['logo']) }}">
        </a>
        <nav aria-label="Main navigation" class="hidden xl:flex items-center gap-6 whitespace-nowrap">
            <ul class="flex items-center gap-0.5">
                @foreach ($navItems as $item)
                    @php($current = request()->routeIs($item['route'], $item['route'].'.*') && blank($item['anchor'] ?? null))
                    @isset($item['children'])
                        <li class="has-dropdown">
                            <div class="flex items-center">
                                <a class="nav-link pr-1" href="{{ route($item['route']) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a>
                                <button type="button" class="dropdown-toggle" aria-expanded="false" aria-controls="{{ $item['route'] }}-menu" aria-label="Show {{ strtolower($item['label']) }} menu">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </div>
                            <div id="{{ $item['route'] }}-menu" class="dropdown">
                                <div class="dropdown-panel">
                                    <ul class="dropdown-grid">
                                        @foreach ($item['children'] as $child)
                                            <li>
                                                <a class="dropdown-link" href="{{ $childUrl($child) }}">
                                                    {{ $child['title'] }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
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
                        <li><a class="nav-link" href="{{ $itemUrl($item) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a></li>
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
                @php($current = request()->routeIs($item['route'], $item['route'].'.*') && blank($item['anchor'] ?? null))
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
                    <a class="mobile-link" href="{{ $itemUrl($item) }}" @if ($current) aria-current="page" @endif>{{ $item['label'] }}</a>
                @endisset
            @endforeach
            <a class="btn nav-cta bg-sun hover:bg-gold mt-3 leading-[normal] text-ink font-bold text-[1rem]" href="{{ route($cta['route']) }}">{{ $cta['label'] }}</a>
        </div>
    </nav>
</header>
