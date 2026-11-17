@extends('layouts.app')

@section('title', 'Study Abroad | Aventra International Agency')
@section('description', 'Study abroad guidance, China scholarships, IELTS preparation, hospitality and agriculture internships and careers abroad with Aventra International Agency in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'students-hero.jpg',
        'alt' => 'Three students reading through books and notes together on campus',
        'eyebrow' => 'Your education, beyond borders',
        'title' => 'Study Abroad',
        'text' => 'University admissions, scholarships, IELTS preparation, internships and careers abroad, from your first consultation to arrival.',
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
