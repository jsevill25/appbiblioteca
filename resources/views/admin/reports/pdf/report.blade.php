<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        .header { text-align:center; margin-bottom:20px }
        table { width:100%; border-collapse: collapse; }
        table th, table td { border: 1px solid #ddd; padding:6px; }
    </style>
</head>
<body>
    <div class="header"><h2>Reporte de Uso - Biblioteca</h2></div>
    <h4>Top Libros</h4>
    <table>
        <thead><tr><th>#</th><th>Título</th><th>Autor</th><th>Lecturas</th></tr></thead>
        <tbody>
            @foreach($top_books as $i => $book)
                <tr>
                    <td>{{ $i+1 }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->author }}</td>
                    <td>{{ $book->times_read }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h4 class="mt-4">Usuario más activo</h4>
    @if($most_active_user)
        <p>{{ $most_active_user->user?->name ?? 'Usuario #' . $most_active_user->user_id }} — Lecturas: {{ $most_active_user->reads }}</p>
    @else
        <p>No hay datos de actividad.</p>
    @endif

</body>
</html>