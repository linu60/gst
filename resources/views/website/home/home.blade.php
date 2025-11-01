@extends('components.layouts.app')

@section('title', 'Home')

@section('content')
    {{-- ✅ Header --}}


    {{-- ✅ Banner Section --}}
    @include('website.home.banner-section')

    {{-- ✅ Stats Section --}}
    @include('website.home.stats-section')

    {{-- ✅ Professional Services --}}
    @include('website.home.professional-services-section')

    {{-- ✅ Testimonials Section --}}
    @include('website.home.testimonials-section')

    {{-- ✅ Footer --}}
@endsection
