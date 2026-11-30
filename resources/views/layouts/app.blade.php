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

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Montserrat:wght@500;600;700&family=Barlow:wght@400;500;600&family=Merriweather:wght@700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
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
