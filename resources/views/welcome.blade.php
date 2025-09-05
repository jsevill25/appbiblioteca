<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Biblioteca Virtual</title>
     <!-- Fontfaces CSS-->
    <link href=" {{asset('css/font-face.css')}}" rel="stylesheet" media="all">
    <link href=" {{asset('vendor/fontawesome-7.0.1/css/all.min.css')}}" rel="stylesheet" media="all">
    <link href=" {{asset('vendor/mdi-font/css/material-design-iconic-font.min.css')}}" rel="stylesheet" media="all">

    <!-- Bootstrap CSS-->
    <link href=" {{asset('vendor/bootstrap-5.3.8.min.css')}}" rel="stylesheet" media="all">

    <!-- Vendor CSS-->
    <link href=" {{asset('css/aos.css')}}" rel="stylesheet" media="all">
    <link href=" {{asset('vendor/css-hamburgers/hamburgers.min.css')}}" rel="stylesheet" media="all">
    <link href=" {{asset('css/swiper-bundle-11.2.10.min.css')}}" rel="stylesheet" media="all">
    <link href=" {{asset('vendor/perfect-scrollbar/perfect-scrollbar-1.5.6.css')}}" rel="stylesheet" media="all">

    <!-- Main CSS-->
    <link href=" {{asset('css/theme.css')}}" rel="stylesheet" media="all">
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
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="#">Biblioteca Virtual</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navc" aria-controls="navc" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navc">
      <ul class="navbar-nav ms-auto">
        @auth
        <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Inicio</a></li>
        @if(auth()->user()->role === 'admin')
          <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Panel</a></li>
        @endif
        <li class="nav-item"><a class="nav-link" href="{{ route('admin.books.index') }}">Libros</a></li>
        <li class="nav-item"><a class="nav-link" href="#" onclick="event.preventDefault();document.getElementById('logout-form').submit();">Salir</a></li>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        @else
        <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Ingresar</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('register') }}">Registrarse</a></li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<header class="hero py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-7">
        <h1 class="display-5 fw-bold">Tu biblioteca digital — lee donde quieras</h1>
        <p class="lead">Accede a miles de libros en PDF. Lectura en línea, descargas seguras y registro de actividad.</p>
        <form action="{{ route('books.index') }}" method="GET" class="d-flex gap-2 mt-3">
          <input name="q" value="{{ request('q') }}" class="form-control search-input" type="search" placeholder="Buscar por título, autor o ISBN" aria-label="Buscar">
          <button class="btn btn-light" type="submit"><i class="fa fa-search"></i> Buscar</button>
        </form>
        <div class="mt-4">
          <a class="btn btn-outline-light me-2" href="{{ route('books.index') }}">Ver catálogo</a>
          @auth
            <a class="btn btn-warning" href="{{ route('admin.books.create') }}">Subir libro</a>
          @endauth
        </div>
      </div>
      <div class="col-md-5 text-center">
        <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=800&auto=format&fit=crop&ixlib=rb-4.0.3&s=9e3a6f9d3bb2f5d6a3c2a7c6b5b8f9d7" class="img-fluid rounded shadow" alt="Libros">
      </div>
    </div>
  </div>
</header>

<main class="py-5">
  <div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="h4">Nuevos lanzamientos</h2>
      <a href="{{ route('books.index') }}" class="text-decoration-none">Ver todo →</a>
    </div>

    <div class="row g-3">
      @php $newBooks = \App\Models\Book::latest()->take(4)->get(); @endphp
      @forelse($newBooks as $book)
      <div class="col-md-3">
        <div class="card h-100 shadow-sm">
          @if($book->cover_path)
            <img src="{{ asset('storage/' . ltrim($book->cover_path, '/')) }}" class="card-img-top card-cover" alt="{{ $book->title }}">
          @else
            <img src="https://picsum.photos/seed/{{ $book->id }}/400/220" class="card-img-top card-cover" alt="{{ $book->title }}">
          @endif
          <div class="card-body d-flex flex-column">
            <h5 class="card-title">{{ Str::limit($book->title, 40) }}</h5>
            <p class="card-text text-muted mb-2">{{ Str::limit($book->author, 30) }}</p>
            <div class="mt-auto d-flex gap-2">
              <a href="{{ route('books.show', $book) }}" class="btn btn-sm btn-primary">Detalles</a>
              <a href="{{ route('books.read', $book) }}" class="btn btn-sm btn-outline-primary">Leer</a>
            </div>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12">
        <div class="alert alert-info">No hay libros disponibles todavía.</div>
      </div>
      @endforelse
    </div>

    <hr class="my-5">
    <div class="row">
      <div class="col-md-8">
        <h3 class="h5">Top lecturas</h3>
        <div class="list-group mt-3">
          @php $top = \App\Models\Book::orderByDesc('times_read')->take(4)->get(); @endphp
          @foreach($top as $b)
            <a href="{{ route('books.show', $b) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
              <div>
                <strong>{{ Str::limit($b->title, 60) }}</strong>
                <div class="text-muted small">{{ $b->author }}</div>
              </div>
              <span class="badge bg-primary rounded-pill">{{ $b->times_read ?? 0 }}</span>
            </a>
          @endforeach
        </div>
      </div>
      <div class="col-md-4">
        <h3 class="h5">Sobre la biblioteca</h3>
        <p class="text-muted">Accede a material académico y recreativo. Los administradores pueden subir PDFs y gestionar el catálogo desde el panel.</p>
        <div class="d-grid">
          <a href="#" class="btn btn-outline-secondary">Contáctanos</a>
        </div>
      </div>
    </div>
  </div>
</main>

<footer class="bg-dark text-light py-4 mt-5">
  <div class="container d-flex justify-content-between">
    <div>© {{ date('Y') }} Biblioteca Virtual</div>
    <div>Hecho con <i class="fa fa-heart text-danger"></i></div>
  </div>
</footer>
