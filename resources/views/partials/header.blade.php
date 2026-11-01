@php
    $navItems = [
        'home' => 'Home',
        'about' => 'About Us',
        'programs' => 'Programs',
        'services' => 'Services',
        'faqs' => 'FAQs',
    ];

    $dropdowns = config('navigation');
@endphp
<header id="site-header" class="site-header z-40">
    <div class="scroll-progress" aria-hidden="true"></div>
    <div class="wrap header-bar flex items-center justify-between gap-5">
        <a href="{{ route('home') }}" aria-label="Aventra home" class="shrink-0">
            <img class="header-logo" width="514" height="317" loading="eager" alt="Official Aventra International Agency Ltd logo, with teal aircraft and teal and gold swooshes" src="{{ asset('images/logo-header-transparent.png') }}">
        </a>
        <nav aria-label="Main navigation" class="hidden lg:flex items-center gap-8 whitespace-nowrap">
            <ul class="flex items-center gap-1">
                @foreach ($navItems as $route => $label)
                    @if (isset($dropdowns[$route]))
                        <li class="has-dropdown">
                            <div class="flex items-center">
                                <a class="nav-link pr-1" href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                                <button type="button" class="dropdown-toggle" aria-expanded="false" aria-controls="{{ $route }}-menu" aria-label="Show {{ strtolower($label) }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                                </button>
                            </div>
                            <div id="{{ $route }}-menu" class="dropdown">
                                <ul class="dropdown-panel">
                                    @foreach ($dropdowns[$route] as $anchor => [$title, $description])
                                        <li>
                                            <a class="dropdown-link" href="{{ route($route) }}#{{ $anchor }}">
                                                <span class="dropdown-title">{{ $title }}</span>
                                                <span class="dropdown-desc">{{ $description }}</span>
                                            </a>
                                        </li>
                                    @endforeach
                                    <li><a class="dropdown-all" href="{{ route($route) }}">View all {{ strtolower($label) }} →</a></li>
                                </ul>
                            </div>
                        </li>
                    @else
                        <li><a class="nav-link" href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a></li>
                    @endif
                @endforeach
            </ul>
            <a class="btn nav-cta bg-sun hover:bg-gold leading-[normal] text-white font-bold" href="{{ route('contact') }}" @if (request()->routeIs('contact')) aria-current="page" @endif>
                Contact Us
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
            </a>
        </nav>
        <button id="menu-toggle" type="button" class="lg:hidden rounded-xl border border-[#cbdad5] p-3 shrink-0 text-ink transition-colors hover:bg-mist" aria-label="Open navigation" aria-expanded="false" aria-controls="mobile-nav"><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" data-lucide="menu" aria-hidden="true" class="lucide lucide-menu"><path d="M4 5h16"></path><path d="M4 12h16"></path><path d="M4 19h16"></path></svg></button>
    </div>
    <nav id="mobile-nav" aria-label="Mobile navigation" class="lg:hidden border-t border-[#e3eae5] bg-white" hidden="">
        <div class="wrap grid gap-1 py-4">
            @foreach ($navItems as $route => $label)
                @if (isset($dropdowns[$route]))
                    <details class="mobile-group">
                        <summary class="mobile-link" @if (request()->routeIs($route)) aria-current="page" @endif>
                            {{ $label }}
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg>
                        </summary>
                        <div class="grid pl-4 pb-2">
                            <a class="mobile-sublink font-bold" href="{{ route($route) }}">All {{ strtolower($label) }}</a>
                            @foreach ($dropdowns[$route] as $anchor => [$title])
                                <a class="mobile-sublink" href="{{ route($route) }}#{{ $anchor }}">{{ $title }}</a>
                            @endforeach
                        </div>
                    </details>
                @else
                    <a class="mobile-link" href="{{ route($route) }}" @if (request()->routeIs($route)) aria-current="page" @endif>{{ $label }}</a>
                @endif
            @endforeach
            <a class="btn nav-cta bg-sun hover:bg-gold mt-3 leading-[normal] text-white font-bold text-[1rem]" href="{{ route('contact') }}">Contact Us</a>
        </div>
    </nav>
</header>
