@php
    // Contact details (Site-wide settings) that scroll from left to right across the top bar
    $contact = $site->section('contact');
    $topbarItems = [
        ['tel:'.preg_replace('/[^\d+]/', '', $contact['phone']), $contact['phone'], 'phone'],
        ...(filled($contact['phone_2'] ?? null) ? [['tel:'.preg_replace('/[^\d+]/', '', $contact['phone_2']), $contact['phone_2'], 'phone']] : []),
        ['mailto:'.$contact['email'], $contact['email'], 'mail'],
        [null, $contact['address_topbar'], 'pin'],
        ['https://wa.me/'.$contact['whatsapp'], $site->section('labels')['whatsapp_topbar'], 'chat'],
    ];
    $topbarIcons = [
        'phone' => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
        'mail' => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
        'pin' => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
        'chat' => '<path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/>',
    ];
@endphp
{{-- Top contact strip: the list is repeated so the loop is seamless; the copy is hidden from screen readers and keyboard users --}}
<div class="topbar">
    <div class="topbar-track">
        @foreach ([false, true] as $isCopy)
            <ul class="topbar-group" @if ($isCopy) aria-hidden="true" @endif>
                @for ($repeat = 0; $repeat < 3; $repeat++)
                    @foreach ($topbarItems as [$href, $label, $icon])
                        <li class="topbar-item" @if ($repeat > 0 && ! $isCopy) aria-hidden="true" @endif>
                            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $topbarIcons[$icon] !!}</svg>
                            @if ($href)
                                <a href="{{ $href }}" @if ($isCopy || $repeat > 0) tabindex="-1" @endif @if (str_starts_with($href, 'https')) target="_blank" rel="noopener noreferrer" @endif>{{ $label }}</a>
                            @else
                                <span>{{ $label }}</span>
                            @endif
                        </li>
                    @endforeach
                @endfor
            </ul>
        @endforeach
    </div>
</div>
