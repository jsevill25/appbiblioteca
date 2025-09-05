<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    {{-- Fuente y tema global --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">

    <link href="{{asset('css/font-face.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/fontawesome-7.0.1/css/all.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/mdi-font/css/material-design-iconic-font.min.css')}}" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href="{{asset('vendor/bootstrap-5.3.8.min.css')}}" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href="{{asset('css/aos.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/css-hamburgers/hamburgers.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('css/swiper-bundle-11.2.10.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.css')}}" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href="{{asset('css/theme.css')}}" rel="stylesheet" media="all">
    <style>
         :root{
            /* color vinotinto estándar para toda la app */
            --primary: #1a1f1eff;
            --accent: #198754;
            --bg: #fcfcfcff;
            --text: #222;
            --muted: #535757ff;
            --radius: 8px;
            --font-family: 'Inter', system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }
        html,body{height:100%;margin:0;font-family:var(--font-family);background:var(--bg);color:var(--text);-webkit-font-smoothing:antialiased;}
        .navbar-brand{font-weight:600;}
        .btn-primary{background:var(--primary);border-color:var(--primary); color: #fff;}
        /* Navbar principal: usar vinotinto con buen contraste */
        .navbar { background: var(--primary) !important; }
        .navbar .nav-link { color: rgba(255,255,255,0.95) !important; }
        .navbar .dropdown-menu { min-width: 12rem; }
        .text-muted{color:var(--muted) !important;}
        .hero { background: linear-gradient(90deg, rgba(2,0,36,1) 0%, rgba(9,121,113,1) 35%, rgba(0,212,255,1) 100%); color:#fff; }
        .card-cover { height:220px; object-fit:cover; }
        .search-input { max-width:720px; }
    </style>

    @stack('styles')
</head>
<body>
    <div id="app">
        <nav class="navbar navbar-expand-lg navbar-dark" style="background:var(--primary);">
            <div class="container">
                <a class="navbar-brand" href="{{ route('home') }}">{{ config('app.name', 'Biblioteca Virtual') }}</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navc" aria-controls="navc" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navc">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        {{-- Enlaces públicos --}}
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('books.index') }}">Catálogo</a></li>

                        @guest
                            @if(Route::has('login'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
                            @endif
                            @if(Route::has('register'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
                            @endif
                        @endguest

                        @auth
                            {{-- Si es admin, acceso al panel admin --}}
                            @if(auth()->user()->role === 'admin' && Route::has('admin.dashboard'))
                                <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Panel Admin</a></li>
                            @endif

                            {{-- Link a libros (si quieres admin CRUD separado, ese link puede ir en admin panel) --}}
                            <li class="nav-item d-lg-none"><a class="nav-link" href="{{ route('books.index') }}">Libros</a></li>

                            {{-- Dropdown usuario --}}
                            <li class="nav-item dropdown">
                                <a id="navbarUserDropdown" class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                    {{ auth()->user()->name }}
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarUserDropdown">
                                    @if(Route::has('profile.show'))
                                        <li><a class="dropdown-item" href="{{ route('profile.show') }}">Mi perfil</a></li>
                                    @endif

                                    {{-- Si hay ruta para leer directamente --}}
                                    @if(Route::has('books.read'))
                                        <li><a class="dropdown-item" href="{{ route('books.index') }}">Mis lecturas</a></li>
                                    @endif

                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Cerrar sesión</button>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @endauth
                    </ul>
                </div>
            </div>
        </nav>

        <main class="py-4">
            @yield('content')
        </main>

        <footer class="bg-dark text-light py-4 mt-5">
            <div class="container d-flex justify-content-between">
                <div>© {{ date('Y') }} {{ config('app.name', 'Biblioteca Virtual') }}</div>
                <div>Hecho con <i class="fa fa-heart text-danger"></i></div>
            </div>
        </footer>
    </div>

    <!-- Scripts -->
   
     <!-- Jquery JS-->
    <script src="{{asset('js/vanilla-utils.js')}}"></script>
    <!-- Bootstrap JS-->
    <script src="{{asset('vendor/bootstrap-5.3.8.bundle.min.js')}}"></script>
    <!-- Vendor JS       -->
    <script src="{{asset('vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.min.js')}}"></script>
    <script src="{{asset('vendor/chartjs/chart.umd.js-4.5.0.min.js')}}"></script>

    <!-- Main JS-->
    <script src="{{asset('js/bootstrap5-init.js')}}"></script>
    <script src="{{asset('js/main-vanilla.js')}}"></script>
    <script src="{{asset('js/swiper-bundle-11.2.10.min.js')}}"></script>
    <script src="{{asset('js/aos.js')}}"></script>
    <script src="{{asset('js/modern-plugins.js')}}"></script>

    @stack('scripts')
</body>
</html>
