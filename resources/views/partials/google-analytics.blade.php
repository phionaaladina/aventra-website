{{-- Google Analytics (config/services.php), on the live address only. The admin has its own layout, so staff work there is not counted --}}
@php($analytics = config('services.google_analytics'))
@if (filled($analytics['id']) && request()->getHost() === $analytics['host'])
    <script async src="https://www.googletagmanager.com/gtag/js?id={{ $analytics['id'] }}"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());
        gtag('config', @json($analytics['id']));
    </script>
@endif
