@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.tours')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
