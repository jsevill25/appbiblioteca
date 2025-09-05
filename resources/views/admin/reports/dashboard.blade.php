@extends('layouts.admin')
@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Dashboard de Reportes</h3>
        <div>
            <a href="{{ route('admin.reports.download') }}" class="btn btn-sm btn-primary">Descargar PDF</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Top Libros (por lecturas)</h5>
                <canvas id="chartTopBooks"></canvas>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-3">
                <h5>Distribución de Roles</h5>
                <canvas id="chartRoles"></canvas>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <h5>Top libros históricos</h5>
        <ul id="top-books-list" class="list-group"></ul>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
$(function(){
    function loadStats(){
        $.getJSON("{{ route('admin.reports.stats') }}", function(data){
            const top = data.top_books;
            const labels = top.map(t=>t.title);
            const values = top.map(t=>t.times_read);

            const ctx = document.getElementById('chartTopBooks').getContext('2d');
            new Chart(ctx, { type: 'bar', data: { labels, datasets: [{ label: 'Lecturas', data: values, backgroundColor: 'rgba(54,162,235,0.7)' }] }, options: { responsive: true } });

            const roles = data.roles;
            const rlabels = roles.map(r=>r.role);
            const rvalues = roles.map(r=>r.count);
            const ctx2 = document.getElementById('chartRoles').getContext('2d');
            new Chart(ctx2, { type: 'doughnut', data: { labels: rlabels, datasets: [{ data: rvalues, backgroundColor: ['#007bff','#28a745','#ffc107'] }] }, options: { responsive: true } });

            $('#top-books-list').html(top.map(t=>`<li class="list-group-item d-flex justify-content-between align-items-center">${t.title} <span class="badge bg-primary rounded-pill">${t.times_read}</span></li>`).join(''));
        });
    }
    loadStats();
});
</script>
@endpush
@endsection