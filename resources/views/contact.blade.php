@extends('layouts.app')

@section('title', 'Contact Us | Aventra International Agency')
@section('description', 'Contact Aventra International Agency Ltd in Ntinda, Kampala by phone, email, WhatsApp or the online enquiry form.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'professionals-discussing-plans-in-a-modern-office.jpg',
        'alt' => 'Professionals discussing plans in a modern office',
        'eyebrow' => 'Let’s talk about your plans',
        'title' => 'Contact Us',
        'text' => 'Tell us what you would like to explore. Aventra can help you understand the next practical step.',
    ])
    @include('sections.contact')
@endsection
