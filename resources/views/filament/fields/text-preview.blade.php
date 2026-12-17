{{-- Dashboard preview of Site-wide settings → Fonts and colours: a sample of each kind of text with the choices in the
     form, before they are saved (sizes as on a computer; App\Cms\TextStyles makes them smaller on phones) --}}
@php
    $theme = new \App\Cms\Theme($settings);
    $textStyles = new \App\Cms\TextStyles($settings);
@endphp
<div class="cms-text-preview">
    <style>
        @media (min-width: 1024px) { .fi-grid-col:has(.cms-text-preview):not(:has(.fi-grid-col)) { position: sticky; top: 84px; align-self: start; } }
    </style>
    <link href="{{ $theme->googleFontsUrl() }}" rel="stylesheet">
    <div style="max-height: max(320px, calc(100vh - 200px)); overflow: auto; padding: 20px 24px; border: 1px solid #dce7e2; border-radius: 14px; background: {{ $theme->colourOf('background_colour') }};">
        @foreach (\App\Cms\TextStyles::KINDS as $kind => $options)
            @php
                $colour = $theme->colourOf($options['heading'] || $kind === 'menu' ? 'brand_colour' : 'text_colour');
                $isBanner = $kind === 'banner_title';
                $isButton = $kind === 'button';
                $isItalic = $isBanner || $kind === 'page_title' ? false : ($settings[$options['heading'] ? 'heading_italic' : 'body_italic'] ?? false);
            @endphp
            <div wire:key="text-preview-{{ $kind }}" style="margin-bottom: 18px;">
                <div style="margin-bottom: 4px; font-size: 12px; color: #6b7280;">{{ $options['label'] }}</div>
                <div @style([
                    $theme->sampleFont($options['heading']),
                    $textStyles->sampleStyle($kind),
                    'line-height: 1.25; white-space: pre-wrap;',
                    'font-style: italic' => $isItalic,
                    "color: {$colour}" => ! $isBanner && ! $isButton,
                    'padding: 18px 22px; border-radius: 12px; background: #3d5a5e; color: #fff' => $isBanner,
                    "display: inline-block; padding: 12px 24px; border-radius: 999px; color: #fff; background: {$theme->colourOf('brand_colour')}" => $isButton,
                ])>{{ $options['sample'] }}</div>
            </div>
        @endforeach
    </div>
    <p style="margin-top: 6px; font-size: 0.8rem; color: #6b7280;">Preview at computer size. Phones show the same text a little smaller. Nothing changes on the website until you click Save changes.</p>
</div>
