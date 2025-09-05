@extends('layouts.admin')

@section('content')
<div class="container py-3">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Agregar Nuevo Libro</div>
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

                    <form id="admin-create-form" method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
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
                            <input type="text" name="isbn" class="form-control" value="{{ old('isbn') }}">
                            <div class="form-text">Opcional — puede dejarse vacío.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Descripción</label>
                            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Categoría</label>
                            <input type="text" name="category" class="form-control" value="{{ old('category') }}">
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Archivo PDF</label>
                                <input type="file" name="pdf_file" accept="application/pdf" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Portada (imagen)</label>
                                <input type="file" name="cover_file" accept="image/*" class="form-control">
                                <div class="form-text">Opcional. JPG/PNG/WebP.</div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-secondary me-2">Cancelar</a>
                            <button type="submit" class="btn btn-primary">Guardar</button>
                        </div>
                    </form>

                    <!-- Opcional: script AJAX si tu controlador responde JSON.
                         Si no lo usas, puedes eliminar este bloque. -->
                    <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        // Si deseas AJAX, descomenta y adapta el código.
                        // const form = document.getElementById('admin-create-form');
                        // form.addEventListener('submit', function(e){
                        //     e.preventDefault();
                        //     // Implementar fetch/FormData para enviar por AJAX si se quiere.
                        // });
                    });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
