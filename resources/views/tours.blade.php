@extends('layouts.app')

@section('title', 'Tour Packages | Aventra International Agency')
@section('description', 'Holiday tour packages to Zanzibar, Dubai, the Maldives, Seychelles, Thailand, Egypt, Mauritius, Georgia and more, arranged by Aventra in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'thailand.jpg',
        'position' => 'center 52%',
        'alt' => 'Wooden longtail boat on a white-sand beach below limestone cliffs in Thailand',
        'eyebrow' => 'Holidays shaped around you',
        'title' => 'Tour Packages',
    ])
    @include('sections.tours')
    @include('sections.cta', [
        'background' => 'maldives-aerial.jpg',
        'position' => '50% 62%',
        'credit' => 'Photo: Matheenfaiz, CC BY-SA 4.0',
        'title' => 'Ready for your next holiday?',
        'text' => 'Share your dream destination, travel dates and group size, and we will send you a tailored holiday quotation.',
        'button' => 'Plan My Holiday',
        'interest' => 'Tour Packages',
    ])
@endsection
