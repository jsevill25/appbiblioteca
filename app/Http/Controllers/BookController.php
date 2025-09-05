<?php
namespace App\Http\Controllers;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Download;
use App\Notifications\BookUploadedNotification;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use App\Models\ReadingHistory;
class BookController extends Controller
{
    public function index() {
        $query = request()->input('q');
        $category = request()->input('category');

        $booksQuery = Book::query();
        if ($query) {
            $booksQuery->where(function($q) use ($query) {
                $q->where('title', 'like', "%{$query}%")
                  ->orWhere('author', 'like', "%{$query}%")
                  ->orWhere('isbn', 'like', "%{$query}%");
            });
            // increase search counter
            Book::where('title', 'like', "%{$query}%")->orWhere('author', 'like', "%{$query}%")->increment('times_searched');
        }
        if ($category) {
            $booksQuery->where('category', $category);
        }

        $books = $booksQuery->paginate(12)->withQueryString();

        // If the admin area requested the listing, return admin view
        if (request()->route() && str_starts_with(request()->route()->getName() ?? '', 'admin.')) {
            return view('admin.books.index', compact('books'));
        }

        // For AJAX requests from UI, return JSON
        if (request()->ajax()) {
            return response()->json($books);
        }

        return view('books.index', compact('books'));
    }
    public function create() {
        return view('books.create');
    }
    public function store(Request $request) {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => 'required|string|unique:books,isbn',
            'pdf_file' => 'required|mimes:pdf|max:20480', // 20MB
            'cover_file' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
            'category' => 'nullable|string|max:100',
        ]);
        $path = $request->file('pdf_file')->store('pdfs', 'public');
        $coverPath = null;
        if ($request->hasFile('cover_file')) {
            $coverPath = $request->file('cover_file')->store('covers', 'public');
        }

        $bookData = [
            'title' => $request->title,
            'author' => $request->author,
            'description' => $request->description,
            'isbn' => $request->isbn,
            'pdf_path' => $path,
            'cover_path' => $coverPath,
        ];

        // Only include 'category' if the database actually has that column
        if (Schema::hasColumn('books', 'category')) {
            $bookData['category'] = $request->category;
        }

        $book = Book::create($bookData);

        // Notify admins that a new book was uploaded (notify all users with role 'admin')
        try {
            $admins = \App\Models\User::where('role', 'admin')->get();
            if ($admins->isNotEmpty()) {
                Notification::send($admins, new BookUploadedNotification($book->title, $book->author));
            }
        } catch (\Throwable $e) {
            // don't break flow if notifications fail; log if needed
        }
        // If AJAX, return JSON
        if ($request->ajax()) {
            return response()->json(['status' => 'success', 'book' => $book]);
        }

        // Admin route may expect admin index
        if (request()->route() && str_starts_with(request()->route()->getName() ?? '', 'admin.')) {
            return redirect()->route('admin.books.index')->with('success', 'Libro creado exitosamente.');
        }

        return redirect()->route('books.index')->with('success', 'Libro creado exitosamente.');
    }
    
    public function read(Request $request, Book $book)
    {
        $user = $request->user();

        // Registrar que el usuario vio el libro (pivot viewed_books)
        if ($user && method_exists($user, 'viewedBooks')) {
            try {
                $user->viewedBooks()->syncWithoutDetaching([$book->id]);
                // Forzar update del timestamp del pivot (última vista)
                $user->viewedBooks()->updateExistingPivot($book->id, ['updated_at' => now()]);
            } catch (\Throwable $e) {
                // no detener si falla
            }
        }

        // Si el usuario está autenticado, aseguramos/creamos ReadingHistory (inicia lectura)
        if ($user) {
            try {
                ReadingHistory::updateOrCreate(
                    ['user_id' => $user->id, 'book_id' => $book->id],
                    ['started_at' => now()] // no sobreescribe started_at si ya existe (updateOrCreate lo actualizará; si quieres conservar el original, manejarlo con first/update)
                );
            } catch (\Throwable $e) {
                // ignore
            }
        }

        // Intentar mostrar la vista preferida (admin o lector público)
        if (auth()->check() && (auth()->user()->role ?? '') === 'admin' && view()->exists('admin.books.show')) {
            return view('admin.books.show', compact('book'));
        }

        // Preferir la vista de lector si existe
        if (view()->exists('books.read')) {
            // pasar también el historial existente si existe
            $history = null;
            if ($user) {
                $history = ReadingHistory::where('user_id', $user->id)->where('book_id', $book->id)->first();
            }
            return view('books.read', compact('book','history'));
        }

        // Fallback
        return view('books.show', compact('book'));
    }
    
    public function download(Book $book)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Log download
        Download::create([
            'user_id' => auth()->id() ?: null,
            'book_id' => $book->id,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'downloaded_at' => now(),
        ]);

        return Storage::disk('public')->download($book->pdf_path, $book->title . '.pdf');
    }
    public function destroy(Book $book) {
        Storage::disk('public')->delete($book->pdf_path);
        // delete cover only if it's stored locally (not an external URL)
        if ($book->cover_path && !preg_match('/^https?:\/\//', $book->cover_path)) {
            Storage::disk('public')->delete($book->cover_path);
        }
        $book->delete();
        if (request()->ajax()) {
            return response()->json(['status' => 'success']);
        }

        if (request()->route() && str_starts_with(request()->route()->getName() ?? '', 'admin.')) {
            return redirect()->route('admin.books.index')->with('success', 'Libro eliminado exitosamente.');
        }

        return redirect()->route('books.index')->with('success', 'Libro eliminado exitosamente.');
    }
    /**
     * Mostrar un libro (compatible con rutas admin.* que apunten a este método).
     * Si existe una vista admin.books.show la usará para administradores.
     */
    public function show(Request $request, Book $book)
    {
        // registrar vista del libro (si usuario autenticado)
        $user = $request->user();
        if ($user && method_exists($user, 'viewedBooks')) {
            try {
                // syncWithoutDetaching + touch timestamps (updated_at) -> marca último view
                $user->viewedBooks()->syncWithoutDetaching([$book->id]);
                // force update pivot timestamp
                $user->viewedBooks()->updateExistingPivot($book->id, ['updated_at' => now()]);
            } catch (\Throwable $e) {
                // no bloquear si hay error en la insert/update
            }
        }

        // elegir vista admin/public según rol y existencia de vistas
        if (auth()->check() && auth()->user()->role === 'admin' && view()->exists('admin.books.show')) {
            return view('admin.books.show', compact('book'));
        }

        if (view()->exists('books.read')) {
            return view('books.read', compact('book'));
        }

        return view('books.show', compact('book'));
    }
}
