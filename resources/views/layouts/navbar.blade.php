<div class="sticky-top">
    <div class="bg-light">
        <div class="container">
            <div class="row py-2">
                <div class="col-lg-4 col-sm-4 logo d-flex align-items-center gap-3 mb-3 mb-lg-0 mb-md-0">
                    <img src="{{ asset(get_my_app_config('logo')) }}">
                    <div class="d-flex flex-column">
                        <h1>{!! get_my_app_config('nama_dprd') !!}</h1>
                    </div>
                </div>
                <div
                    class="col-lg-3 col-sm-4 contact d-flex align-items-center gap-3 mb-3 mb-lg-0 mb-md-0 ms-3 ms-lg-0 ms-md-0 ms-sm-0">
                    <i class="fa fa-envelope icon"></i>
                    <div class="d-flex flex-column">
                        <span class="text-muted">Punya Pertanyaan?</span>
                        <span>{{ get_my_app_config('email') }}</span>
                    </div>
                </div>
                <div
                    class="col-lg-3 col-sm-4 contact d-flex align-items-center gap-3 mb-3 mb-lg-0 mb-md-0 ms-3 ms-lg-0 ms-md-0 ms-sm-0">
                    <i class="fa fa-phone icon"></i>
                    <div class="d-flex flex-column">
                        <span class="text-muted">Telpon</span>
                        <span>{{ get_my_app_config('telpon') }}</span>
                    </div>
                </div>
                <!-- <div
                    class="col-lg-2 col-sm-4 social d-flex align-items-center gap-3 mb-3 mb-lg-0 mb-md-0 ms-3 ms-lg-0 ms-md-0 ms-sm-0">
                    <a href="{{ get_my_app_config('link_facebook') }}"><i class="fa-brands fa-facebook icon"></i></a>
                    <a href="{{ get_my_app_config('link_twitter') }}"><i class="fa-brands fa-twitter icon"></i></a>
                    <a href="{{ get_my_app_config('link_instagram') }}"><i class="fa-brands fa-instagram icon"></i></a>
                    <a href="{{ get_my_app_config('link_youtube') }}"><i class="fa-brands fa-youtube icon"></i></a>
                </div> -->
            </div>
        </div>
    </div>
    <nav class="shadow my-navbar navbar navbar-expand-lg navbar-dark my-bg py-3">
        <div class="container">
            <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false"
                aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item mx-3">
                        <a class="nav-link @if (request()->routeIs('home')) active @endif"
                            href="{{ route('home') }}">Home</a>
                    </li>
                    <li class="nav-item mx-3">
                        <a class="nav-link @if (request()->routeIs('predict.*')) active @endif"
                            href="{{ route('predict.index') }}">Kategori Rekomendasi Perbaikan Desa</a>
                    </li>
                    <li class="nav-item mx-3">
                        <a class="nav-link @if (request()->routeIs('about')) active @endif"
                            href="{{ route('about') }}">About</a>
                    </li>
                </ul>
                <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link btn btn-outline-light my-btn btn-rounded p-2 px-4"
                            href="{{ route('login') }}">Login
                            Admin</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

</div>
