@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @php($intro = $page->section('intro'))
    @php($note = $page->section('note'))
    <section id="programmes" class="section-pad">
        <div class="wrap">
            <x-section-heading :title="$intro['title']" :intro="$intro['intro']"/>
            {{-- One wide row per programme, with the photo on alternating sides, each opening that programme's own page --}}
            @foreach (\App\Cms\Internships::programmes() as $programme)
                <x-package-row
                    :title="$programme['country']" :text="$programme['summary'] ?? ''"
                    :image="$programme['image']" :frame="\App\Cms\Media::style($programme, 'image')" :alt="$programme['alt'] ?? ''"
                    :inset="filled($programme['inset'] ?? null) ? $programme['inset'] : null" :inset-alt="$programme['inset_alt'] ?? ''" :inset-frame="\App\Cms\Media::style($programme, 'inset')"
                    :href="route('internships.show', $programme['slug'])" :button="$page->section('labels')['programme_button']" :flip="$loop->even" />
            @endforeach
            @if (filled($note['text'] ?? null))
                <p class="body-copy mt-8 text-[0.88rem]">{{ $note['text'] }}</p>
            @endif
        </div>
    </section>
@endsection
