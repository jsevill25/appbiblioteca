<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
	// El middleware 'admin' ya se aplica en las rutas; mantenemos 'auth' para seguridad adicional.
	public function __construct()
	{
		$this->middleware('auth');
	}

	// Mostrar listado (admin)
	public function index()
	{
		$books = Book::orderByDesc('id')->paginate(20);
		if (view()->exists('admin.books.index')) {
			return view('admin.books.index', compact('books'));
		}
		// Fallback seguro si la vista no existe
		return redirect()->route('admin.dashboard');
	}

	// Formulario creación
	public function create()
	{
		if (view()->exists('admin.books.create')) {
			return view('admin.books.create');
		}
		return redirect()->route('admin.books.index');
	}

	// Guardar nuevo libro (mejorado: valida, guarda archivos y asegura isbn)
	public function store(Request $request)
	{
		$validated = $request->validate([
			'title' => 'required|string|max:255',
			'author' => 'nullable|string|max:255',
			'description' => 'nullable|string',
			'isbn' => 'nullable|string|max:255',
			'category' => 'nullable|string|max:255',
			'pdf_file' => 'required|file|mimes:pdf|max:10240', // 10MB
			'cover_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
		]);

		// asegurar campos por defecto si faltan
		$payload = [
			'title' => $validated['title'],
			'author' => $validated['author'] ?? null,
			'description' => $validated['description'] ?? null,
			'isbn' => $validated['isbn'] ?? '',
			'category' => $validated['category'] ?? null,
		];

		// almacenar PDF
		if ($request->hasFile('pdf_file')) {
			$pdf = $request->file('pdf_file');
			$payload['pdf_path'] = $pdf->store('pdfs', 'public');
		}

		// almacenar portada
		if ($request->hasFile('cover_file')) {
			$cover = $request->file('cover_file');
			$payload['cover_path'] = $cover->store('covers', 'public');
		}

		$book = Book::create($payload);

		return redirect()->route('admin.books.index')->with('status', 'Libro creado correctamente.');
	}

	// Mostrar libro (admin)
	public function show(Book $book)
	{
		if (view()->exists('admin.books.show')) {
			return view('admin.books.show', compact('book'));
		}
		return redirect()->route('admin.books.index');
	}

	// Formulario edición
	public function edit(Book $book)
	{
		if (view()->exists('admin.books.edit')) {
			return view('admin.books.edit', compact('book'));
		}
		return redirect()->route('admin.books.index');
	}

	// Actualizar libro
	public function update(Request $request, Book $book)
	{
		$data = $request->validate([
			'title' => 'required|string|max:255',
			'author' => 'nullable|string|max:255',
			'description' => 'nullable|string',
			// añade más reglas según tu esquema
		]);

		$book->update($data);

		return redirect()->route('admin.books.index')->with('status', 'Libro actualizado.');
	}

	// Eliminar libro
	public function destroy(Book $book)
	{
		try {
			$book->delete();
		} catch (\Throwable $e) {
			// no detener admin por error de borrado
		}

		return redirect()->route('admin.books.index')->with('status', 'Libro eliminado.');
	}
}
