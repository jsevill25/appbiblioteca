@extends('layouts.admin')
@section('content')
<div class="container">
    <h3>Historial de Lecturas</h3>
    <div class="mb-3">
        <form id="filter-form" class="row g-2">
            <div class="col-auto"><input name="user" id="filter-user" class="form-control form-control-sm" placeholder="Usuario"></div>
            <div class="col-auto"><input type="date" name="from" id="filter-from" class="form-control form-control-sm"></div>
            <div class="col-auto"><input type="date" name="to" id="filter-to" class="form-control form-control-sm"></div>
            <div class="col-auto"><button class="btn btn-sm btn-primary" id="apply-filters">Aplicar</button></div>
        </form>
    </div>
    <table class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Usuario</th>
                <th>Libro</th>
                <th>Última Página</th>
                <th>Iniciado</th>
                <th>Actualizado</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->user?->name ?? 'Invitado' }}</td>
                    <td>{{ $log->book?->title }}</td>
                    <td>{{ $log->last_page_read }}</td>
                    <td>{{ $log->started_at?->format('Y-m-d H:i') }}</td>
                    <td>{{ $log->updated_at->format('Y-m-d H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    <nav>
        <ul class="pagination" id="logs-pagination">
            {{ $logs->links() }}
        </ul>
    </nav>
</div>
@endsection

@push('scripts')
<script>
    function fetchReadingLogs(page = 1) {
        const user = $('#filter-user').val();
        const from = $('#filter-from').val();
        const to = $('#filter-to').val();
        $.get("{{ route('admin.logs.readings') }}", { page, user, from, to }, function(html) {
            const newBody = $(html).find('table tbody').html();
            $('table tbody').html(newBody);
            const newPagination = $(html).find('#logs-pagination').html();
            $('#logs-pagination').html(newPagination);
        });
    }

    $(function() {
        $('#apply-filters').on('click', function(e){ e.preventDefault(); fetchReadingLogs(1); });
        $(document).on('click', '#logs-pagination a', function(e){ e.preventDefault(); const href = $(this).attr('href'); const page = new URL(href).searchParams.get('page'); fetchReadingLogs(page); });
    });
</script>
@endpush
