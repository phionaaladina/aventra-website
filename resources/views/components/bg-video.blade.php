{{--
    Muted, looping background video. app.js plays it only while it is on screen, so several videos never
    download or decode at once. The poster image (optional) shows straight away and stays for reduced-motion or data-saver visitors.
    $src and $poster are paths inside public/ (e.g. videos/hero.mp4, images/elephant.jpg).
    $eager: the first thing on the page (home hero), so it starts loading and playing immediately.
--}}
@props(['src', 'poster' => null, 'eager' => false])
<video {{ $attributes }} muted loop playsinline @if ($eager) autoplay preload="auto" @else preload="none" @endif @if (filled($poster)) poster="{{ asset($poster) }}" @endif aria-hidden="true" data-bg-video>
    <source src="{{ asset($src) }}" type="video/mp4">
</video>
