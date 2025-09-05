@extends('layouts.admin')

@section('content')
@php
    $isAdmin = auth()->check() && (auth()->user()->role ?? '') === 'admin';
@endphp

@if(!$isAdmin)
    <div class="card">
        <div class="card-body text-center">
            <h5>Acceso denegado</h5>
            <p class="small text-muted">No tienes permisos para ver el panel de administración.</p>
            <a href="{{ route('home') }}" class="btn btn-sm btn-primary">Volver al inicio</a>
        </div>
    </div>
@else
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-md-8">
                <h3>Panel de Administración</h3>
                <p class="text-muted">Resumen rápido — accesos directos, estadísticas y acciones administrativas.</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="{{ route('admin.books.create') }}" class="btn btn-sm btn-primary">Nuevo libro</a>
                <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">Usuarios</a>
            </div>
        </div>

        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Libros</h6>
                        <p class="h4" id="count-books">--</p>
                        <a href="{{ route('admin.books.index') }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Usuarios</h6>
                        <p class="h4" id="count-users">--</p>
                        <a href="{{ route('admin.users.index') }}" class="stretched-link"></a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Descargas (mes)</h6>
                        <p class="h4" id="count-downloads">--</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h6 class="card-title">Lecturas (mes)</h6>
                        <p class="h4" id="count-readings">--</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Accesos rápidos admin -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-body d-flex flex-wrap gap-2 align-items-center">
                        <strong class="me-3">Accesos rápidos:</strong>

                        @if(Route::has('admin.books.index'))
                            <a href="{{ route('admin.books.index') }}" class="btn btn-sm" style="background:var(--primary);color:#fff;border:none;">Listado de libros</a>
                        @endif

                        @if(Route::has('admin.books.create'))
                            <a href="{{ route('admin.books.create') }}" class="btn btn-sm btn-outline-secondary">Crear libro</a>
                        @endif

                        @if(Route::has('admin.users.index'))
                            <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary">Gestión de usuarios</a>
                        @endif

                        @if(Route::has('admin.reports.dashboard'))
                            <a href="{{ route('admin.reports.dashboard') }}" class="btn btn-sm btn-outline-secondary">Panel de reportes</a>
                        @endif

                        @if(Route::has('admin.reports.monthly'))
                            <a href="{{ route('admin.reports.monthly') }}" class="btn btn-sm btn-outline-secondary">Uso mensual</a>
                        @endif

                        @if(Route::has('admin.reports.stats'))
                            <a href="{{ route('admin.reports.stats') }}" class="btn btn-sm btn-outline-secondary">Estadísticas (JSON)</a>
                        @endif

                        @if(Route::has('admin.reports.download'))
                            <a href="{{ route('admin.reports.download') }}" class="btn btn-sm btn-outline-secondary">Descargar reporte</a>
                        @endif

                        @if(Route::has('admin.reports.export'))
                            <a href="{{ route('admin.reports.export') }}" class="btn btn-sm btn-outline-secondary">Exportar CSV</a>
                        @endif

                        @if(Route::has('admin.logs.downloads'))
                            <a href="{{ route('admin.logs.downloads') }}" class="btn btn-sm btn-outline-secondary">Logs de descargas</a>
                        @endif

                        @if(Route::has('admin.logs.readings'))
                            <a href="{{ route('admin.logs.readings') }}" class="btn btn-sm btn-outline-secondary">Logs de lecturas</a>
                        @endif

                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-8 col-md-12 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Top libros</h5>
                        <small class="text-muted">Por veces leído</small>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position:relative; height:320px;">
                            <canvas id="topBooksChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-12 mb-3">
                <div class="card h-100 shadow-sm">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Distribución de roles</h5>
                        <small class="text-muted">Usuarios por rol</small>
                    </div>
                    <div class="card-body">
                        <div class="chart-container" style="position:relative; height:320px;">
                            <canvas id="rolesChart"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Debug panel: muestra info útil para diagnosticar 404 en rutas admin --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="alert alert-secondary small">
                    <strong>Debug rutas:</strong>
                    <div>URL actual: {{ request()->url() }}</div>
                    <div>Ruta actual: {{ \Illuminate\Support\Facades\Route::currentRouteName() ?? '(none)' }}</div>
                    <div>Existe ruta admin.reports.stats: {{ \Illuminate\Support\Facades\Route::has('admin.reports.stats') ? 'sí' : 'no' }}</div>
                    <div>URL de admin.reports.stats (si existe): 
                        @if(\Illuminate\Support\Facades\Route::has('admin.reports.stats'))
                            <a href="{{ route('admin.reports.stats') }}" target="_blank">{{ route('admin.reports.stats') }}</a>
                        @else
                            (no definida)
                        @endif
                    </div>
                    <div id="fetch-debug" class="mt-2 text-monospace"></div>
                </div>
            </div>
        </div>
    </div>
@endif
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
async function fetchStats() {
    try {
        const res = await fetch("{{ route('admin.reports.stats') }}");
        if (!res.ok) {
            const text = await res.text().catch(()=>'<no body>');
            const msg = `Fetch failed: ${res.status} ${res.statusText}\nBody: ${text}`;
            console.error(msg);
            // Mostrar en el panel de debug de la vista para facilitar diagnóstico
            const dbg = document.getElementById('fetch-debug');
            if (dbg) dbg.textContent = msg;
            return;
        }
        const data = await res.json();

        const topBooks = data.top_books || [];
        const titles = topBooks.map(b=>b.title);
        const reads = topBooks.map(b=>b.times_read || 0);

        const ctx = document.getElementById('topBooksChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: { labels: titles, datasets: [{ label: 'Veces leído', data: reads, backgroundColor: '#0d6efd' }] },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { x: { ticks: { maxRotation: 45, minRotation: 0 } }, y: { beginAtZero: true } } }
        });

        const roles = data.roles || [];
        const roleLabels = roles.map(r=>r.role);
        const roleCounts = roles.map(r=>r.count || 0);
        const ctx2 = document.getElementById('rolesChart').getContext('2d');
        new Chart(ctx2, { type: 'doughnut', data: { labels: roleLabels, datasets: [{ data: roleCounts, backgroundColor: ['#0d6efd','#198754','#ffc107','#6c757d'] }] }, options: { responsive: true, maintainAspectRatio: false } });

        // Populate quick counts using simple server-side values for deterministic rendering
        document.getElementById('count-books').textContent = '{{ \App\Models\Book::count() }}';
        document.getElementById('count-users').textContent = '{{ \App\Models\User::count() }}';
    } catch (err) {
        console.error('Fetch error:', err);
        const dbg = document.getElementById('fetch-debug');
        if (dbg) dbg.textContent = 'Fetch exception: ' + (err && err.message ? err.message : String(err));
    }
}

// Re-render charts on resize to keep layout stable
window.addEventListener('resize', function(){ /* Chart.js handles resize, but can be debounced if necessary */ });

fetchStats().catch(e => {
    console.error(e);
    const dbg = document.getElementById('fetch-debug');
    if (dbg) dbg.textContent = 'Unhandled error: ' + (e && e.message ? e.message : String(e));
});
</script>