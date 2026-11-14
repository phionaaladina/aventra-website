@extends('layouts.app')

@section('title', 'Study Abroad | Aventra International Agency')
@section('description', 'Study abroad guidance, China scholarship opportunities and IELTS preparation with Aventra International Agency in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'students-walking-together-on-a-university-campus.jpg',
        'alt' => 'Students walking together on a university campus',
        'eyebrow' => 'Your education, beyond borders',
        'title' => 'Study Abroad',
        'text' => 'University admissions, scholarships, IELTS preparation and visa guidance, from choosing a course to arriving on campus.',
    ])
    @include('sections.study-abroad')
    @include('sections.cta')
@endsection
