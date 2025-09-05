@extends('layouts.admin')
@section('content')
<div class="container">
    <h3>Logs de Descargas</h3>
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
                <th>IP</th>
                <th>User Agent</th>
                <th>Fecha</th>
            </tr>
        </thead>
        <tbody>
            @foreach($logs as $log)
                <tr>
                    <td>{{ $log->id }}</td>
                    <td>{{ $log->user?->name ?? 'Invitado' }}</td>
                    <td>{{ $log->book?->title }}</td>
                    <td>{{ $log->ip_address }}</td>
                    <td style="max-width:300px; overflow:auto;">{{ $log->user_agent }}</td>
                    <td>{{ $log->downloaded_at->format('Y-m-d H:i') }}</td>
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
    function fetchLogs(page = 1) {
        const user = $('#filter-user').val();
        const from = $('#filter-from').val();
        const to = $('#filter-to').val();
        $.get("{{ route('admin.logs.downloads') }}", { page, user, from, to }, function(html) {
            // replace the table body
            const newBody = $(html).find('table tbody').html();
            $('table tbody').html(newBody);
            const newPagination = $(html).find('#logs-pagination').html();
            $('#logs-pagination').html(newPagination);
        });
    }

    $(function() {
        $('#apply-filters').on('click', function(e){ e.preventDefault(); fetchLogs(1); });
        $(document).on('click', '#logs-pagination a', function(e){ e.preventDefault(); const href = $(this).attr('href'); const page = new URL(href).searchParams.get('page'); fetchLogs(page); });
    });
</script>
@endpush
