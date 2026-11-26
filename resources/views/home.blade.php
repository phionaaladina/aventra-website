@extends('layouts.app')

@section('content')
    @include('sections.home')
    @include('sections.flight-quote', ['prefix' => 'home-flight'])
    @include('sections.home-services')
    @include('sections.home-safari-spotlight')
    @include('sections.home-trips')
    @include('sections.home-gorillas')
    @include('sections.home-more')
    @include('sections.highlights')
    @include('sections.airlines')
    @include('sections.home-banner')
@endsection
