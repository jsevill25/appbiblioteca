<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $top_read = Book::orderByDesc('times_read')->limit(6)->get();
        $top_searched = Book::orderByDesc('times_searched')->limit(6)->get();
        $new_books = Book::orderByDesc('created_at')->limit(8)->get();

        return view('home', compact('top_read', 'top_searched', 'new_books'));
    }
}
