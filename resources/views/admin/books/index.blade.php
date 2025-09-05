@extends('layouts.admin')

@section('content')
<div class="container">
	<div class="d-flex justify-content-between align-items-center mb-3">
		<h4>Gestión de libros</h4>
		<a href="{{ route('admin.books.create') }}" class="btn btn-sm btn-primary">Crear libro</a>
	</div>

	<form method="GET" class="mb-3">
		<div class="input-group">
			<input type="search" name="q" class="form-control" placeholder="Buscar por título o autor" value="{{ request('q') }}">
			<button class="btn btn-outline-secondary">Buscar</button>
		</div>
	</form>

	<div class="card">
		<div class="card-body p-0">
			<table class="table table-hover mb-0">
				<thead>
					<tr>
						<th>Título</th>
						<th>Autor</th>
						<th>Categoría</th>
						<th>Vistas</th>
						<th>Acciones</th>
					</tr>
				</thead>
				<tbody>
					@forelse($books as $book)
						<tr>
							<td>{{ $book->title }}</td>
							<td>{{ $book->author }}</td>
							<td>{{ $book->category->name ?? '-' }}</td>
							<td>{{ $book->views ?? 0 }}</td>
							<td style="white-space:nowrap;">
								<a href="{{ route('admin.books.show', $book) }}" class="btn btn-sm btn-outline-primary">Ver</a>
								<a href="{{ route('admin.books.edit', $book) }}" class="btn btn-sm btn-secondary">Editar</a>
								<form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="d-inline" onsubmit="return confirm('Eliminar libro?');">
									@csrf
									@method('DELETE')
									<button class="btn btn-sm btn-danger">Borrar</button>
								</form>
							</td>
						</tr>
					@empty
						<tr><td colspan="5" class="text-center">No hay libros</td></tr>
					@endforelse
				</tbody>
			</table>
		</div>
		<div class="card-footer d-flex justify-content-between align-items-center">
			<div class="small text-muted">Mostrando {{ $books->firstItem() ?? 0 }} - {{ $books->lastItem() ?? 0 }} de {{ $books->total() ?? 0 }}</div>
			<div>{{ $books->appends(request()->query())->links() }}</div>
		</div>
	</div>
</div>
@endsection
