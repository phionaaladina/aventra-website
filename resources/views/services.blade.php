@extends('layouts.app')

@section('title', 'Our Services | Aventra International Agency')
@section('description', 'Air ticketing, visa application assistance, hotel bookings, airport transfers, tour packages and safaris from Aventra in Kampala, Uganda.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'travel.jpg',
        'position' => '85% 40%',
        'alt' => 'Blue suitcase with passport and tickets beside an aircraft and world landmarks',
        'eyebrow' => 'Practical support for every journey',
        'title' => 'Our Services',
        'text' => 'From your first flight enquiry to accommodation and travel planning, find the service that fits your next step.',
    ])
    @include('sections.services')
    @include('sections.airlines')
    @include('sections.cta', [
        'background' => 'taxis-lined-up-at-an-airport-transport-hub.jpg',
        'position' => '60% 55%',
        'title' => 'Need help with your next trip?',
        'text' => 'From flights and visas to hotels and airport transfers, tell us what you need and we will take care of the details.',
        'button' => 'Request a Service',
        'interest' => 'Travel services',
    ])
@endsection
