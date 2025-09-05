<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Fuente y tema global --}}
      <!-- Fontfaces / CSS -->
    <link href="{{asset('css/font-face.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/fontawesome-7.0.1/css/all.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/mdi-font/css/material-design-iconic-font.min.css')}}" rel="stylesheet" media="all">
    <link href="{{asset('vendor/bootstrap-5.3.8.min.css')}}" rel="stylesheet" media="all">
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
        a{color:var(--primary);text-decoration:none;}
        .btn-primary{background:var(--primary);border-color:var(--primary);color:#fff;}
        .card{border-radius:var(--radius);box-shadow:0 6px 18px rgba(15,23,42,0.06);background:#fff;}
        .navbar, .header-desktop{background: var(--primary);border-bottom:1px solid rgba(0,0,0,0.04);}
        .navbar-brand{font-weight:600;}
        /* Navbar principal: usar vinotinto con buen contraste */
        .navbar[data-bs-toggle] { background: var(--primary) !important; }
        .navbar .nav-link { color: rgba(255,255,255,0.95) !important; }
        .navbar .dropdown-menu { min-width: 12rem; }
        .text-muted{color:var(--muted) !important;}
        .hero { background: linear-gradient(90deg, rgba(2,0,36,1) 0%, rgba(9,121,113,1) 35%, rgba(0,212,255,1) 100%); color:#fff; }
        .card-cover { height:220px; object-fit:cover; }
        .search-input { max-width:720px; }

        /* Dropdown column / header tweaks for admin nav */
        .dropdown-menu .dropdown-header { font-weight:600; color:var(--muted); }
        .dropdown-menu.columns { min-width: 220px; }
    </style>

    {{-- Cargar Bootstrap CSS si tu proyecto lo requiere --}}
    <link href="{{ asset('vendor/bootstrap-5.3.8.min.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>
    @php
        // defensa extra: si el usuario no es admin, mostrar 403 y no renderizar layout
        if (! (auth()->check() && (auth()->user()->role ?? '') === 'admin')) {
            // Mostrar mensaje simple y terminar
            echo '<div style="padding:2rem;max-width:720px;margin:4rem auto;background:#fff;border-radius:8px;text-align:center">';
            echo '<h3>Acceso denegado</h3>';
            echo '<p class="small text-muted">Esta área es solo para administradores.</p>';
            echo '<a href="' . route('home') . '" class="btn btn-primary">Volver al inicio</a>';
            echo '</div>';
            exit;
        }
    @endphp

    <!-- Organized navbar with submenus -->
    <nav class="navbar navbar-expand-lg navbar-dark" style="background:var(--primary);">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('home') }}">
                Biblioteca Virtual <small class="text-muted">Admin</small>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    @if(Route::has('home'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
                    @endif

                    @if(Route::has('admin.dashboard'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    @endif

                    {{-- Libros submenu --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="booksDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Libros
                        </a>
                        <ul class="dropdown-menu columns" aria-labelledby="booksDropdown">
                            <li class="dropdown-header">Administración</li>
                            @if(Route::has('admin.books.index'))
                                <li><a class="dropdown-item" href="{{ route('admin.books.index') }}">Listado (Admin)</a></li>
                            @endif
                            @if(Route::has('admin.books.create'))
                                <li><a class="dropdown-item" href="{{ route('admin.books.create') }}">Crear libro</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-header">Público</li>
                            @if(Route::has('books.index'))
                                <li><a class="dropdown-item" href="{{ route('books.index') }}">Ver catálogo público</a></li>
                            @endif
                        </ul>
                    </li>

                    {{-- Usuarios submenu --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="usersDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Usuarios
                        </a>
                        <ul class="dropdown-menu columns" aria-labelledby="usersDropdown">
                            <li class="dropdown-header">Gestión</li>
                            @if(Route::has('admin.users.index'))
                                <li><a class="dropdown-item" href="{{ route('admin.users.index') }}">Listado de usuarios</a></li>
                            @endif
                        </ul>
                    </li>

                    {{-- Reportes submenu --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Reportes
                        </a>
                        <ul class="dropdown-menu columns" aria-labelledby="reportsDropdown">
                            <li class="dropdown-header">Resumen</li>
                            @if(Route::has('admin.reports.dashboard'))
                                <li><a class="dropdown-item" href="{{ route('admin.reports.dashboard') }}">Panel de reportes</a></li>
                            @endif
                            @if(Route::has('admin.reports.monthly'))
                                <li><a class="dropdown-item" href="{{ route('admin.reports.monthly') }}">Uso mensual</a></li>
                            @endif
                            <li><hr class="dropdown-divider"></li>
                            <li class="dropdown-header">Export / APIs</li>
                            @if(Route::has('admin.reports.stats'))
                                <li><a class="dropdown-item" href="{{ route('admin.reports.stats') }}">Estadísticas (JSON)</a></li>
                            @endif
                            @if(Route::has('admin.reports.export'))
                                <li><a class="dropdown-item" href="{{ route('admin.reports.export') }}">Exportar CSV</a></li>
                            @endif
                        </ul>
                    </li>

                    {{-- Logs submenu --}}
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="logsDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Logs
                        </a>
                        <ul class="dropdown-menu columns" aria-labelledby="logsDropdown">
                            <li class="dropdown-header">Eventos</li>
                            @if(Route::has('admin.logs.downloads'))
                                <li><a class="dropdown-item" href="{{ route('admin.logs.downloads') }}">Descargas</a></li>
                            @endif
                            @if(Route::has('admin.logs.readings'))
                                <li><a class="dropdown-item" href="{{ route('admin.logs.readings') }}">Lecturas</a></li>
                            @endif
                        </ul>
                    </li>
                </ul>

                <ul class="navbar-nav ms-auto">
                    @if(Route::has('profile.show'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('profile.show') }}">Mi perfil</a></li>
                    @endif
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-danger ms-2">Cerrar sesión</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="py-4">
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
    
     <footer class="bg-dark text-light py-4 mt-5">
            <div class="container d-flex justify-content-between">
                <div>© {{ date('Y') }} {{ config('app.name', 'Biblioteca Virtual') }}</div>
                <div>Hecho con <i class="fa fa-heart text-danger"></i></div>
            </div>
        </footer>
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