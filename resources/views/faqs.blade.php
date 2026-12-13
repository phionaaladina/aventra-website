@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @includeWhen($page->shows('faqs'), 'sections.faqs')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
