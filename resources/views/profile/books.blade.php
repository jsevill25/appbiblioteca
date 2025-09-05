@extends( auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app' )

@section('content')
<div class="container py-3">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h4>Mis libros</h4>
		<a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-secondary">Volver al perfil</a>
	</div>

	@if(isset($userBooks) && $userBooks->count())
		<div class="row g-3">
			@foreach($userBooks as $book)
				<div class="col-6 col-md-4">
					<div class="card h-100">
						@if($book->cover)
							<img src="{{ asset('storage/'.$book->cover) }}" class="card-img-top card-cover" alt="{{ $book->title }}">
						@endif
						<div class="card-body p-2">
							<h6 class="mb-1 small fw-semibold">{{ \Illuminate\Support\Str::limit($book->title, 48) }}</h6>
							<p class="small text-muted mb-2">{{ \Illuminate\Support\Str::limit($book->author, 36) }}</p>
							<div class="d-flex justify-content-between align-items-center">
								@if(Route::has('books.read'))
									<a href="{{ route('books.read', ['book' => $book->id]) }}" class="btn btn-sm btn-outline-primary">Leer</a>
								@else
									<a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary">Ver</a>
								@endif
								<span class="small text-muted">{{ $book->pages ?? '' }}</span>
							</div>
						</div>
					</div>
				</div>
			@endforeach
		</div>

		<div class="mt-3 d-flex justify-content-center">
			{{ $userBooks->links() }}
		</div>
	@else
		<div class="card">
			<div class="card-body text-center">
				<p class="mb-0 small text-muted">No tienes libros guardados.</p>
				<a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary mt-2">Ver catálogo</a>
			</div>
		</div>
	@endif
</div>
@endsection
