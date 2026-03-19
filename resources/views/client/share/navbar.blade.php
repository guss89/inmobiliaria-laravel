<!-- Header/Navbar -->
<nav class="navbar navbar-default navbar-trans navbar-expand-lg fixed-top">
    <div class="container">
        <button class="navbar-toggler collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#navbarDefault" aria-controls="navbarDefault" aria-expanded="false" aria-label="Toggle navigation">
            <span></span>
            <span></span>
            <span></span>
        </button>
        <a class="navbar-brand text-brand" href="{{ route('inicio') }}">H E C <span class="color-b">S A N</span></a>

        <div class="navbar-collapse collapse justify-content-center" id="navbarDefault">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('inicio')) active @else '' @endif" href="{{ route('inicio') }}">Inicio</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('propiedades.*')) active @else '' @endif" href="{{ route('propiedades.inicio') }}">Propiedades</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('nosotros')) active @else '' @endif" href="{{ route('nosotros') }}">Nosotros</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link @if (request()->routeIs('contacto')) active @else '' @endif" href="{{ route('contacto') }}">Contacto</a>
                </li>
            </ul>
        </div>

        <button type="button" class="btn btn-b-n navbar-toggle-box navbar-toggle-box-collapse" data-bs-toggle="collapse" data-bs-target="#navbarTogglerDemo01">
            <i class="bi bi-search"></i>
        </button>
    </div>
</nav>
<!-- End Header/Navbar -->