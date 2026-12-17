{{-- Google Analytics (Site-wide settings → Google Analytics), on the live address only. The admin has its own layout, so staff work there is not counted --}}
@php($analyticsId = $site->section('analytics')['measurement_id'] ?? null)
@if (filled($analyticsId) && request()->getHost() === config('services.google_analytics.host'))
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analyticsId }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($analyticsId));
    </script>
@endif
