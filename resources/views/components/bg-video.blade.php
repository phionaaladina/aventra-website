{{--
    Muted, looping background video. app.js plays it only while it is on screen, so several videos never
    download or decode at once. The poster image (optional) shows straight away and stays for reduced-motion or data-saver visitors.
    $src and $poster are paths inside public/ (e.g. videos/hero.mp4, images/elephant.jpg).
    $eager: the first thing on the page (home hero), so it starts loading and playing immediately.
    $media / $mediaKey: the section data and field name whose admin "Adjust" settings (position, zoom, speed) apply.
--}}
@props(['src', 'poster' => null, 'eager' => false, 'media' => [], 'mediaKey' => 'video', 'legacyPosition' => null])
<video {{ $attributes }} muted loop playsinline @if ($eager) autoplay preload="auto" @else preload="none" @endif @if (filled($poster)) poster="{{ \App\Cms\WebPhoto::url($poster) }}" @endif aria-hidden="true" data-bg-video{{ \App\Cms\Media::style($media, $mediaKey, $legacyPosition) }}{{ \App\Cms\Media::speedAttribute($media, $mediaKey) }}>
    {{ \App\Cms\Media::videoSources($src) }}
</video>
