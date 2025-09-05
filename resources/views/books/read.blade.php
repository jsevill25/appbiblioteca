@php
 $layout = auth()->check() && auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app';
@endphp

@extends($layout)
@section('content')
@php
  // Defensa: history puede no existir; obtener lastPage de forma segura
 $history = $history ?? null;

  // Valor por defecto
 $lastPage = 1;

  // Si el controlador pasó $page por query o similar, usarlo como fallback
 if (isset($page) && is_numeric($page) && (int)$page > 0) {
 $lastPage = (int)$page; }

  // Si $history es un objeto y contiene last_page_read válido, usarlo
if (is_object($history) && property_exists($history, 'last_page_read') && $history->last_page_read) {
 $lastPage = (int) $history->last_page_read;
}
@endphp

<div class="container">
 {{-- Título y controles superiores --}}
  <div class="row">
     <div class="col-12 text-center my-3">
  {{-- Título principal ahora simula la tapa --}}
  <h2 class="book-title-cover">{{ $book->title }}</h2>
 <p class="small text-muted mb-3">Estás en la página: <span id="current-page-display">{{ $lastPage }}</span></p>
 <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">Volver al Catálogo</a>
    </div>
  </div>
  
  <div class="row justify-content-center">
    <div class="col-12 col-lg-9">
 
 {{-- Controles (se mueven un poco más arriba para separarlos del libro) --}}
 <div class="d-flex mb-3 align-items-center reader-controls">
   <button id="prevPage" class="btn btn-sm btn-dark me-2">Pág. Anterior</button>
   <button id="nextPage" class="btn btn-sm btn-dark me-4">Pág. Siguiente</button>

   <div class="ms-2 me-auto small text-muted align-self-center page-counter">Página: <span id="current-page">{{ $lastPage }}</span> / <span id="total-pages">...</span></div>

   <div class="btn-group ms-2">
     {{-- Lógica PHP sin modificar (Abrir, Descargar, Compacto, Guardar) --}}
     @php
        // defensa: evitar usar $book->id si $book no está definido
        $hasBook = isset($book) && is_object($book) && isset($book->id);
        $file = $hasBook ? ($book->pdf_path ?? $book->file ?? null) : null;
        $fileUrl = $file ? (\Illuminate\Support\Str::startsWith($file, ['http://','https://']) ? $file : asset('storage/'.$file)) : null;
        $isPdf = $fileUrl ? \Illuminate\Support\Str::endsWith(strtolower($fileUrl), '.pdf') : false;

        // isSaved seguro
        $isSaved = false;
        if ($hasBook && auth()->check() && method_exists(auth()->user(), 'books')) {
            try {
                $isSaved = auth()->user()->books()->where('books.id', $book->id)->exists();
            } catch (\Throwable $e) {
                $isSaved = false;
            }
        }

        // generar URLs de forma segura (solo si $book existe y la ruta está definida)
        $saveUrl = null;
        $removeUrl = null;
        if ($hasBook) {
            if (\Illuminate\Support\Facades\Route::has('profile.books.save')) {
                try { $saveUrl = route('profile.books.save', ['book' => $book->id]); } catch (\Throwable $e) { $saveUrl = null; }
            }
            if (\Illuminate\Support\Facades\Route::has('profile.books.remove')) {
                try { $removeUrl = route('profile.books.remove', ['book' => $book->id]); } catch (\Throwable $e) { $removeUrl = null; }
            }
        }
     @endphp
     @if($fileUrl)
  <a id="openNewTab" href="{{ $fileUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">Abrir</a>
  <a id="downloadBtn" href="{{ $fileUrl }}" download class="btn btn-sm btn-outline-secondary">Descargar</a>
     @endif
     <button id="decreaseText" class="btn btn-sm btn-outline-secondary" title="Reducir texto">A-</button>
     <button id="increaseText" class="btn btn-sm btn-outline-secondary" title="Aumentar texto">A+</button>
     <button id="toggleContrast" class="btn btn-sm btn-outline-secondary" title="Alternar contraste">Contraste</button>
     <button id="toggleCompact" class="btn btn-sm btn-outline-dark">Compacto</button>
     <button id="toggleFullscreen" class="btn btn-sm btn-outline-primary" title="Pantalla completa">Pantalla completa</button>

     @auth
  <button id="saveBookBtn" class="btn btn-sm {{ $isSaved ? 'btn-secondary' : 'btn-outline-success' }}" data-saved="{{ $isSaved ? '1' : '0' }}">
    {{ $isSaved ? 'Guardado' : 'Guardar' }}
  </button>
     @else
  <a href="{{ route('login') }}" class="btn btn-sm btn-outline-success">Guardar</a>
     @endauth
   </div>
 </div>
 
 {{-- Nuevo contenedor para el efecto de libro --}}
 <div id="reader-wrapper" class="reader-wrapper book-look mb-4">
   <div class="book-spine"></div> {{-- Lomo del libro --}}
   <div id="reader-container" class="reader-frame book-pages bg-white">
			<div id="viewer-canvas" class="w-100 h-100 d-flex justify-content-center align-items-center">
				<div id="loadingState" class="text-muted small">Cargando lector...</div>
			</div>

			<!-- mensaje visible para usuarios si el pdf no puede renderizarse -->
			<div id="viewerMessage" class="text-center small text-muted mt-2" style="display:none"></div>

			<div id="fallbackContainer" style="display:none; width:100%; height:100%;">
  @if($fileUrl)
    @if($isPdf)
      <object id="fallbackObject" data="{{ $fileUrl }}" type="application/pdf" width="100%" height="100%">
   <p class="p-3">No se puede mostrar el PDF aquí. <a href="{{ $fileUrl }}" target="_blank" rel="noopener">Abrir en nueva pestaña</a> o <a href="{{ $fileUrl }}" download>descargar</a>.</p>
      </object>
    @else
      <iframe id="fallbackIframe" src="{{ $fileUrl }}" frameborder="0" width="100%" height="100%" allowfullscreen></iframe>
    @endif
  @else
    <div class="p-3">No hay archivo disponible para leer.</div>
  @endif
     </div>
   </div>
 </div>

     </div>
  </div>
