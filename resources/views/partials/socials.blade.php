{{-- Social media icons (links in Site-wide settings › Social media); a network with no link is left out --}}
@php($profiles = \App\Cms\Socials::linked($site->section('socials')))
@if ($profiles)
    <nav aria-label="Social media profiles" class="social-links flex flex-wrap gap-2 {{ $class ?? '' }}">
        @foreach ($profiles as $profile)
            <a class="social-icon" href="{{ $profile['url'] }}" target="_blank" rel="noopener noreferrer" aria-label="Aventra on {{ $profile['label'] }}" title="{{ $profile['label'] }}">
                @if ($profile['filled'])
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $profile['svg'] !!}</svg>
                @else
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! $profile['svg'] !!}</svg>
                @endif
            </a>
        @endforeach
    </nav>
@endif
