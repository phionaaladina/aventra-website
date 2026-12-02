@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @php($intro = $page->section('intro'))
    @php($note = $page->section('note'))
    <section id="programmes" class="section-pad">
        <div class="wrap">
            <x-section-heading :eyebrow="$intro['eyebrow']" :title="$intro['title']" :intro="$intro['intro']"/>
            {{-- One photo tile per programme, each opening that programme's own page --}}
            <div class="internship-grid">
                @foreach (\App\Cms\Internships::programmes() as $programme)
                    <a class="trip-tile" href="{{ route('internships.show', $programme['slug']) }}">
                        <img class="trip-tile-img" loading="lazy" alt="{{ $programme['alt'] ?? '' }}" src="{{ asset($programme['image']) }}"{{ \App\Cms\Media::style($programme, 'image') }}>
                        <span class="trip-tile-tag">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <span class="trip-tile-body">
                            <span class="trip-tile-title">{{ $programme['country'] }}</span>
                            <span class="trip-tile-text">{{ $programme['summary'] ?? '' }}</span>
                            <span class="trip-tile-cta">
                                View Programme
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                            </span>
                        </span>
                    </a>
                @endforeach
            </div>
            @if (filled($note['text'] ?? null))
                <p class="body-copy mt-8 text-[0.88rem]">{{ $note['text'] }}</p>
            @endif
        </div>
    </section>
@endsection
