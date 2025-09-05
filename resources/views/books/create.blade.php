@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Agregar Nuevo Libro</div>
                <div class="card-body">
                    <form action="{{ route('admin.books.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Título</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Autor</label>
                            <input type="text" name="author" class="form-control" value="{{ old('author') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">ISBN</label>
                            <input type="text" name="isbn" class="form-control" value="{{ old('isbn') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" name="category" class="form-control" value="{{ old('category') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Archivo PDF</label>
                            <input type="file" name="pdf_file" accept="application/pdf" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Portada (imagen)</label>
                            <input type="file" name="cover_file" accept="image/*" class="form-control">
                            <div class="form-text">Opcional. JPG/PNG/WebP — se almacenará en `storage/app/public/covers`.</div>
                        </div>
                        <button class="btn btn-primary">Guardar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
