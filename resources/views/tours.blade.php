@extends('layouts.app')

@section('title', 'Tour Packages | Aventra International Agency')
@section('description', 'Holiday tour packages to Zanzibar, Dubai, the Maldives, Seychelles, Thailand, Egypt, Mauritius, Georgia and more, arranged by Aventra in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'tiger.jpg',
        'position' => '56% 35%',
        'alt' => 'Tiger resting in tall golden grass and looking towards the camera',
        'eyebrow' => 'Holidays shaped around you',
        'title' => 'Tour Packages',
        'text' => 'Choose a destination, share your dates and group size, and we will check availability and send a tailored quotation.',
    ])
    @include('sections.tours')
    @include('sections.cta', [
        'image' => 'open-passport-with-travel-stamps.jpg',
        'title' => 'Ready for your next holiday?',
        'text' => 'Share your dream destination, travel dates and group size, and we will send you a tailored holiday quotation.',
        'button' => 'Plan My Holiday',
        'interest' => 'Tour Packages',
    ])
@endsection
