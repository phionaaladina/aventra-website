@extends('layouts.app')

@section('title', 'Our Services | Aventra International Agency')
@section('description', 'Air ticketing, visa application assistance, hotel bookings, airport transfers, tour packages and safaris from Aventra in Kampala, Uganda.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'kampala-city-skyline-at-sunset.jpg',
        'position' => 'center 55%',
        'alt' => 'Kampala city skyline glowing at sunset',
        'eyebrow' => 'Practical support for every journey',
        'title' => 'Our Services',
        'text' => 'From your first flight enquiry to accommodation and travel planning, find the service that fits your next step.',
    ])
    @include('sections.services')
    @include('sections.airlines')
    @include('sections.cta')
@endsection
