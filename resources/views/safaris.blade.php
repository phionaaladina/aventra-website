@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.safaris')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
