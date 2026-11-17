@extends('layouts.app')

@section('title', 'Safaris | Aventra International Agency')
@section('description', 'Wildlife safaris in Uganda, Kenya and Rwanda, including Murchison Falls, Queen Elizabeth, Bwindi and the Masai Mara, arranged by Aventra.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'lion2.webp',
        'position' => '60% 35%',
        'alt' => 'Lion and lioness resting together on a rock',
        'eyebrow' => 'Wildlife and wild places',
        'title' => 'Safaris',
        'text' => 'Gorillas, game drives and great waterfalls. Tell us when you would like to travel and we will check availability and pricing.',
    ])
    @include('sections.safaris')
    @include('sections.cta', [
        'background' => 'tiger.jpg',
        'position' => '60% 30%',
        'title' => 'Ready for your next wildlife adventure?',
        'text' => 'Tell us the parks and animals you would love to see, your dates and group size, and we will put together a safari quotation for you.',
        'button' => 'Plan My Safari',
        'interest' => 'Safaris',
    ])
@endsection
