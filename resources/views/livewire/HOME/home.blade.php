@extends('components.layouts.app')

@section('content')
    {{-- ✅ Header --}}
    @include('livewire.HOME.header')

    {{-- ✅ Banner Section --}}
    @include('livewire.HOME.banner-section')

    {{-- ✅ Stats Section --}}
    @include('livewire.HOME.stats-section')

    {{-- ✅ Professional Services --}}
    @include('livewire.HOME.professional-services-section')

    {{-- ✅ Testimonials Section --}}
    @include('livewire.HOME.testimonials-section')

    {{-- ✅ Footer --}}
    @include('livewire.HOME.footer')
@endsection
