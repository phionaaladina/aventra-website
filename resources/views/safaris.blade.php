@extends('layouts.app')

@section('title', 'Safaris | Aventra International Agency')
@section('description', 'Wildlife safaris in Uganda, Kenya and Rwanda, including Murchison Falls, Queen Elizabeth, Bwindi and the Masai Mara, arranged by Aventra.')

@section('content')
    @include('partials.page-hero', [
        'video' => 'hero.mp4', // Placeholder video: swap for a page-specific clip
        'image' => 'safari-vehicles-crossing-an-african-savanna.jpg',
        'alt' => 'Safari vehicles crossing an African savanna',
        'eyebrow' => 'Wildlife and wild places',
        'title' => 'Safaris',
        'text' => 'Gorillas, game drives and great waterfalls. Tell us when you would like to travel and we will check availability and pricing.',
    ])
    @include('sections.safaris')
    @include('sections.cta')
@endsection
