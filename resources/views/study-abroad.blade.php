@extends('layouts.app')

@section('title', 'Study Abroad | Aventra International Agency')
@section('description', 'Study abroad guidance, China scholarships, IELTS preparation, hospitality and agriculture internships and careers abroad with Aventra International Agency in Kampala.')

@section('content')
    @include('partials.page-hero', [
        'video' => 'hero.mp4', // Placeholder video: swap for a page-specific clip
        'image' => 'students-walking-together-on-a-university-campus.jpg',
        'alt' => 'Students walking together on a university campus',
        'eyebrow' => 'Your education, beyond borders',
        'title' => 'Study Abroad',
        'text' => 'University admissions, scholarships, IELTS preparation, internships and careers abroad, from your first consultation to arrival.',
    ])
    @include('sections.study-abroad')
    @include('sections.careers')
    @include('sections.cta')
@endsection
