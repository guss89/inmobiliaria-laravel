@extends('layouts.index')

@section('content')

<!-- Intro Section -->
<div class="intro intro-carousel swiper position-relative">
    <div class="swiper-wrapper" id="slider-wrapper"></div>
    <div class="swiper-pagination"></div>
</div>
<!-- End Intro Section -->

<main id="main">
    <!-- Latest Properties Section -->
    <!-- <section class="section-property section-t8">
    <div class="container">
        <div class="row">
        <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
            <div class="title-box">
                <h2 class="title-a">Los más visitados:</h2>
            </div>
            <div class="title-link">
                <a href="propiedades">Todas las Propiedades
                <span class="bi bi-chevron-right"></span>
                </a>
            </div>
            </div>
        </div>
        </div>

        <div id="property-carousel" class="swiper">
            <div class="swiper-wrapper"> </div>
        </div>
        <div class="propery-carousel-pagination carousel-pagination"></div>

    </div>
    </section> -->
    <!-- End Latest Properties Section -->

    <!-- Latest News Section -->
    <section class="section-news section-t8">
    <div class="container">
        <div class="row">
        <div class="col-md-12">
            <div class="title-wrap d-flex justify-content-between">
            <div class="title-box">
                <h2 class="title-a">Recientes</h2>
            </div>
            <div class="title-link">
                <a href="propiedades">Todas las propiedades
                <span class="bi bi-chevron-right"></span>
                </a>
            </div>
            </div>
        </div>
        </div>

        <div id="news-carousel" class="swiper">
            <div class="swiper-wrapper"> </div>
        </div>
        <div class="news-carousel-pagination carousel-pagination"></div>
    </div>
    </section>
    <!-- End Latest News Section -->
</main>
<!-- End #main -->
@endsection

@push('scripts')
    <script src="{{ url('js/client/slider.js') }}"></script>
    <script src="{{ url('js/client/home.js') }}"></script>
@endpush