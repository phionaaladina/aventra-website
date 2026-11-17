@extends('layouts.app')

@section('title', 'About Us | Aventra International Agency')
@section('description', 'Learn about Aventra International Agency Ltd, a Kampala-based education, travel and career consultancy, and how we support clients step by step.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'about-hero.jpg',
        'position' => 'center 30%',
        'alt' => 'Two smiling young professionals reviewing plans on a tablet outside an office',
        'eyebrow' => 'Who we are',
        'title' => 'About Us',
        'text' => 'A Kampala-based education, travel and career consultancy helping students, professionals and travellers pursue opportunities beyond borders.',
    ])
    @include('sections.about')
    @include('sections.how-we-work')
    @include('sections.cta', [
        'image' => 'travel1.jpg',
        'title' => 'Start your journey with Aventra',
        'text' => 'Whether you are planning to study, work or travel abroad, talk to our Kampala team and we will guide you from the very first step.',
        'button' => 'Talk to Our Team',
    ])
@endsection
