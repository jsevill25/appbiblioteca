<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\BookController as AdminBookController;
use App\Http\Controllers\Admin\UserController as AdminUserController;

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Public catalog listing (searchable)
Route::get('/books', [App\Http\Controllers\BookController::class, 'index'])->name('books.index');

// --- Rutas de Administración (Protegidas por 'admin') ---
Route::middleware(['auth', 'admin'])->group(function () {
    // Panel de Administración / CRUD básico de libros
    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('books', AdminBookController::class);
        // Admin dashboard
        Route::get('/admin/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/reports/monthly', [ReportController::class, 'monthlyUsage'])->name('reports.monthly');
        // Admin audit logs
        Route::get('/logs/downloads', [App\Http\Controllers\Admin\AuditController::class, 'downloads'])->name('logs.downloads');
        Route::get('/logs/readings', [App\Http\Controllers\Admin\AuditController::class, 'readings'])->name('logs.readings');
        // Reports dashboard
        Route::get('/reports/dashboard', [App\Http\Controllers\ReportController::class, 'monthlyUsage'])->name('reports.dashboard');
        Route::get('/reports/stats', [App\Http\Controllers\ReportController::class, 'statsData'])->name('reports.stats');
        Route::get('/reports/download', [App\Http\Controllers\ReportController::class, 'downloadReport'])->name('reports.download');
        Route::get('/reports/export', [App\Http\Controllers\ReportController::class, 'exportCsv'])->name('reports.export');
        // Admin user management
        Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
        Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
        Route::post('/users/{user}/toggle-role', [AdminUserController::class, 'toggleRole'])->name('users.toggleRole');
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');
    });
});

// --- Rutas de Usuario (Lectura) ---
Route::middleware('auth')->group(function () {
    Route::get('/books/{book}/read', [BookController::class, 'read'])->name('books.read');
    Route::get('/books/show', [BookController::class, 'show'])->name('books.show');

    // API para guardar progreso de lectura (usado por el lector)
    Route::post('/api/history/update', [ReadingHistoryController::class, 'updateHistory'])->name('history.update');
    // Secure download (only authenticated users)
    Route::get('/books/{book}/download', [BookController::class, 'download'])->name('books.download');

    // Perfil de usuario (vista principal)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');

    // Avatar
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');

    // Actualizar perfil (PUT)
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Páginas del perfil
    Route::get('/profile/books', [ProfileController::class, 'books'])->name('profile.books');
    Route::get('/profile/history', [ProfileController::class, 'history'])->name('profile.history');

    // Guardar / quitar libro del perfil del usuario
    Route::post('/books/{book}/save', [ProfileController::class, 'saveBook'])->name('profile.books.save');
    Route::delete('/books/{book}/save', [ProfileController::class, 'removeBook'])->name('profile.books.remove');
});

Route::get('/ruta',function(){
    return view('layouts.admin2');

});