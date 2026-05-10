@extends('layouts.web')

@section('title', 'Home')

@section('content')

{{-- Page Level Alpine --}}
<div x-data="{
  cart:false, cartN:3, menu:false, search:false,
  toast:false, toastMsg:'',
  fire(m){this.toastMsg=m;this.toast=true;setTimeout(()=>this.toast=false,2800)},
  addToCart(){this.cartN++;this.fire('Added to bag ✦')}
}">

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