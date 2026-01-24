@extends('layouts.app')

@section('content')

    @include('sections.hero')

    @include('sections.about')

    @include('sections.services')

    @include('sections.portfolio')
    
    {{-- Anda juga bisa membuat file sections/testimonials.blade.php dan sections/faq.blade.php dengan cara yang sama --}}

    @include('sections.contact')

@endsection