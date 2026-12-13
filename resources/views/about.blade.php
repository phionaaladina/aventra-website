@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.about')
    @includeWhen($page->shows('how'), 'sections.how-we-work')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
