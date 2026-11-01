@extends('layouts.app')

@section('title', 'Programs | Aventra International Agency')
@section('description', 'Study abroad, China scholarships, agriculture paid internships in Europe, IELTS preparation and international career opportunities with Aventra.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'adults-studying-in-a-modern-library.jpg',
        'alt' => 'Adults studying in a modern library',
        'eyebrow' => 'Explore what is possible',
        'title' => 'Our Programs',
        'text' => 'Explore four distinct routes: international education, practical farm internships, English language preparation and international career opportunities.',
    ])
    @include('sections.programs')
    @include('sections.cta')
@endsection
