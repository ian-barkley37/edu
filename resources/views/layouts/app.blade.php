
@include('_header', [
    // Pass any variables required by the header here
])
<body class="{{ $config->force_dark_mode ?? '' }} {{ $mobile_bg ?? '' }} {{ ($bg_white ?? false) || ($embed_chat ?? false) ? 'bg-white' : '' }}">

@if($config->maintenance_mode && session('admin_id'))
    <div class="maintenance-mode">{{ __('maintenance_mode') }}</div>
@endif

<div id="app">
@can('Manage Prompts')
<h1> PERMISSIONS ARE WORKING</h1>
@endcan

@unless(isset($no_header) && $no_header)
        <header @isset($header_min) class="header-min" @endisset>
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-3 col-6 d-flex justify-content-md-start">
                        <a href="{{ url('/') }}"><img src="{{ asset('public_uploads/'.$theme->image_logo) }}" alt="{{ $theme->company_name }}" title="{{ $theme->company_name}}" id="logo"></a>
                    </div>
                    <div class="col-lg-9 col-md-9 col-6 d-flex justify-content-end">
                        <nav class="navbar navbar-expand-lg navbar-light nav-mobile">
                            <button class="navbar-toggler ms-auto custom-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#navbarOffcanvas" aria-controls="navbarOffcanvas">
                                <i class="bi bi-list fs-1"></i>
                            </button>
                            <div class="offcanvas offcanvas-custom offcanvas-end" tabindex="-1" id="navbarOffcanvas" aria-labelledby="navbarOffcanvasLabel">
                                <div class="d-lg-none">
                                    <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="offcanvas-body">
                                    <ul class="navbar-nav primary-menu">
                                        @foreach ($menus->getListPosition('Header') as $showMenuHeader)
                                            <li class="nav-item"><a class="nav-link nav-link-effect" href="{{ url($showMenuHeader->slug) }}">{{ $showMenuHeader->name }}</a></li>
                                        @endforeach

                                                @guest
                                                    @if (Route::has('login'))

                                                        <li class="nav-item">
                                                            <a class="nnav-link btn btn-sign-up" href="{{ route('login') }}"><i class="bi bi-box-arrow-in-right fs-5"></i>{{ __('Login') }}</a>
                                                        </li>
                                                    @endif

                                                    @if (Route::has('register'))
                                                            <li class="nav-item">
                                                                <a class="nav-link btn btn-sign-in" href="{{ route('register') }}"><i class="bi bi-person-circle fs-5"></i> {{ __('sign_in') }}</a>
                                                            </li>
                                                    @endif





                                        @else
                                                <li class="nav-item dropdown">
                                                    <a id="navbarDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false" v-pre>
                                                        {{ Auth::user()->name }}
                                                    </a>

                                                    <div class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                                        <a class="dropdown-item" href="{{ route('logout') }}"
                                                           onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();">
                                                            {{ __('Logout') }}
                                                        </a>

                                                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                                            @csrf
                                                        </form>
                                                    </div>
                                                </li>

                                            <li class="nav-item">
                                                <a class="nav-link btn btn-sign-in" href="{{ url('/panel') }}"><i class="bi bi-person-circle fs-5"></i> {{ __('my_panel') }}</a>
                                            </li>
                                            @if (!$config->free_mode)
                                                <a class="text-decoration-none" href="{{ url('/panel') }}"><span class="my-credits">{{ __('my_credits') }}: {{ number_format(Auth::user()->credits, 0, '.', ',') }}</span></a>
                                            @endif
                                        @endif
                                    </ul>
                                </div>
                            </div>
                        </nav>
                        @if (isset($config->allow_dark_mode) && $config->allow_dark_mode && !empty($hellisfrozenover))
                            <div class="theme-icon" id="toggle-button">
                                <i class="bi bi-sun fs-4" id="theme-icon"></i>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </header>
@endunless




        <main class="py-4">
            @yield('content')
        </main>

@include('_footer', [
// Pass any variables required by the header here
])
