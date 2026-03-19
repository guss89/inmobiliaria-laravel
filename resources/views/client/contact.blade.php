@extends('layouts.index')

@section('content')
<main id="main">

<!-- Intro Single -->
<section class="intro-single">
    <div class="container">
        <div class="row">
            <div class="col-md-12 col-lg-8">
                <div class="title-single-box">
                    <h1 class="title-single">Contáctanos</h1>
                    <!-- <span class="color-text-a"></span> -->
                </div>
            </div>
            <div class="col-md-12 col-lg-4">
                <nav aria-label="breadcrumb" class="breadcrumb-box d-flex justify-content-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"> <a href="{{ route('inicio') }}">Inicio</a> </li>
                        <li class="breadcrumb-item active" aria-current="page"> Contacto </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</section>
<!-- End Intro Single-->

<!-- ======= Contact Single ======= -->
<section class="contact">
    <div class="container">
        <div class="row">
            <div class="col-md-7">
                <form action="{{ route('mensaje') }}" method="POST" role="form" class="php-email-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <input type="text" name="nombre" maxlength="191" class="form-control form-control-lg form-control-a" placeholder="Tu Nombre" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <input type="text" name="telefono" maxlength="191" class="form-control form-control-lg form-control-a" placeholder="Tu Número Telefónico" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <input type="email" name="email" maxlength="191" class="form-control form-control-lg form-control-a" placeholder="Correo Electrónico (opcional)">
                            </div>
                        </div>
                        <div class="col-md-12 mb-3">
                            <div class="form-group">
                                <input type="text" name="asunto" maxlength="191" class="form-control form-control-lg form-control-a" placeholder="Asunto" required>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-group">
                                <textarea name="mensaje" class="form-control" style="resize:none;" cols="45" rows="8" placeholder="Mensaje" required></textarea>
                            </div>
                        </div>
                        <div class="col-md-12 my-3">
                            <div class="mb-3">
                                <div class="loading">Loading</div>
                                <div class="error-message"></div>
                                <div class="sent-message">Tu mensaje ha sido enviado. ¡Gracias!</div>
                            </div>
                        </div>
                        <div class="col-md-12 text-center">
                            <button type="submit" class="btn btn-a">Enviar Mensaje</button>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-md-5 section-md-t3">
                <div class="icon-box section-b2">
                    <div class="icon-box-icon">
                        <span class="bi bi-envelope"></span>
                    </div>
                    <div class="icon-box-content table-cell">
                        <div class="icon-box-title">
                            <h4 class="icon-title">También puedes escribirnos a:</h4>
                        </div>
                        <div class="icon-box-content contact-footer"> </div>
                    </div>
                </div>

                <div class="icon-box">
                    <div class="icon-box-icon">
                        <span class="bi bi-share"></span>
                    </div>
                    <div class="icon-box-content table-cell">
                        <div class="icon-box-title">
                            <h4 class="icon-title">Redes Sociales</h4>
                        </div>
                        <div class="icon-box-content">
                            <div class="socials-footer">
                                <ul class="list-inline"></ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- End Contact Single-->

</main><!-- End #main -->
@endsection
