@php
    $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp
@extends($layout)

@section('content')
<div class="container my-4">
    <!-- Carousel: promotional new books -->
    <div id="newBooksCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            @foreach($new_books as $i => $b)
                <button type="button" data-bs-target="#newBooksCarousel" data-bs-slide-to="{{ $i }}" class="{{ $i===0 ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $i+1 }}"></button>
            @endforeach
        </div>
        <div class="carousel-inner">
            @foreach($new_books as $i => $b)
            <div class="carousel-item {{ $i===0 ? 'active' : '' }}">
                <div class="row g-0 align-items-center">
                    <div class="col-md-5 text-center p-4">
                        @php
                            $cover = $b->cover_path ?? null;
                            if ($cover) {
                                if (preg_match('/^https?:\/\//', $cover)) {
                                    $coverUrl = $cover;
                                } else {
                                    $coverUrl = asset('storage/' . ltrim($cover, '/'));
                                }
                            } else {
                                $coverUrl = "https://picsum.photos/seed/book{$b->id}/480/640";
                            }
                        @endphp
                        <img src="{{ $coverUrl }}" class="img-fluid rounded shadow-sm" alt="{{ $b->title }}">
                    </div>
                    <div class="col-md-7 p-4">
                        <h3 class="mb-2">{{ $b->title }}</h3>
                        <p class="text-muted mb-2">Por {{ $b->author }}</p>
                        <p class="mb-3">{{ Str::limit($b->description ?? 'Sin descripción disponible.', 200) }}</p>
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-primary">Regístrate para leer</a>
                            <a href="{{ route('login') }}" class="btn btn-outline-secondary ms-2">Iniciar sesión</a>
                        @else
                            <a href="{{ route('books.read', $b) }}" class="btn btn-success">Leer ahora</a>
                            <a href="{{ route('books.download', $b) }}" class="btn btn-outline-primary ms-2">Descargar PDF</a>
                        @endguest
                    </div>
                </div>
            </div>
            @endforeach
            @if($new_books->isEmpty())
            <div class="carousel-item active">
                <div class="p-5 text-center">
                    <h4>No hay libros nuevos actualmente</h4>
                    <p>Vuelve pronto o contacta al administrador.</p>
                </div>
            </div>
            @endif
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#newBooksCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#newBooksCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>

    <!-- Promo / CTA -->
    <div class="row mb-4">
        <div class="col-md-8">
            <div class="p-4 bg-light rounded shadow-sm">
                <h4>Explora miles de títulos</h4>
                <p class="mb-0">Regístrate hoy y comienza a leer en línea o descarga los PDFs para leer offline. Nuestra biblioteca se actualiza constantemente con nuevos títulos.</p>
            </div>
        </div>
        <div class="col-md-4 d-flex align-items-center">
            @guest
                <div>
                    <a href="{{ route('register') }}" class="btn btn-lg btn-primary w-100 mb-2">Regístrate</a>
                    <a href="{{ route('login') }}" class="btn btn-lg btn-outline-secondary w-100">Entrar</a>
                </div>
            @else
                <div>
                    <a href="{{ route('books.index') }}" class="btn btn-lg btn-success w-100">Ver Catálogo</a>
                </div>
            @endguest
        </div>
    </div>

    <!-- Top Read section -->
    <h4 class="mb-3">Más Leídos</h4>
    <div class="row">
        @forelse($top_read as $book)
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card h-100">
                    <img src="{{ asset('storage/' . ltrim($book->cover_path, '/')) }}" class="card-img-top" alt="{{ $book->title }}">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title mb-1">{{ $book->title }}</h6>
                        <p class="text-muted small mb-2">{{ $book->author }}</p>
                        <div class="mt-auto d-flex">
                            <a href="{{ route('books.read', $book) }}" class="btn btn-sm btn-success me-2">Leer</a>
                            <a href="{{ route('books.download', $book) }}" class="btn btn-sm btn-outline-primary">Descargar</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">No hay datos de lecturas aún.</div>
        @endforelse
    </div>

</div>
@endsection
