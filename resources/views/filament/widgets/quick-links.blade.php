{{-- Dashboard shortcuts: one tile per common job (styles are scoped here because the admin has no custom theme) --}}
<x-filament-widgets::widget>
    <x-filament::section heading="Quick links" description="Jump straight to the things you update most.">
        <div class="aventra-quick-links">
            @foreach ($this->getLinks() as $link)
                <a class="aventra-quick-link" href="{{ $link['url'] }}" @if ($link['newTab']) target="_blank" rel="noopener" @endif>
                    <span class="aventra-quick-link-icon">
                        <x-filament::icon :icon="$link['icon']" class="h-5 w-5" />
                    </span>
                    <span class="aventra-quick-link-text">
                        <span class="aventra-quick-link-label">{{ $link['label'] }}@if ($link['newTab']) ↗@endif</span>
                        <span class="aventra-quick-link-description">{{ $link['description'] }}</span>
                        @if ($link['badge'])
                            <span class="aventra-quick-link-badge">{{ $link['badge'] }}</span>
                        @endif
                    </span>
                </a>
            @endforeach
        </div>
    </x-filament::section>

    <style>
        .aventra-quick-links { display: grid; gap: 12px; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
        .aventra-quick-link { display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border: 1px solid var(--gray-200); border-radius: 12px; transition: border-color 0.15s, background-color 0.15s, transform 0.15s; }
        .aventra-quick-link:hover { border-color: var(--primary-500); background: color-mix(in oklab, var(--primary-500) 6%, transparent); transform: translateY(-1px); }
        .aventra-quick-link:focus-visible { outline: 2px solid var(--primary-500); outline-offset: 2px; }
        .aventra-quick-link-icon { display: inline-flex; flex-shrink: 0; align-items: center; justify-content: center; width: 40px; height: 40px; border-radius: 10px; background: color-mix(in oklab, var(--primary-500) 12%, transparent); color: var(--primary-600); }
        .aventra-quick-link-icon svg { width: 20px; height: 20px; }
        .aventra-quick-link-text { display: grid; gap: 2px; min-width: 0; }
        .aventra-quick-link-label { color: var(--gray-950); font-size: 0.9rem; font-weight: 600; }
        .aventra-quick-link-description { color: var(--gray-500); font-size: 0.8rem; line-height: 1.4; }
        .aventra-quick-link-badge { justify-self: start; margin-top: 4px; padding: 1px 8px; border-radius: 999px; background: color-mix(in oklab, var(--primary-500) 14%, transparent); color: var(--primary-700); font-size: 0.72rem; font-weight: 600; }
        .dark .aventra-quick-link { border-color: var(--gray-700); }
        .dark .aventra-quick-link-label { color: #fff; }
        .dark .aventra-quick-link-description { color: var(--gray-400); }
        .dark .aventra-quick-link-icon, .dark .aventra-quick-link-badge { color: var(--primary-400); }
    </style>
</x-filament-widgets::widget>
