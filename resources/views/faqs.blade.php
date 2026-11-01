@extends('layouts.app')

@section('title', 'FAQs | Aventra International Agency')
@section('description', 'Answers to common questions about Aventra programs, scholarships, internships, visas and travel services.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'open-passport-with-travel-stamps.jpg',
        'alt' => 'Open passport with travel stamps',
        'eyebrow' => 'Clear answers',
        'title' => 'Frequently Asked Questions',
        'text' => 'Common questions about our programs, scholarships, internships, visas and travel services.',
    ])
    @include('sections.faqs')
    @include('sections.cta')
@endsection
