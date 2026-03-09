@extends('frontend.layouts.app')

@section('title','Home')

@section('content')

{{-- HERO --}}
<section class="hero" data-aos="fade-up">

</section>

<div class="divider"></div>

{{-- INTRO --}}
<section class="intro" data-aos="fade-up">

<h2>ARTISTS; MASTERPIECES IN MOTION</h2>
<p>Crafting Dreams into Stunning, Wearable Art.</p>

</section>

<div class="divider"></div>

{{-- ARTISTS --}}
<section class="artists">

<div class="artist-grid">

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist1.jpg') }}">
</div>

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist2.jpg') }}">
</div>

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist3.jpg') }}">
</div>

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist4.jpg') }}">
</div>

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist5.jpg') }}">
</div>

<div class="artist" data-aos="zoom-in">
<img src="{{ asset('images/artist6.jpg') }}">
</div>

</div>

</section>

{{-- SERVICES --}}
<section class="services" data-aos="fade-up">

<h2>SERVICES</h2>

<div class="tabs">
<span>TATTOOS</span>
<span>COSMETIC</span>
</div>

</section>

{{-- OUR WORKS --}}
<section class="works">

<h2 data-aos="fade-up">OUR WORKS</h2>

<div class="works-grid">

<img src="{{ asset('images/work1.jpg') }}" data-aos="fade-up">
<img src="{{ asset('images/work2.jpg') }}" data-aos="fade-up">
<img src="{{ asset('images/work3.jpg') }}" data-aos="fade-up">

</div>

</section>

{{-- FOOTER --}}
<footer>

<div class="footer-grid">

<div data-aos="fade-up">
<h3>LOCATION</h3>

<iframe src="https://maps.google.com/maps?q=manila&t=&z=13&ie=UTF8&iwloc=&output=embed"></iframe>
</div>

<div data-aos="fade-up">
<h3>INK & CO</h3>
<p>Professional Tattoo Studio</p>
</div>

<div data-aos="fade-up">
<h3>HOURS</h3>
<p>Mon - Sat</p>
<p>10:00 AM - 8:00 PM</p>
</div>

</div>

</footer>

@endsection