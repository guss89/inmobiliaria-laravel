@extends('layouts.index')

@section('content')
<main id="main">

<!-- Intro Single -->
<section class="intro-single">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-8">
                <div class="title-single-box">
                    <h1 class="title-single">{{ $data->nombre }}</h1>
                    <span class="color-text-a">{{ $data->tipoPropiedad->concepto }}</span>
                </div>
            </div>
            <div class="col-md-12 col-lg-4">
                <nav aria-label="breadcrumb" class="breadcrumb-box d-flex justify-content-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"> <a href="{{ route('inicio') }}">Inicio</a> </li>
                        <li class="breadcrumb-item"> <a href="{{ route('propiedades.inicio') }}">Propiedades</a> </li>
                        <li class="breadcrumb-item active" aria-current="page"> {{ $data->nombre }} </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- End Intro Single-->

<!-- Property Single -->
<section class="property-single nav-arrow-b">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div id="property-single-carousel" class="swiper">
                    <div class="swiper-wrapper">
                        @foreach($data->imagenes AS $imagen)
                          <div class="carousel-item-b swiper-slide">
                            <img src="{{ url($imagen->path . $imagen->url) }}" alt="">
                          </div>
                        @endforeach
                    </div>
                </div>
                <div class="property-single-carousel-pagination carousel-pagination"></div>
            </div>
        </div>

      <div class="row mt-2">
          <div class="col-sm-12">

              <div class="row justify-content-between">
                  <div class="col-md-7 col-lg-7 section-md-t3">
                      <!-- Caracteristicas -->
                      <div class="row">
                          <div class="col-sm-12">
                              <div class="title-box-d">
                                  <h3 class="title-d">Descripción</h3>
                              </div>
                          </div>
                      </div>
                      <div class="property-description">
                          {!! $data->caracteristicas !!}
                      </div>

                      <!-- Servicios -->
                      <div class="row section-t3">
                          <div class="col-sm-12">
                              <div class="title-box-d">
                                  <h3 class="title-d">Servicios</h3>
                              </div>
                          </div>
                      </div>
                      <div class="amenities-list color-text-a">
                          <ul class="list-a no-margin">
                            @foreach($data->servicios AS $servicio)
                              <li>{{ $servicio->concepto }}</li>
                            @endforeach
                          </ul>
                      </div>
                  </div>
                  <div class="col-md-5 col-lg-4 bg-light-subtle">
                      <div class="property-summary">
                          <!-- <div class="row">
                              <div class="col-sm-12">
                                  <div class="title-box-d section-t4">
                                      <h3 class="title-d">Resumen</h3>
                                  </div>
                              </div>
                          </div> -->
                          <div class="summary-list mt-4">
                              <ul class="list">
                                  <li class="d-flex justify-content-between mb-2">
                                      <strong>Modalidad:</strong>
                                      <span>{{ $data->modalidad->concepto }}</span>
                                  </li>
                                  <li class="d-flex justify-content-between mb-2">
                                      <strong>Regimen:</strong>
                                      <span>{{ $data->regimen->concepto }}</span>
                                  </li>
                                  <li class="d-flex justify-content-between mb-2">
                                      <strong>Domicilio:</strong>
                                      <a href="{{ $data->url }}" target="_blank">{{ $data->domicilio }}</a>
                                  </li>
                              </ul>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          <!-- <div class="col-md-10 offset-md-1">
            <ul class="nav nav-pills-a nav-pills mb-3 section-t3" id="pills-tab" role="tablist">
              <li class="nav-item">
                <a class="nav-link active" id="pills-video-tab" data-bs-toggle="pill" href="#pills-video" role="tab" aria-controls="pills-video" aria-selected="true">Video</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="pills-plans-tab" data-bs-toggle="pill" href="#pills-plans" role="tab" aria-controls="pills-plans" aria-selected="false">Floor Plans</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" id="pills-map-tab" data-bs-toggle="pill" href="#pills-map" role="tab" aria-controls="pills-map" aria-selected="false">Ubication</a>
              </li>
            </ul>
            <div class="tab-content" id="pills-tabContent">
              <div class="tab-pane fade show active" id="pills-video" role="tabpanel" aria-labelledby="pills-video-tab">
                <iframe src="https://player.vimeo.com/video/73221098" width="100%" height="460" frameborder="0" webkitallowfullscreen mozallowfullscreen allowfullscreen></iframe>
              </div>
              <div class="tab-pane fade" id="pills-plans" role="tabpanel" aria-labelledby="pills-plans-tab">
                <img src="assets/img/plan2.jpg" alt="" class="img-fluid">
              </div>
              <div class="tab-pane fade" id="pills-map" role="tabpanel" aria-labelledby="pills-map-tab">
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3022.1422937950147!2d-73.98731968482413!3d40.75889497932681!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c25855c6480299%3A0x55194ec5a1ae072e!2sTimes+Square!5e0!3m2!1ses-419!2sve!4v1510329142834" width="100%" height="460" frameborder="0" style="border:0" allowfullscreen></iframe>
              </div>
            </div>
          </div> -->
          <div class="col-md-12">
            <div class="row section-t3">
              <div class="col-sm-12">
                <div class="title-box-d">
                  <h3 class="title-d">Contact Agent</h3>
                </div>
              </div>
            </div>
            <div class="row">
              <div class="col-md-6 col-lg-4">
                <img src="assets/img/agent-4.jpg" alt="" class="img-fluid">
              </div>
              <div class="col-md-6 col-lg-4">
                <div class="property-agent">
                  <h4 class="title-agent">Anabella Geller</h4>
                  <p class="color-text-a">
                    Nulla porttitor accumsan tincidunt. Vestibulum ac diam sit amet quam vehicula elementum sed sit amet
                    dui. Quisque velit nisi,
                    pretium ut lacinia in, elementum id enim.
                  </p>
                  <ul class="list-unstyled">
                    <li class="d-flex justify-content-between">
                      <strong>Phone:</strong>
                      <span class="color-text-a">(222) 4568932</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <strong>Mobile:</strong>
                      <span class="color-text-a">777 287 378 737</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <strong>Email:</strong>
                      <span class="color-text-a">annabella@example.com</span>
                    </li>
                    <li class="d-flex justify-content-between">
                      <strong>Skype:</strong>
                      <span class="color-text-a">Annabela.ge</span>
                    </li>
                  </ul>
                  <div class="socials-a">
                    <ul class="list-inline">
                      <li class="list-inline-item">
                        <a href="#">
                          <i class="bi bi-facebook" aria-hidden="true"></i>
                        </a>
                      </li>
                      <li class="list-inline-item">
                        <a href="#">
                          <i class="bi bi-twitter" aria-hidden="true"></i>
                        </a>
                      </li>
                      <li class="list-inline-item">
                        <a href="#">
                          <i class="bi bi-instagram" aria-hidden="true"></i>
                        </a>
                      </li>
                      <li class="list-inline-item">
                        <a href="#">
                          <i class="bi bi-linkedin" aria-hidden="true"></i>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="col-md-12 col-lg-4">
                <div class="property-contact">
                  <form class="form-a">
                    <div class="row">
                      <div class="col-md-12 mb-1">
                        <div class="form-group">
                          <input type="text" class="form-control form-control-lg form-control-a" id="inputName" placeholder="Name *" required>
                        </div>
                      </div>
                      <div class="col-md-12 mb-1">
                        <div class="form-group">
                          <input type="email" class="form-control form-control-lg form-control-a" id="inputEmail1" placeholder="Email *" required>
                        </div>
                      </div>
                      <div class="col-md-12 mb-1">
                        <div class="form-group">
                          <textarea id="textMessage" class="form-control" placeholder="Comment *" name="message" cols="45" rows="8" required></textarea>
                        </div>
                      </div>
                      <div class="col-md-12 mt-3">
                        <button type="submit" class="btn btn-a">Send Message</button>
                      </div>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
      </div>
    </div>
</section>
<!-- End Property Single-->

</main><!-- End #main -->
@endsection

@push('scripts')
    <script src="{{ url('js/client/slider.js') }}"></script>
    <script src="{{ url('js/client/detail.js') }}"></script>
@endpush