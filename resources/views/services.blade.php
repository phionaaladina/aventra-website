@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.flight-quote', ['prefix' => 'services-flight'])
    @includeWhen($page->shows('services'), 'sections.services')
    @includeWhen(\App\Models\Page::site()->shows('airlines'), 'sections.airlines')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
