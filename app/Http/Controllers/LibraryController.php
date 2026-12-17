<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function books(): View
    {
        $books = Book::query()->with('category')->orderBy('title')->get();

        return view('library.books', ['heading' => 'Books', 'books' => $books]);
    }

    public function categories(): View
    {
        $categories = Category::query()->withCount('books')->orderBy('name')->get();

        return view('library.categories', ['categories' => $categories]);
    }

    public function borrowed(): View
    {
        $books = Book::query()
            ->with('category')
            ->where('is_borrowed', true)
            ->orderBy('title')
            ->get();

        return view('library.books', ['heading' => 'Borrowed Books', 'books' => $books]);
    }
}
