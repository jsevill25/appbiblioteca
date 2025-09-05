@php
    $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp
@extends($layout)

@section('content')
@php
	// Valor seguro para el conteo de libros
	$booksCount = method_exists($user, 'books') ? $user->books()->count() : ($user->books_count ?? 0);
	// Obtener algunos libros del usuario para la pestaña "Mis libros"
	$userBooks = collect();
	try {
		if (method_exists($user, 'books')) {
			$userBooks = $user->books()->latest()->take(12)->get();
		}
	} catch (\Throwable $e) {
		$userBooks = collect();
	}
@endphp

<div class="container">
	<div class="row g-3">
		<div class="col-md-4">
			<div class="card text-center">
				<div class="card-body">
					@if($user->avatar)
						<img id="avatarPreview" src="{{ asset('storage/'.$user->avatar) }}" class="rounded-circle mb-3" width="120" height="120" alt="Avatar">
					@else
						<div id="avatarPlaceholder" class="rounded-circle bg-secondary text-white d-inline-flex align-items-center justify-content-center mb-3" style="width:120px;height:120px;">
							<span class="fs-4">{{ strtoupper(substr($user->name,0,1)) }}</span>
						</div>
					@endif

					<h5>{{ $user->name }}</h5>
					<p class="small text-muted">{{ $user->email }}</p>

					<hr>

					<!-- Mensajes de sesión -->
					@if(session('status'))
						<div class="alert alert-success py-1 small">{{ session('status') }}</div>
					@endif
					@if($errors->has('avatar'))
						<div class="alert alert-danger py-1 small">{{ $errors->first('avatar') }}</div>
					@endif

					<form id="avatarForm" action="{{ route('profile.avatar.update') }}" method="POST" enctype="multipart/form-data">
						@csrf
						<div class="mb-2">
							<input id="avatarInput" type="file" name="avatar" accept="image/*" class="form-control form-control-sm">
						</div>
						<button class="btn btn-sm btn-primary">Subir foto</button>
					</form>
				</div>
			</div>

			<div class="card mt-3">
				<div class="card-body">
					<h6 class="mb-2">Espacio personal</h6>
					<p class="small text-muted mb-0">Miembro desde: {{ $user->created_at->format('d/m/Y') }}</p>
					<p class="small text-muted">Libros guardados: {{ $booksCount }}</p>
					<!-- ... puedes añadir más atajos personales ... -->
				</div>
			</div>
		</div>

		<div class="col-md-8">
			<!-- Nav tabs -->
			<ul class="nav nav-pills mb-3" id="profileTabs" role="tablist">
				<li class="nav-item" role="presentation">
					<button class="nav-link active" id="tab-account" data-bs-toggle="pill" data-bs-target="#pane-account" type="button" role="tab">Cuenta</button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="tab-books" data-bs-toggle="pill" data-bs-target="#pane-books" type="button" role="tab">Mis libros <span class="badge bg-light text-dark ms-1">{{ $userBooks->count() }}</span></button>
				</li>
				<li class="nav-item" role="presentation">
					<button class="nav-link" id="tab-history" data-bs-toggle="pill" data-bs-target="#pane-history" type="button" role="tab">Historial</button>
				</li>
			</ul>

			<div class="tab-content">
				<!-- Cuenta: formulario actualizar datos -->
				<div class="tab-pane fade show active" id="pane-account" role="tabpanel">
					<div class="card mb-3">
						<div class="card-header">Actualizar datos</div>
						<div class="card-body">
							@if($errors->any())
								<div class="alert alert-danger small">
									<ul class="mb-0">
										@foreach($errors->all() as $err)
											<li>{{ $err }}</li>
										@endforeach
									</ul>
								</div>
							@endif

							@if(Route::has('profile.update'))
								<form method="POST" action="{{ route('profile.update') }}">
									@csrf
									@method('PUT')
									<div class="mb-3">
										<label class="form-label">Nombre</label>
										<input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
									</div>
									<div class="mb-3">
										<label class="form-label">Email</label>
										<input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
									</div>
									<button class="btn btn-primary btn-sm">Guardar cambios</button>
								</form>
							@else
								<p class="small text-muted mb-0">No está habilitada la ruta para actualizar perfil. Contacta al administrador.</p>
							@endif
						</div>
					</div>

					<!-- Opcional: cambiar contraseña si existe ruta -->
					@if(Route::has('password.change'))
						<div class="card mb-3">
							<div class="card-header">Cambiar contraseña</div>
							<div class="card-body">
								<a href="{{ route('password.change') }}" class="btn btn-outline-secondary btn-sm">Cambiar contraseña</a>
							</div>
						</div>
					@endif
				</div>

				<!-- Mis libros -->
				<div class="tab-pane fade" id="pane-books" role="tabpanel">
					<div class="card mb-3">
						<div class="card-header">Mis libros</div>
						<div class="card-body">
							@if($userBooks->count())
								<div class="row g-2">
									@foreach($userBooks as $ub)
										<div class="col-6 col-md-4">
											<a href="{{ Route::has('books.read') ? route('books.read', ['book' => $ub->id]) : route('books.show', $ub->id) }}" class="text-decoration-none">
												<div class="card h-100">
													@if($ub->cover)
														<img src="{{ asset('storage/'.$ub->cover) }}" class="card-img-top card-cover" alt="">
													@endif
													<div class="card-body p-2">
														<div class="small fw-semibold">{{ \Illuminate\Support\Str::limit($ub->title, 36) }}</div>
														<div class="small text-muted">{{ \Illuminate\Support\Str::limit($ub->author, 28) }}</div>
													</div>
												</div>
											</a>
										</div>
									@endforeach
								</div>
								<div class="mt-3">
									@if(Route::has('profile.books'))
										<a href="{{ route('profile.books') }}" class="btn btn-sm btn-outline-secondary">Ver todos</a>
									@else
										<a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">Ver catálogo</a>
									@endif
								</div>
							@else
								<p class="mb-0 small text-muted">No tienes libros guardados.</p>
							@endif
						</div>
					</div>
				</div>

				<!-- Historial -->
				<div class="tab-pane fade" id="pane-history" role="tabpanel">
					<div class="card mb-3">
						<div class="card-header">
							<h6 class="mb-0">Lecturas recientes @if(isset($recentReadsCount)) <span class="badge bg-secondary ms-2">{{ $recentReadsCount }}</span> @endif</h6>
						</div>
						<div class="card-body">
							@if(!empty($recentReads) && $recentReads->count())
								<ul class="list-group list-group-flush">
									@foreach($recentReads as $history)
										@php
											$bookItem = $history->book;
											$lastPage = $history->last_page_read ?? null;
											$lastReadAt = $history->updated_at ? \Carbon\Carbon::parse($history->updated_at)->diffForHumans() : null;
											$continueRoute = $bookItem
												? (Route::has('books.read') ? route('books.read', ['book' => $bookItem->id, 'page' => $lastPage]) : route('books.show', $bookItem->id))
												: '#';
										@endphp

										<li class="list-group-item d-flex justify-content-between align-items-center">
											<div>
												<strong>{{ $bookItem ? $bookItem->title : '— libro eliminado —' }}</strong>
												<div class="small text-muted">
													@if($lastReadAt) Última lectura: {{ $lastReadAt }} @endif
													@if($lastPage) — Página: {{ $lastPage }} @endif
												</div>
											</div>
											@if($bookItem)
												<a href="{{ $continueRoute }}" class="btn btn-sm btn-outline-primary">Continuar</a>
											@endif
										</li>
									@endforeach
								</ul>
							@else
								<p class="mb-0">No hay lecturas recientes.</p>
							@endif
						</div>
					</div>

					<hr class="my-3">

					<div class="card-subtitle mb-2 text-muted small">Libros vistos</div>
					@if(!empty($viewedBooks) && $viewedBooks->count())
						<div class="row g-2">
							@foreach($viewedBooks as $vb)
								<div class="col-6">
									<a href="{{ route('books.show', $vb) }}" class="d-block text-decoration-none">
										<div class="small">{{ $vb->title }}</div>
										<div class="text-muted small">{{ $vb->author }}</div>
									</a>
								</div>
							@endforeach
						</div>
					@else
						<p class="mb-0 small text-muted">Aún no has visto libros.</p>
					@endif
				</div>
			</div>

			<!-- ...existing code... (comentarios, metadata, etc.) ... -->
		</div>
	</div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	// Mantener el preview de avatar
	const input = document.getElementById('avatarInput');
	const previewImg = document.getElementById('avatarPreview');
	const placeholder = document.getElementById('avatarPlaceholder');

	if (input) {
		input.addEventListener('change', function (e) {
			const file = e.target.files && e.target.files[0];
			if (!file) return;
			if (!file.type.startsWith('image/')) return;

			const reader = new FileReader();
			reader.onload = function (ev) {
				if (previewImg) {
					previewImg.src = ev.target.result;
				} else if (placeholder) {
					const img = document.createElement('img');
					img.id = 'avatarPreview';
					img.src = ev.target.result;
					img.className = 'rounded-circle mb-3';
					img.width = 120;
					img.height = 120;
					placeholder.replaceWith(img);
				}
			};
			reader.readAsDataURL(file);
		});
	}

	// Tab navigation via URL hash + reliable fallback if Bootstrap JS isn't available
	function activateTabFromHash() {
		const hash = window.location.hash || '#pane-account';
		const pane = document.querySelector(hash);
		if (pane) {
			const trigger = document.querySelector(`[data-bs-target="${hash}"]`);
			if (trigger && typeof bootstrap !== 'undefined' && bootstrap.Tab) {
				// Use Bootstrap Tab API when available
				const tab = new bootstrap.Tab(trigger);
				tab.show();
			} else {
				// Manual fallback: deactivate all and activate the selected
				document.querySelectorAll('[data-bs-target]').forEach(t => t.classList.remove('active'));
				document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('show', 'active'));
				const fallbackTrigger = document.querySelector(`[data-bs-target="${hash}"]`);
				if (fallbackTrigger) fallbackTrigger.classList.add('active');
				pane.classList.add('show', 'active');
			}
		}
	}

	// Add click handlers to tab triggers to ensure toggling works even without Bootstrap
	const tabContainer = document.getElementById('profileTabs');
	if (tabContainer) {
		tabContainer.querySelectorAll('[data-bs-target]').forEach(btn => {
			btn.addEventListener('click', function (e) {
				// If Bootstrap handles it, let it; but also apply fallback logic to be safe
				try {
					// brief delay to allow Bootstrap to run first if present
					setTimeout(() => {
						const targetSelector = this.getAttribute('data-bs-target');
						const targetPane = document.querySelector(targetSelector);
						if (!targetPane) return;

						// Deactivate all triggers and panes
						tabContainer.querySelectorAll('.nav-link').forEach(t => t.classList.remove('active'));
						document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('show', 'active'));

						// Activate clicked trigger and target pane
						this.classList.add('active');
						targetPane.classList.add('show', 'active');

						// Update URL hash without adding history entry
						if (history.replaceState) {
							history.replaceState(null, null, targetSelector);
						} else {
							location.hash = targetSelector;
						}
					}, 10);
				} catch (err) {
					console.error('Tab toggle fallback error', err);
				}
			});
		});
	}

	// Activate tab on load and on hashchange
	activateTabFromHash();
	window.addEventListener('hashchange', activateTabFromHash);
});
</script>
@endpush

@endsection
