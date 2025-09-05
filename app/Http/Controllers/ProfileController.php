<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use App\Models\User;
use App\Models\Book;
use App\Models\ReadingHistory;

class ProfileController extends Controller
{
	public function __construct()
	{
		$this->middleware('auth');
	}

	// Mostrar perfil (show)
	public function show(Request $request)
	{
		$user = $request->user();

		// Lecturas (ReadingHistory)
		$recentReads = collect();
		$recentReadsCount = 0;
		try {
			$recentReads = ReadingHistory::with('book')
				->where('user_id', $user->id)
				->orderByDesc('updated_at')
				->take(8)
				->get();
			$recentReadsCount = ReadingHistory::where('user_id', $user->id)->count();
		} catch (\Throwable $e) {
			$recentReads = collect();
			$recentReadsCount = 0;
		}

		// Libros vistos — orden por pivot.updated_at (últimas vistas)
		$viewedBooks = collect();
		$viewedCount = 0;
		try {
			if (method_exists($user, 'viewedBooks')) {
				$viewedBooks = $user->viewedBooks()
					->orderByDesc('viewed_books.updated_at')
					->take(12)
					->get();
				$viewedCount = $user->viewedBooks()->count();
			}
		} catch (\Throwable $e) {
			$viewedBooks = collect();
			$viewedCount = 0;
		}

		// Mis libros (guardados)
		$userBooks = collect();
		try {
			if (method_exists($user, 'books')) {
				$userBooks = $user->books()->latest()->take(12)->get();
			}
		} catch (\Throwable $e) {
			$userBooks = collect();
		}

		return view('profile.show', compact('user', 'recentReads', 'recentReadsCount', 'viewedBooks', 'viewedCount', 'userBooks'));
	}

	// Actualizar nombre/email
	public function update(Request $request)
	{
		$user = $request->user();

		$data = $request->validate([
			'name' => ['required','string','max:255'],
			'email' => ['required','email','max:255', Rule::unique('users')->ignore($user->id)],
		]);

		$user->update($data);

		return redirect()->route('profile.show')->with('status','Datos actualizados correctamente.');
	}

	// Mostrar todos los libros del usuario (paginado)
	public function books(Request $request)
	{
		$user = $request->user();
		$userBooks = collect();

		try {
			if (method_exists($user, 'books')) {
				$userBooks = $user->books()->latest()->paginate(24);
			}
		} catch (\Throwable $e) {
			$userBooks = collect();
		}

		return view('profile.books', compact('user','userBooks'));
	}

	// Historial completo (paginado)
	public function history(Request $request)
	{
		$user = $request->user();
		$recentReads = collect();
		$viewedBooks = collect();

		try {
			if (method_exists($user, 'books')) {
				$recentReads = $user->books()->latest('book_user.last_read_at')->paginate(30);
			}
		} catch (\Throwable $e) {
			$recentReads = collect();
		}

		try {
			if (method_exists($user, 'viewedBooks')) {
				$viewedBooks = $user->viewedBooks()->latest()->paginate(30);
			}
		} catch (\Throwable $e) {
			$viewedBooks = collect();
		}

		return view('profile.history', compact('user','recentReads','viewedBooks'));
	}

	// Actualizar avatar - ahora guarda en table profiles
	public function updateAvatar(Request $request)
	{
		$request->validate([
			'avatar' => 'required|image|max:2048', // 2MB
		]);

		$user = $request->user();
		$file = $request->file('avatar');

		$path = $file->store('avatars', 'public'); // storage/app/public/avatars

		// obtener profile existente o crear/update
		$profile = $user->profile()->first();

		// eliminar avatar antiguo si existía en profile
		if ($profile && $profile->avatar) {
			try {
				\Illuminate\Support\Facades\Storage::disk('public')->delete($profile->avatar);
			} catch (\Throwable $e) {
				// no bloquear si falla el borrado
			}
		}

		// updateOrCreate asegura que exista perfil
		$user->profile()->updateOrCreate(
			['user_id' => $user->id],
			['avatar' => $path]
		);

		return redirect()->route('profile.show')->with('status', 'Avatar actualizado correctamente.');
	}

	// Guardar libro en la lista del usuario
	public function saveBook(Request $request, Book $book)
	{
		$user = $request->user();

		if (method_exists($user, 'books')) {
			$user->books()->syncWithoutDetaching([$book->id]);
		}

		if ($request->expectsJson()) {
			return response()->json(['message' => 'Libro guardado', 'book_id' => $book->id], 200);
		}

		return back()->with('status', 'Libro guardado en tus libros.');
	}

	// Quitar libro de la lista del usuario
	public function removeBook(Request $request, Book $book)
	{
		$user = $request->user();
		if (method_exists($user, 'books')) {
			$user->books()->detach($book->id);
		}

		if ($request->expectsJson()) {
			return response()->json(['message' => 'Libro eliminado', 'book_id' => $book->id], 200);
		}

		return back()->with('status', 'Libro retirado de tus libros.');
	}
}
