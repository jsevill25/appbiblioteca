<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Required meta tags-->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ config('app.name') }} — Admin</title>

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
        /* Tema admin consistente con la app: color vinotinto */
        :root { --primary: #6B0F1A; --bg: #f7f9fc; --text: #222; }
        body { font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; background: var(--bg); color: var(--text); }
        .navbar-admin { background: var(--primary); border-bottom:1px solid rgba(0,0,0,0.06); padding:0.6rem 1rem; }
        .navbar-admin .nav-link{ color: rgba(255,255,255,0.95); }
        .navbar-admin .navbar-brand, .navbar-admin .text-muted { color: #fff; }
    </style>
</head>

<body>
    @php
        // defensa: si no es admin, mostrar aviso y stop (evita que alguien manipule direct URL)
        if (! (auth()->check() && (auth()->user()->role ?? '') === 'admin')) {
            echo '<div style="padding:2rem;max-width:760px;margin:4rem auto;background:#fff;border-radius:8px;text-align:center">';
            echo '<h3>Acceso denegado</h3>';
            echo '<p class="small" style="color:#6c757d">Esta área es solo para administradores.</p>';
            echo '<a href="' . route('home') . '" class="btn btn-primary">Volver al inicio</a>';
            echo '</div>';
            exit;
        }
    @endphp

    <header class="navbar-admin d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center">
            <a class="navbar-brand me-3" href="{{ route('home') }}">
                <strong>{{ config('app.name') }}</strong> <small class="text-muted">Biblioteca virtual</small>
            </a>

            <nav class="nav">
                <a class="nav-link" href="{{ route('admin.admin.dashboard') }}">Dashboard</a>
                <a class="nav-link" href="{{ route('admin.books.index') }}">Libros</a>
                <a class="nav-link" href="{{ route('admin.users.index') }}">Usuarios</a>
                @if(Route::has('reports.dashboard'))
                    <a class="nav-link" href="{{ route('reports.dashboard') }}">Reportes</a>
                @endif
            </nav>
        </div>

        <div class="d-flex align-items-center">
            @auth
                <span class="me-2 small text-muted">Hola, {{ auth()->user()->name }}</span>
                @if(Route::has('profile.show'))
                    <a class="btn btn-sm btn-outline-secondary me-2" href="{{ route('profile.show') }}">Mi perfil</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger">Cerrar sesión</button>
                </form>
            @endauth
            @guest
                @if(Route::has('login'))
                    <a class="btn btn-sm btn-outline-primary me-2" href="{{ route('login') }}">Iniciar sesión</a>
                @endif
                @if(Route::has('register'))
                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('register') }}">Registrarse</a>
                @endif
            @endguest
        </div>
    </header>

    <div class="page-wrapper">
        <!-- HEADER MOBILE-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-mobile__bar">
                <div class="container-fluid">
                    <div class="header-mobile-inner">
                        <a class="logo" href="{{ route('home') }}">
                            <img src="{{ asset('images/icon/logo.png') }}" alt="{{ config('app.name') }}" />
                        </a>
                        <button class="hamburger hamburger--slider" type="button">
                            <span class="hamburger-box">
                                <span class="hamburger-inner"></span>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
            <nav class="navbar-mobile">
                <div class="container-fluid">
                    <ul class="navbar-mobile__list list-unstyled">
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="index.html">Dashboard 1</a>
                                </li>
                                <li>
                                    <a href="index2.html">Dashboard 2</a>
                                </li>
                                <li>
                                    <a href="index3.html">Dashboard 3</a>
                                </li>
                                <li>
                                    <a href="index4.html">Dashboard 4</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="chart.html">
                                <i class="fas fa-chart-bar"></i>Charts</a>
                        </li>
                        <li>
                            <a href="table.html">
                                <i class="fas fa-table"></i>Tables</a>
                        </li>
                        <li>
                            <a href="form.html">
                                <i class="far fa-check-square"></i>Forms</a>
                        </li>
                        <li>
                            <a href="calendar.html">
                                <i class="fas fa-calendar-alt"></i>Calendar</a>
                        </li>
                        <li>
                            <a href="map.html">
                                <i class="fas fa-map-marker-alt"></i>Maps</a>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-copy"></i>Pages</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="login.html">Login</a>
                                </li>
                                <li>
                                    <a href="register.html">Register</a>
                                </li>
                                <li>
                                    <a href="forget-pass.html">Forget Password</a>
                                </li>
                            </ul>
                        </li>
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-desktop"></i>UI Elements</a>
                            <ul class="navbar-mobile-sub__list list-unstyled js-sub-list">
                                <li>
                                    <a href="button.html">Button</a>
                                </li>
                                <li>
                                    <a href="badge.html">Badges</a>
                                </li>
                                <li>
                                    <a href="tab.html">Tabs</a>
                                </li>
                                <li>
                                    <a href="card.html">Cards</a>
                                </li>
                                <li>
                                    <a href="alert.html">Alerts</a>
                                </li>
                                <li>
                                    <a href="progress-bar.html">Progress Bars</a>
                                </li>
                                <li>
                                    <a href="modal.html">Modals</a>
                                </li>
                                <li>
                                    <a href="switch.html">Switchs</a>
                                </li>
                                <li>
                                    <a href="grid.html">Grids</a>
                                </li>
                                <li>
                                    <a href="fontawesome.html">Fontawesome Icon</a>
                                </li>
                                <li>
                                    <a href="typo.html">Typography</a>
                                </li>
                            </ul>
                        </li>
                        {{-- Sesión (mobile) --}}
                        @auth
                            <li>
                                <a href="{{ route('profile.show') }}">
                                    <i class="fas fa-user"></i> {{ auth()->user()->name }}
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn btn-link p-0 text-start">
                                        <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                                    </button>
                                </form>
                            </li>
                        @endauth
                        @guest
                            @if(Route::has('login'))
                                <li><a href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> Iniciar sesión</a></li>
                            @endif
                            @if(Route::has('register'))
                                <li><a href="{{ route('register') }}"><i class="fas fa-user-plus"></i> Registrarse</a></li>
                            @endif
                        @endguest
                    </ul>
                </div>
            </nav>
        </header>
        <!-- END HEADER MOBILE-->

        <!-- MENU SIDEBAR-->
        <aside class="menu-sidebar d-none d-lg-block">
            <div class="logo">
                <a href="#">
                    <img src="images/icon/logo.png" alt="Cool Admin" />
                </a>
            </div>
            <div class="menu-sidebar__content js-scrollbar1">
                <nav class="navbar-sidebar">
                    <ul class="list-unstyled navbar__list">
                        <li class="has-sub">
                            <a class="js-arrow" href="#">
                                <i class="fas fa-tachometer-alt"></i>USER</a>
                            <ul class="list-unstyled navbar__sub-list js-sub-list">
                                <li>
                                    <a href="index.html">Dashboard 1</a>
                                </li>
                                <li>
                                    <a href="index2.html">Dashboard 2</a>
                                </li>
                                <li>
                                    <a href="index3.html">Dashboard 3</a>
                                </li>
                                <li>
                                    <a href="index4.html">Dashboard 4</a>
                                </li>
                            </ul>
                        </li>
                        <li>
                            <a href="chart.html">
                                <i class="fas fa-chart-bar"></i>Usuarios</a>
                        </li>
                        <li>
                            <a href="table.html">
                                <i class="fas fa-table"></i>Libros</a>
                        </li>
                        <li>
                            <a href="form.html">
                                <i class="far fa-check-square"></i>Reportes</a>
                        </li>
                        <li>
                            <a href="calendar.html">
                                <i class="fas fa-calendar-alt"></i>Estadis</a>
                        </li>
                        <li>
                            
                        </li>
                       
                       
                    </ul>
                </nav>
            </div>
        </aside>
        <!-- END MENU SIDEBAR-->

        <!-- PAGE CONTAINER-->
        <div class="page-container">
            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <form class="form-header" action="" method="POST">
                                <input class="au-input au-input--xl" type="text" name="search" placeholder="Search for datas &amp; reports..." />
                                <button class="au-btn--submit" type="submit">
                                    <i class="zmdi zmdi-search"></i>
                                </button>
                            </form>
                            <div class="header-button">
                                <div class="noti-wrap">
                                    <div class="noti__item js-item-menu">
                                        <i class="zmdi zmdi-comment-more"></i>
                                        <span class="quantity">1</span>
                                        <div class="mess-dropdown js-dropdown">
                                            <div class="mess__title">
                                                <p>You have 2 news message</p>
                                            </div>
                                            <div class="mess__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-06.jpg" alt="Michelle Moreno" />
                                                </div>
                                                <div class="content">
                                                    <h6>Michelle Moreno</h6>
                                                    <p>Have sent a photo</p>
                                                    <span class="time">3 min ago</span>
                                                </div>
                                            </div>
                                            <div class="mess__item">
                                                <div class="image img-cir img-40">
                                                    <img src="images/icon/avatar-04.jpg" alt="Diane Myers" />
                                                </div>
                                                <div class="content">
                                                    <h6>Diane Myers</h6>
                                                    <p>You are now connected on message</p>
                                                    <span class="time">Yesterday</span>
                                                </div>
                                            </div>
                                            <div class="mess__footer">
                                                <a href="#">View all messages</a>
                                            </div>
                                        </div>
                                    </div>
                                  
                                   
                                </div>
                                {{-- Reemplazo account-wrap estático por versión Blade dinámica --}}
                                <div class="account-wrap">
                                    @auth
                                    <div class="account-item clearfix js-item-menu">
                                        <div class="image">
                                            @if(auth()->user()->avatar)
                                                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" />
                                            @else
                                                <img src="{{ asset('images/icon/avatar-01.jpg') }}" alt="{{ auth()->user()->name }}" />
                                            @endif
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn" href="{{ route('profile.show') }}">{{ auth()->user()->name }}</a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    @if(auth()->user()->avatar)
                                                        <a href="{{ route('profile.show') }}"><img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="{{ auth()->user()->name }}" /></a>
                                                    @else
                                                        <a href="{{ route('profile.show') }}"><img src="{{ asset('images/icon/avatar-01.jpg') }}" alt="{{ auth()->user()->name }}" /></a>
                                                    @endif
                                                </div>
                                                <div class="content">
                                                    <h5 class="name">
                                                        <a href="{{ route('profile.show') }}">{{ auth()->user()->name }}</a>
                                                    </h5>
                                                    <span class="email">{{ auth()->user()->email }}</span>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    <a href="{{ route('profile.show') }}">
                                                        <i class="zmdi zmdi-account"></i>Mi perfil</a>
                                                </div>
                                                <div class="account-dropdown__item">
                                                    <a href="{{ route('admin.dashboard') }}">
                                                        <i class="zmdi zmdi-settings"></i>Panel</a>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <form method="POST" action="{{ route('logout') }}">
                                                    @csrf
                                                    <button type="submit" class="btn btn-link p-0 text-start w-100">
                                                        <i class="zmdi zmdi-power"></i> Cerrar sesión
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endauth

                                    @guest
                                    <div class="d-flex gap-2">
                                        @if(Route::has('login'))
                                            <a class="btn btn-sm btn-outline-primary" href="{{ route('login') }}">Iniciar sesión</a>
                                        @endif
                                        @if(Route::has('register'))
                                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('register') }}">Registrarse</a>
                                        @endif
                                    </div>
                                    @endguest
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- END HEADER DESKTOP-->

            <!-- MAIN CONTENT-->
            <div class="main-content">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="row">
                         
                        @yield('content')
                          
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- END PAGE CONTAINER-->

    </div>

    <!-- Bootstrap 5 JS-->
    <script src="{{asset('js/vanilla-utils.js')}}"></script>
    <script src="{{asset('vendor/bootstrap-5.3.8/bootstrap.bundle.min.js')}}"></script>
    <!-- Vendor JS       -->
    <script src="{{asset('vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.min.js')}}"></script>
    <script src="{{asset('vendor/chartjs/chart.umd.js-4.5.0.min.js')}}"></script>


	<!-- Modern JS-->
	<script src="{{asset('js/bootstrap5-init.js')}}"></script>
	<script src="{{asset('js/swiper-bundle-11.2.10.min.js')}}"></script>
	<script src="{{asset('js/aos.js')}}"></script>
	<script src="{{asset('js/modern-plugins.js')}}"></script>    <!-- Main JS-->
    <script src="{{asset('js/main-vanilla.js')}}"></script>

</body>

</html>
<!-- end document-->
