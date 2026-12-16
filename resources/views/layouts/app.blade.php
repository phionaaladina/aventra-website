<!DOCTYPE html>
<html lang="en-UG">
<head>
    @include('partials.google-analytics')
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? ($page ?? $site)->metaDescription() }}">
    {{-- Test copies (anything but the live site, APP_ENV=production) are kept out of Google --}}
    @unless (app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @endunless
    <title>{{ $metaTitle ?? ($page ?? $site)->metaTitle() }}</title>
    {{-- The one address Google should show for this page --}}
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Site icons: the standard Aventra icons, or the one uploaded under Site-wide settings → Logo and footer --}}
    @php($siteIcon = \App\Cms\SiteIcon::current())
    @if ($icoUrl = $siteIcon->icoUrl())
        <link rel="icon" href="{{ $icoUrl }}" sizes="any">
    @endif
    @foreach ([96, 48, 32, 16] as $size)
        <link rel="icon" type="image/png" sizes="{{ $size }}x{{ $size }}" href="{{ $siteIcon->url($size) }}">
    @endforeach
    <link rel="apple-touch-icon" sizes="180x180" href="{{ $siteIcon->url(180) }}">
    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#168f98">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Fonts and colours chosen in the admin (Site-wide settings → Fonts and colours) --}}
    @php($theme = new \App\Cms\Theme($site->section('theme')))
    <link href="{{ $theme->googleFontsUrl() }}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>:root { {!! $theme->cssVariables() !!} } {!! (new \App\Cms\TextStyles($site->section('theme')))->css() !!}</style>
</head>
<body>
    <div id="top" class="site-shell">
        @include('partials.header')

        <main>
            @yield('content')
        </main>

        @include('partials.footer')

        @include('partials.whatsapp-float')
    </div>

    @include('partials.enquiry-modals')
</body>
</html>
