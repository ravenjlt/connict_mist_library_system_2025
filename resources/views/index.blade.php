@extends('main_frontend.sections.main_frontend')
@section('content2')
    @include('main_frontend.sections.header')
    @if (session('active_page') == 1)
        @include('main_frontend.sections.main_page')
    @elseif(session('active_page') == 2)
        @include('main_frontend.sections.catalog')
    @elseif(session('active_page') == 3)
        @include('main_frontend.sections.about')
    @elseif(session('active_page') == 4)
        @include('main_frontend.sections.main_online_resources')
    @endif
@endsection
