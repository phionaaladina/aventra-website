@extends('layouts.app')

@section('title', 'Tour Packages | Aventra International Agency')
@section('description', 'Holiday tour packages to Zanzibar, Dubai, the Maldives, Seychelles, Thailand, Egypt, Mauritius, Georgia and more, arranged by Aventra in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'video' => 'hero.mp4', // Placeholder video: swap for a page-specific clip
        'image' => 'zanzibar-coast-with-turquoise-water-white-sand-and.jpg',
        'alt' => 'Zanzibar coast with turquoise water, white sand and palms',
        'eyebrow' => 'Holidays shaped around you',
        'title' => 'Tour Packages',
        'text' => 'Choose a destination, share your dates and group size, and we will check availability and send a tailored quotation.',
    ])
    @include('sections.tours')
    @include('sections.cta')
@endsection
