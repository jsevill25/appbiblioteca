@extends('layouts.app')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">

            <div class="card">

                <div class="card-header bg-danger text-white"><h4 class="mb-0">📊 Reporte de Uso Mensual (Admin)</h4></div>
                <div class="card-body">
                    <h5 class="mb-4">Resumen General</h5>
                    <div class="row">
                        <div class="col-md-3"><div class="p-3 bg-light border rounded text-center"><h3 class="text-primary">{{ $stats['total_users'] }}</h3><p class="mb-0">Usuarios Totales</p></div></div>
                        <div class="col-md-3"><div class="p-3 bg-light border rounded text-center"><h3 class="text-success">{{ $stats['total_books'] }}</h3><p class="mb-0">Libros Disponibles</p></div></div>
                        <div class="col-md-3"><div class="p-3 bg-light border rounded text-center"><h3 class="text-warning">{{ $stats['readings_started_month'] }}</h3><p class="mb-0">Lecturas Iniciadas (Este Mes)</p></div></div>
                        <div class="col-md-3"><div class="p-3 bg-light border rounded text-center"><h3 class="text-info">{{ $stats['active_users_month'] }}</h3><p class="mb-0">Usuarios Activos (Este Mes)</p></div></div>
                    </div>
                    <h5 class="mt-5 mb-3">Top 10 Libros Más Leídos (Histórico)</h5>
                    <ul class="list-group">
                        @forelse ($top_books as $book)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $loop->iteration }}. {{ $book->title }} ({{ $book->author }})
                                <span class="badge bg-primary rounded-pill">{{ $book->times_read }} Lecturas</span>
                            </li>
                        @empty
                            <li class="list-group-item">No hay datos de lectura aún.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
