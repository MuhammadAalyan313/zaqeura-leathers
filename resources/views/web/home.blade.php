@extends('layouts.web')

@section('title', 'Home')

@section('content')

{{-- Page Level Alpine --}}
 

    {{-- ANNOUNCEMENT BAR --}}
    @include('web.sections.announcement')

    {{-- HERO --}}
    @include('web.sections.hero')

    {{-- MARQUEE --}}

    {{-- CATEGORIES --}}
    @include('web.sections.categories')

    <div class="line max-w-[1400px] mx-auto px-6 xl:px-10"></div>

    {{-- PRODUCTS --}}
    @include('web.sections.products')

    {{-- SALE --}}

    {{-- TESTIMONIALS --}}
    @include('web.sections.testimonial')

    {{-- USP --}}
    @include('web.sections.usp')

    <div class="line max-w-[1400px] mx-auto px-6 xl:px-10"></div>

    {{-- NEWSLETTER --}}
    @include('web.sections.newsletter')

</div>

@endsection