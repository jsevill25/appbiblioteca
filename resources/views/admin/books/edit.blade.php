@extends('layouts.admin')

@section('content')
<div class="container py-3">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h4>Editar libro: {{ $book->title }}</h4>
		<a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-outline-secondary">Volver al listado</a>
	</div>

	<div class="card">
		<div class="card-body">
			@if($errors->any())
				<div class="alert alert-danger">
					<ul class="mb-0">
						@foreach($errors->all() as $err)
							<li>{{ $err }}</li>
						@endforeach
					</ul>
				</div>
			@endif

			<form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
				@csrf
				@method('PUT')

				<div class="mb-3">
					<label class="form-label">Título</label>
					<input type="text" name="title" class="form-control" value="{{ old('title', $book->title) }}" required>
				</div>

				<div class="mb-3">
					<label class="form-label">Autor</label>
					<input type="text" name="author" class="form-control" value="{{ old('author', $book->author) }}">
				</div>

				<div class="mb-3">
					<label class="form-label">Descripción</label>
					<textarea name="description" class="form-control" rows="5">{{ old('description', $book->description) }}</textarea>
				</div>

				<div class="row g-3 mb-3">
					<div class="col-md-6">
						<label class="form-label">Portada (opcional)</label>
						@if(!empty($book->cover))
							<div class="mb-2">
								<img src="{{ asset('storage/'.$book->cover) }}" alt="cover" style="max-width:120px;border-radius:4px;">
							</div>
						@endif
						<input type="file" name="cover" accept="image/*" class="form-control form-control-sm">
					</div>

					<div class="col-md-6">
						<label class="form-label">Archivo PDF (opcional)</label>
						@if(!empty($book->pdf_path))
							<div class="mb-2 small text-muted">Archivo actual: <a href="{{ asset('storage/'.$book->pdf_path) }}" target="_blank">Ver</a></div>
						@endif
						<input type="file" name="pdf" accept="application/pdf" class="form-control form-control-sm">
					</div>
				</div>

				<div class="d-flex justify-content-between align-items-center">
					<a href="{{ route('admin.books.index') }}" class="btn btn-sm btn-outline-secondary">Cancelar</a>
					<button class="btn btn-sm btn-primary">Guardar cambios</button>
				</div>
			</form>
		</div>
	</div>
</div>
@endsection