</div>

@push('styles')
<style>
/* --- Reader-specific styles only (safe, non-intrusive) --- */

/* Container + frame */
.reader-wrapper { max-width:auto; margin: 0 auto; position: relative; }
.reader-frame {
  height: 70vh;
  overflow: hidden;
  background: #2c2828ff;
  position: relative;
  border-radius: 8px;
}

/* Viewer canvas area: allow vertical scroll so full page visible */
#viewer-canvas {
  padding: 0.5rem;
  max-height: 100%;
  overflow-y: auto;
  box-sizing: border-box;
}

/* Ensure canvas is responsive and scrollable */
#viewer-canvas > canvas {
  display: block;
  max-width: 100%;
  width: 100% !important;
  height: auto !important;
  margin-top:auto;
}

/* Book visual accents (do not change global behavior) */
.book-title-cover { font-family: 'Times New Roman', serif; font-style: italic; color: #333; }
.book-spine { position:absolute; left:-10px; top:0; bottom:0; width:14px; background:#6b3e26; border-radius:4px 0 0 4px; box-shadow:-2px 0 6px rgba(0,0,0,0.15); }

/* Small UI tweaks for reader controls (scoped) */
.reader-controls .btn { font-size: 0.85rem; }

/* Fullscreen mode (scoped, non-intrusive) */
.reader-wrapper.fullscreen {
	position: fixed;
	inset: 0;
	z-index: 2000;
	max-width: none;
	width: 100%;
	height: 100vh;
	margin: 0;
	padding: 1rem;
	background: #fff;
	display: flex;
	align-items: center;
	justify-content: center;
}
.reader-wrapper.fullscreen .reader-frame {
	height: calc(100vh - 4rem);
}

/* Accessibility controls styling (UI only) */
.reader-controls .access-btn { padding: .25rem .6rem; font-size: .85rem; }

/* Keep everything else untouched by this view */
</style>
@endpush
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {
	// Valores desde PHP
	const fileUrlRaw = {!! json_encode($fileUrl ?? null) !!};
	const fileUrl = fileUrlRaw ? (fileUrlRaw.startsWith('/') ? (location.origin + fileUrlRaw) : fileUrlRaw) : null;
	const isPdf = {!! json_encode($isPdf ?? false) !!};
	const bookId = {!! json_encode($book->id ?? null) !!};
	let currentPage = Number({!! json_encode($lastPage ?? 1) !!}) || 1;

	// Elementos
	const viewerCanvasDiv = document.getElementById('viewer-canvas');
	const loadingState = document.getElementById('loadingState');
	const viewerMessageEl = document.getElementById('viewerMessage');
	const fallbackContainer = document.getElementById('fallbackContainer');
	const totalPagesEl = document.getElementById('total-pages');

	function showViewerMessage(msg) {
		if (!viewerMessageEl) return;
		viewerMessageEl.textContent = msg || '';
		viewerMessageEl.style.display = msg ? 'block' : 'none';
	}

	function showFallback() {
		if (viewerCanvasDiv) viewerCanvasDiv.style.display = 'none';
		if (fallbackContainer) fallbackContainer.style.display = 'block';
	}

	// Load script helper
	async function loadScript(src) {
		return new Promise((resolve, reject) => {
			const s = document.createElement('script');
			s.src = src;
			s.onload = () => resolve(true);
			s.onerror = () => reject(new Error('Failed to load ' + src));
			document.head.appendChild(s);
		});
	}

	// Ensure pdfjs available
	async function ensurePdfJs() {
		if (window.pdfjsLib) return window.pdfjsLib;
		const local = "{{ asset('js/pdf.min.js') }}";
		const cdn = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.min.js";
		try { await loadScript(local); return window.pdfjsLib; } catch {}
		try { await loadScript(cdn); return window.pdfjsLib; } catch {}
		return null;
	}

	const pdfjs = await ensurePdfJs();
	if (!pdfjs) {
		showViewerMessage('No se pudo cargar la librería de lectura (PDF.js).');
		loadingState && (loadingState.style.display = 'none');
		return;
	}

	// Worker setup
	const localWorker = "{{ asset('js/pdf.worker.min.js') }}";
	const cdnWorker = "https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.14.305/pdf.worker.min.js";
	try { pdfjs.GlobalWorkerOptions.workerSrc = localWorker; } catch { pdfjs.GlobalWorkerOptions.workerSrc = cdnWorker; }

	// Canvas init
	const canvas = document.createElement('canvas');
	const ctx = canvas.getContext('2d');
	canvas.style.display = 'block';
	canvas.style.width = '100%';
	canvas.style.height = 'auto';

	// small check for fileURL access
	async function checkFileAccessible(url) {
		if (!url) return false;
		try {
			const res = await fetch(url, { method: 'GET', headers: { 'Range': 'bytes=0-0' }, credentials: 'same-origin' });
			return res.ok || res.status === 206;
		} catch (e) {
			return false;
		}
	}

	// Render helpers (scale using DPR and allow vertical scroll)
	function computeRender(page, containerWidth) {
		const base = page.getViewport({ scale: 1 });
		const dpr = window.devicePixelRatio || 1;
		const cssWidth = Math.max(100, containerWidth);
		const scaleForCss = cssWidth / base.width;
		const renderViewport = page.getViewport({ scale: scaleForCss * dpr });
		const cssHeight = base.height * scaleForCss;
		return { renderViewport, cssHeight };
	}

	async function renderPage(pageNum) {
		if (!pdfDoc) return;
		try {
			const page = await pdfDoc.getPage(pageNum);
			const containerWidth = Math.max(100, viewerCanvasDiv.clientWidth - 16);
			const { renderViewport, cssHeight } = computeRender(page, containerWidth);

			canvas.width = Math.floor(renderViewport.width);
			canvas.height = Math.floor(renderViewport.height);

			canvas.style.width = Math.floor(containerWidth) + 'px';
			canvas.style.height = Math.floor(cssHeight) + 'px';

			const renderContext = { canvasContext: ctx, viewport: renderViewport };
			await page.render(renderContext).promise;

			if (!viewerCanvasDiv.contains(canvas)) {
				viewerCanvasDiv.innerHTML = '';
				viewerCanvasDiv.appendChild(canvas);
			}

			// update counters
			const curEl = document.getElementById('current-page');
			const curDisp = document.getElementById('current-page-display');
			if (curEl) curEl.textContent = pageNum;
			if (curDisp) curDisp.textContent = pageNum;

			updateReadingHistory(pageNum);
		} catch (err) {
			console.error('Render error', err);
			showViewerMessage('Error al renderizar la página.');
			showFallback();
		}
	}

	// update history
	async function updateReadingHistory(page) {
		if (!bookId) return;
		try {
			const finished = pdfDoc && page >= pdfDoc.numPages;
			await fetch('/api/history/update', {
				method: 'POST',
				headers: { 'Content-Type':'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content') },
				body: JSON.stringify({ book_id: bookId, last_page_read: page, finished: finished })
			});
		} catch (e) {
			console.warn('history update failed', e);
		}
	}

	// load pdf (attempt ArrayBuffer via fetch then fallback to url)
	let pdfDoc = null;
	async function initPdf() {
		if (!fileUrl || !isPdf) { showViewerMessage('PDF no disponible'); showFallback(); return; }
		loadingState && (loadingState.style.display = 'block');
		try {
			let loaded = null;
			// try fetch with same-origin (for protected files in storage)
			try {
				const accessible = await checkFileAccessible(fileUrl);
				if (accessible) {
					const resp = await fetch(fileUrl, { method: 'GET', credentials: 'same-origin' });
					if (!resp.ok) throw new Error('fetch failed');
					const ab = await resp.arrayBuffer();
					loaded = await pdfjs.getDocument({ data: ab }).promise;
				}
			} catch (e) {
				// fall through to try url
			}
			if (!loaded) loaded = await pdfjs.getDocument({ url: fileUrl }).promise;
			pdfDoc = loaded;
		} catch (err) {
			console.error('Load PDF error', err);
			showViewerMessage('No se puede mostrar el PDF aquí (CORS/archivo inaccesible). Usa Abrir/Descargar.');
			showFallback();
			loadingState && (loadingState.style.display = 'none');
			return;
		}

		// ensure page bounds
		if (pdfDoc && typeof pdfDoc.numPages === 'number') {
			if (currentPage < 1) currentPage = 1;
			if (currentPage > pdfDoc.numPages) currentPage = pdfDoc.numPages;
		}
		if (totalPagesEl) totalPagesEl.textContent = pdfDoc.numPages || '...';
		viewerCanvasDiv.innerHTML = ''; viewerCanvasDiv.appendChild(canvas);
		loadingState && (loadingState.style.display = 'none');
		await renderPage(currentPage);
	}

	// controls
	document.getElementById('prevPage')?.addEventListener('click', function () { if (pdfDoc && currentPage>1) { currentPage--; renderPage(currentPage);} });
	document.getElementById('nextPage')?.addEventListener('click', function () { if (pdfDoc && currentPage<pdfDoc.numPages) { currentPage++; renderPage(currentPage);} });

	// compact / fullscreen handlers
	document.getElementById('toggleCompact')?.addEventListener('click', function(){ document.querySelector('.reader-wrapper')?.classList.toggle('compact'); if (pdfDoc) renderPage(currentPage); });
	document.getElementById('toggleFullscreen')?.addEventListener('click', function(){
		const w = document.querySelector('.reader-wrapper');
		if (!w) return;
		const active = w.classList.toggle('fullscreen');
		document.body.classList.toggle('reader-fullscreen', active);
		if (pdfDoc) renderPage(currentPage);
	});

	// Accessibility: UI font size
	let uiFontSize = Number(localStorage.getItem('readerUiFontSize') || 16);
	function applyUiFontSize(){ document.documentElement.style.setProperty('--reader-ui-font-size', uiFontSize+'px'); localStorage.setItem('readerUiFontSize', uiFontSize); }
	document.getElementById('increaseText')?.addEventListener('click', function(){ uiFontSize = Math.min(28, uiFontSize+1); applyUiFontSize(); });
	document.getElementById('decreaseText')?.addEventListener('click', function(){ uiFontSize = Math.max(12, uiFontSize-1); applyUiFontSize(); });
	applyUiFontSize();

	// Contrast toggle
	let highContrast = localStorage.getItem('readerHighContrast') === '1';
	function applyContrast() { document.body.classList.toggle('reader-high-contrast', highContrast); localStorage.setItem('readerHighContrast', highContrast ? '1':'0'); }
	document.getElementById('toggleContrast')?.addEventListener('click', function(){ highContrast = !highContrast; applyContrast(); });
	applyContrast();

	// Save/Remove behavior (already secured in blade)
	const saveUrl = {!! json_encode($saveUrl ?? null) !!};
	const removeUrl = {!! json_encode($removeUrl ?? null) !!};
	const saveBtn = document.getElementById('saveBookBtn');
	if (saveBtn) {
		saveBtn.addEventListener('click', async function(e) {
			e.preventDefault();
			const saved = this.dataset.saved === '1';
			const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
			if (saved) {
				if (!removeUrl) return;
				try { const r = await fetch(removeUrl, { method: 'DELETE', headers: { 'X-CSRF-TOKEN': token } }); if (r.ok) setSavedUI(false); } catch(e){ console.error(e); }
			} else {
				if (!saveUrl) return;
				try { const r = await fetch(saveUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': token } }); if (r.ok) setSavedUI(true); } catch(e){ console.error(e); }
			}
		});
	}
	function setSavedUI(saved) { if (!saveBtn) return; saveBtn.dataset.saved = saved ? '1' : '0'; saveBtn.classList.toggle('btn-secondary', saved); saveBtn.classList.toggle('btn-outline-success', !saved); saveBtn.textContent = saved ? 'Guardado' : 'Guardar'; }

	// init
	await initPdf();
});
</script>
@endpush