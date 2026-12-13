@extends('layouts.app')

@section('content')
    @include('partials.page-hero')
    @include('sections.study-abroad')
    @includeWhen($page->shows('internships'), 'sections.careers')
    @includeWhen($page->shows('cta'), 'sections.cta')
@endsection
