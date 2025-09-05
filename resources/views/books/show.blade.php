@php
    $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp
@extends($layout)
@section('content')
<div class="container py-3">
	<div class="row">
		<div class="col-12 col-lg-8 mx-auto">
			<div class="mb-3 d-flex justify-content-between align-items-start">
				<div>
					<h3 class="mb-1">{{ $book->title }}</h3>
					<p class="mb-0 text-muted small">{{ $book->author }}</p>
				</div>
				<div class="text-end">
					<a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">Volver</a>
				</div>
			</div>

			@if($book->description)
				<p class="text-muted mb-3">{{ $book->description }}</p>
			@endif

			@php
				// Resuelve URL del archivo (soporta rutas absolutas CDN y storage)
				$file = $book->file ?? $book->file_path ?? null;
				if ($file) {
					$fileUrl = Str::startsWith($file, ['http://','https://']) ? $file : asset('storage/'.$file);
				} else {
					$fileUrl = null;
				}
				// Determinar si parece un PDF para usar object/embed
				$isPdf = $fileUrl && Str::endsWith(strtolower($fileUrl), '.pdf');
			@endphp

			<div id="reader" class="reader-wrapper mb-4">
				<div class="d-flex justify-content-between align-items-center mb-2">
					<div class="small text-muted">Lector</div>
					<div class="btn-group">
						@if($fileUrl)
							<a href="{{ $fileUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Abrir en nueva pestaña</a>
							<a href="{{ $fileUrl }}" download class="btn btn-sm btn-outline-secondary">Descargar</a>
						@endif
						<button id="toggleCompact" class="btn btn-sm btn-outline-dark">Compacto</button>
					</div>
				</div>

				@if($fileUrl)
					<div class="reader-frame bg-light">
						@if($isPdf)
							<object data="{{ $fileUrl }}" type="application/pdf" width="100%" height="100%">
								<p class="p-3">No se puede mostrar el PDF en este navegador. <a href="{{ $fileUrl }}" target="_blank" rel="noopener">Ábralo en una nueva pestaña</a> o descárguelo.</p>
							</object>
						@else
							<iframe id="readerIframe" src="{{ $fileUrl }}" frameborder="0" width="100%" height="100%" allowfullscreen></iframe>
						@endif
					</div>
				@else
					<div class="alert alert-warning mb-0 small">No hay archivo disponible para leer.</div>
				@endif
			</div>
		</div>
	</div>
</div>

@push('styles')
<style>
/* Estilos profesionales y compactos para el lector */
.reader-wrapper {
	max-width: 900px;
	margin: 0 auto;
}
.reader-wrapper .reader-frame {
	height: 70vh;
	border: 1px solid rgba(0,0,0,0.08);
	border-radius: 8px;
	overflow: hidden;
	box-shadow: 0 6px 18px rgba(0,0,0,0.06);
	background: #fff;
}
/* Compacto: menos alto y más contenido visible en móviles */
.reader-wrapper.compact .reader-frame {
	height: 48vh;
}

/* Responsive adjustments */
@media (max-width: 767.98px) {
	.reader-wrapper .reader-frame { height: 60vh; }
	.reader-wrapper.compact .reader-frame { height: 40vh; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
	const wrapper = document.querySelector('.reader-wrapper');
	const btn = document.getElementById('toggleCompact');
	if (!btn || !wrapper) return;
	btn.addEventListener('click', function () {
		wrapper.classList.toggle('compact');
		btn.textContent = wrapper.classList.contains('compact') ? 'Expandir' : 'Compacto';
	});
});
</script>
@endpush

@endsection