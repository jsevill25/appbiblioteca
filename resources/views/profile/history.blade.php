@extends( auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app' )

@section('content')
<div class="container py-3">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h4>Historial de lecturas</h4>
		<a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-secondary">Volver al perfil</a>
	</div>

	<div class="row g-3">
		<div class="col-lg-7">
			<div class="card mb-3">
				<div class="card-header">Lecturas recientes</div>
				<div class="card-body">
					@if(!empty($recentReads) && $recentReads->count())
						<ul class="list-group list-group-flush">
							@foreach($recentReads as $read)
								@php
									$lastPage = $read->pivot->last_page_read ?? ($read->last_page_read ?? null);
									$lastReadAtRaw = $read->pivot->last_read_at ?? ($read->last_read_at ?? $read->updated_at ?? null);
									$lastReadAt = $lastReadAtRaw ? \Carbon\Carbon::parse($lastReadAtRaw)->diffForHumans() : null;
									$continueRoute = Route::has('books.read') ? route('books.read', ['book' => $read->id, 'page' => $lastPage]) : route('books.show', $read->id);
								@endphp
								<li class="list-group-item d-flex justify-content-between align-items-center">
									<div>
										<strong>{{ $read->title }}</strong>
										<div class="small text-muted">
											@if($lastReadAt) Última lectura: {{ $lastReadAt }} @endif
											@if($lastPage) — Página: {{ $lastPage }} @endif
										</div>
									</div>
									<a href="{{ $continueRoute }}" class="btn btn-sm btn-outline-primary">Continuar</a>
								</li>
							@endforeach
						</ul>

						<div class="mt-3 d-flex justify-content-center">
							@if(method_exists($recentReads, 'links')) {{ $recentReads->links() }} @endif
						</div>
					@else
						<p class="mb-0 small text-muted">No hay lecturas registradas.</p>
					@endif
				</div>
			</div>
		</div>

		<div class="col-lg-5">
			<div class="card mb-3">
				<div class="card-header">Libros vistos</div>
				<div class="card-body">
					@if(!empty($viewedBooks) && $viewedBooks->count())
						<div class="list-group">
							@foreach($viewedBooks as $vb)
								<a href="{{ route('books.show', $vb) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
									<div>
										<div class="small fw-semibold">{{ \Illuminate\Support\Str::limit($vb->title, 40) }}</div>
										<div class="small text-muted">{{ \Illuminate\Support\Str::limit($vb->author, 36) }}</div>
									</div>
									<span class="small text-muted">{{ $vb->pivot->viewed_at ?? '' }}</span>
								</a>
							@endforeach
						</div>
						<div class="mt-3 d-flex justify-content-center">
							@if(method_exists($viewedBooks, 'links')) {{ $viewedBooks->links() }} @endif
						</div>
					@else
						<p class="mb-0 small text-muted">No hay libros vistos recientemente.</p>
					@endif
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
