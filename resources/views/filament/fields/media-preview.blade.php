{{-- Admin preview for the "Adjust" sliders (App\Cms\Fields::adjust): the photo or video in a frame, moved, zoomed and
     (for videos) played at the chosen speed, the way App\Cms\Media places it on the site. --}}
<div class="cms-media-preview">
    @if (filled($url))
        <div style="position: relative; overflow: hidden; aspect-ratio: 16 / 9; max-width: 560px; border-radius: 14px; background: #e5eeee;">
            @if ($isVideo)
                <video src="{{ $url }}" muted loop playsinline autoplay wire:key="preview-{{ md5($url) }}-{{ $speed }}"
                    x-data x-init="$el.defaultPlaybackRate = $el.playbackRate = {{ $speed }}"
                    style="width: 100%; height: 100%; object-fit: cover; transform-origin: calc(var(--fx, 50) * 1%) calc(var(--fy, 50) * 1%); scale: var(--zoom, 1); {{ $css }}"></video>
            @else
                <img src="{{ $url }}" alt=""
                    style="width: 100%; height: 100%; object-fit: cover; transform-origin: calc(var(--fx, 50) * 1%) calc(var(--fy, 50) * 1%); scale: var(--zoom, 1); {{ $css }}">
            @endif
        </div>
        <p style="margin-top: 6px; font-size: 0.8rem; color: #6b7280;">Preview. The frame on the website may be taller or wider, but the same part stays in view.</p>
    @else
        <p style="font-size: 0.85rem; color: #6b7280;">Choose a {{ $isVideo ? 'video' : 'photo' }} above to see a preview here.</p>
    @endif
</div>
