<!DOCTYPE html>
<html lang="en-UG">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $metaDescription ?? ($page ?? $site)->metaDescription() }}">
    {{-- Test copies (anything but the live site, APP_ENV=production) are kept out of Google --}}
    @unless (app()->isProduction())
        <meta name="robots" content="noindex, nofollow">
    @endunless
    <title>{{ $metaTitle ?? ($page ?? $site)->metaTitle() }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#168f98">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Fonts and colours chosen in the admin (Site-wide settings → Fonts and colours) --}}
    @php($theme = new \App\Cms\Theme($site->section('theme')))
    <link href="{{ $theme->googleFontsUrl() }}" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>:root { {!! $theme->cssVariables() !!} }</style>
</head>
<body>
    @include('partials.test-site-banner')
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
