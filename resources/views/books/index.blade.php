@php
    $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp
@extends($layout)
@section('content')
<div class="container">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h4>Libros</h4>
		<form method="GET" class="d-flex" role="search">
			<input type="search" name="q" class="form-control form-control-sm" placeholder="Buscar..." value="{{ request('q') }}">
			<button class="btn btn-sm btn-outline-secondary ms-2">Buscar</button>
		</form>
	</div>

	<div class="row g-3">
		@forelse($books as $book)
			<div class="col-md-4">
				<div class="card h-100">
					@if($book->cover_path)
						<img src="{{ asset('storage/'.$book->cover_path) }}" class="card-img-top" alt="">
					@endif
					<div class="card-body d-flex flex-column">
						<h6 class="card-title">{{ $book->title }}</h6>
						<p class="small text-muted mb-2">{{ $book->author }}</p>
						<p class="mb-2 text-truncate">{{ Str::limit($book->description, 120) }}</p>
						<div class="mt-auto d-flex gap-2 align-items-center">

							<a href="{{ route('books.read', $book) }}" class="btn btn-sm btn-outline-success">Leer</a>
							@can('update', $book)
								<a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-secondary">Editar</a>
							@endcan

							@auth
								@php
									// Chequeo simple si el usuario ya guardó el libro (puede optimizarse en controlador)
									$isSaved = auth()->user()->books()->where('books.id', $book->id)->exists();
								@endphp

								@if(!$isSaved)
									<form method="POST" action="{{ route('profile.books.save', $book) }}" class="d-inline">
										@csrf
										<button class="btn btn-sm btn-outline-success">Guardar</button>
									</form>
								@else
									<form method="POST" action="{{ route('profile.books.remove', $book) }}" class="d-inline">
										@csrf
										@method('DELETE')
										<button class="btn btn-sm btn-secondary">Guardado</button>
									</form>
								@endif
							@endauth

							@guest
								<a href="{{ route('login') }}" class="btn btn-sm btn-outline-success">Guardar</a>
							@endguest
						</div>
					</div>
				</div>
			</div>
		@empty
			<div class="col-12">No se encontraron libros.</div>
		@endforelse
	</div>

	<div class="mt-3 d-flex justify-content-center">
		{{ $books->appends(request()->query())->links() }}
	</div>
</div>
@endsection
