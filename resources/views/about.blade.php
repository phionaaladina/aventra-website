@extends('layouts.app')

@section('title', 'About Us | Aventra International Agency')
@section('description', 'Learn about Aventra International Agency Ltd, a Kampala-based education, travel and career consultancy, and how we support clients step by step.')

@section('content')
    @include('partials.page-hero', [
        'video' => 'hero.mp4', // Placeholder video: swap for a page-specific clip
        'image' => 'passport-globe-and-suitcase-representing-travel-pr.jpg',
        'alt' => 'Passport, globe and suitcase representing travel preparation',
        'eyebrow' => 'Who we are',
        'title' => 'About Us',
        'text' => 'A Kampala-based education, travel and career consultancy helping students, professionals and travellers pursue opportunities beyond borders.',
    ])
    @include('sections.about')
    @include('sections.how-we-work')
    @include('sections.cta')
@endsection
