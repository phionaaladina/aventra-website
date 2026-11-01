@extends('layouts.app')

@section('title', 'Services | Aventra International Agency')
@section('description', 'Air ticketing, visa application assistance, hotel bookings, travel insurance, safaris and tour packages from Aventra in Kampala, Uganda.')

@section('content')
    @include('partials.page-hero', [
        'image' => 'passengers-waiting-beside-aircraft-at-an-airport-t.jpg',
        'alt' => 'Passengers waiting beside aircraft at an airport terminal',
        'eyebrow' => 'Practical support for every journey',
        'title' => 'Our Services',
        'text' => 'From your first flight enquiry to accommodation and travel planning, find the service that fits your next step.',
    ])
    @include('sections.services')
    @include('sections.packages')
@endsection
