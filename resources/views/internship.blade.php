@extends('layouts.app')

{{-- One Paid Hospitality Internship programme: banner, description with key facts, then its application form (#apply) --}}
@section('content')
    @php
        $application = $page->section('application');
        $note = $page->section('note');
        $labels = $page->section('labels');
        $facts = \App\Cms\Internships::facts($programme);
        $paragraphs = preg_split('/\R\s*\R/', trim($programme['text'] ?? ''));
        $isSeasonal = ($programme['form'] ?? 'application') === 'seasonal';
    @endphp
    <section class="page-hero">
        <img class="page-hero-img" loading="eager" fetchpriority="high" alt="{{ $programme['alt'] ?? '' }}" {{ \App\Cms\WebPhoto::attributes($programme['image'], 'full') }}{{ \App\Cms\Media::style($programme, 'image') }}>
        <div class="wrap page-hero-content">
            <div class="page-hero-panel">
                <h1 class="display mb-3 text-white font-heading font-semibold text-[2.25rem] md:text-[2.75rem]">{{ $programme['country'] }}</h1>
                <p class="page-hero-tagline">{{ $page->section('hero')['title'] }}</p>
            </div>
        </div>
    </section>

    <section class="section-pad">
        <div class="wrap programme-layout">
            <div>
                <p class="eyebrow mb-3">{{ $page->section('hero')['title'] }}</p>
                <h2 class="display mb-5 text-ink font-heading heading-size-[1.75rem] md:heading-size-[2rem]">{{ $programme['country'] }}</h2>
                @foreach ($paragraphs as $paragraph)
                    <p class="body-copy mb-4 text-body">{{ $paragraph }}</p>
                @endforeach
                <a class="btn mt-8 bg-teal leading-[normal] text-white font-bold text-[1rem]" href="#apply">{{ $programme['button'] ?? 'Apply Now' }}</a>
            </div>
            @if ($facts !== [])
                <aside class="programme-facts" aria-labelledby="programme-facts-title">
                    <h3 id="programme-facts-title" class="programme-facts-title">{{ $labels['facts_title'] }}</h3>
                    <dl>
                        @foreach ($facts as $fact)
                            <div class="programme-fact">
                                @if (filled($fact['label']))
                                    <dt>{{ $fact['label'] }}</dt>
                                @endif
                                <dd>{{ $fact['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </aside>
            @endif
        </div>
    </section>

    <section id="apply" class="section-pad bg-mist">
        <div class="wrap">
            <div class="programme-form-card">
                <p class="eyebrow mb-3">{{ $programme['country'] }}</p>
                <h2 class="display mb-3 text-ink font-heading heading-size-[1.6rem] md:heading-size-[1.9rem]">{{ $isSeasonal ? $application['seasonal_title'] : $application['application_title'] }}</h2>
                @if (filled($isSeasonal ? $application['seasonal_intro'] : $application['application_intro']))
                    <p class="body-copy mb-6">{{ $isSeasonal ? $application['seasonal_intro'] : $application['application_intro'] }}</p>
                @endif
                @include($isSeasonal ? 'partials.forms.seasonal' : 'partials.forms.internship', ['prefix' => 'apply'])
            </div>
            @if (filled($note['text'] ?? null))
                <p class="body-copy mx-auto mt-6 max-w-3xl text-[0.88rem]">{{ $note['text'] }}</p>
            @endif
        </div>
    </section>

    @if ($otherProgrammes->isNotEmpty())
        <section class="section-pad">
            <div class="wrap">
                <x-section-heading :eyebrow="$labels['others_eyebrow']" :title="$labels['others_title']" :link="route('internships')" :link-label="$labels['others_button']"/>
                <div class="internship-grid">
                    @foreach ($otherProgrammes as $other)
                        <a class="trip-tile is-destination" href="{{ route('internships.show', $other['slug']) }}">
                            <img class="trip-tile-img" loading="lazy" alt="{{ $other['alt'] ?? '' }}" {{ \App\Cms\WebPhoto::attributes($other['image']) }}{{ \App\Cms\Media::style($other, 'image') }}>
                            <span class="trip-tile-body">
                                <span class="trip-tile-title">{{ $other['country'] }}</span>
                                <span class="trip-tile-text">{{ $other['summary'] ?? '' }}</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
