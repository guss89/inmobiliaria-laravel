@extends('layouts.index')

@section('content')
<main id="main">

<!-- Intro Single -->
<section class="intro-single">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-8">
                <div class="title-single-box">
                    <h1 class="title-single">Propiedades</h1>
                    <!-- <span class="color-text-a">Grid Properties</span> -->
                </div>
            </div>
            <div class="col-md-12 col-lg-4">
                <nav aria-label="breadcrumb" class="breadcrumb-box d-flex justify-content-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"> <a href="{{ route('inicio') }}">Inicio</a> </li>
                        <li class="breadcrumb-item active" aria-current="page"> Propiedades </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- End Intro Single-->

<!-- ======= Property Grid ======= -->
<section class="property-grid grid">
    <div class="container">
        <div class="row">
            <div class="col-sm-12">
                <div class="grid-option">
                    <form>
                        <select class="custom-select">
                            <option selected>All</option>
                            <option value="1">New to Old</option>
                            <option value="2">For Rent</option>
                            <option value="3">For Sale</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div id="content" class="row properties-list"></div>

        <div class="row">
            <div class="col-sm-12">
                <div id="list" class="pagination-js"></div>
            </div>
        </div>

    </div>
</section><!-- End Property Grid Single-->

</main><!-- End #main -->
@endsection

@push('scripts')
    <script src="{{ url('js/client/pagination.js') }}"></script>
    <script src="{{ url('js/client/properties.js') }}"></script>
@endpush
