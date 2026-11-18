@extends('layouts.app')

@section('title', 'Study Abroad | Aventra International Agency')
@section('description', 'Study abroad guidance, China scholarships, IELTS preparation, hospitality and agriculture internships and careers abroad with Aventra International Agency in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'students-walking-together-on-a-university-campus.jpg',
        'position' => 'center 30%',
        'alt' => 'Four smiling students from different backgrounds walking together on a university campus with their notebooks',
        'eyebrow' => 'Your education, beyond borders',
        'title' => 'Study Abroad',
    ])
    @include('sections.study-abroad')
    @include('sections.careers')
    @include('sections.cta', [
        'background' => 'adults-studying-in-a-modern-library.jpg',
        'title' => 'Ready to study abroad?',
        'text' => 'Talk to us about the course and country you have in mind, and we will help you prepare your application and plan your move.',
        'button' => 'Start My Application',
        'interest' => 'Study Abroad',
    ])
@endsection
