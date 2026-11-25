@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.flight-quote', ['prefix' => 'services-flight'])
    @include('sections.services')
    @include('sections.airlines')
    @include('sections.cta')
@endsection
