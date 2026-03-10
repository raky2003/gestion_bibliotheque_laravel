<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('author')->get();
        $authors = Author::all();

        return view('admin.books.index', compact('books', 'authors'));
    }

    public function create()
    {
        $authors = Author::all();

        return view('admin.books.create', compact('authors'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'genre' => 'required|string|max:255',
            'publication_date' => 'required|date',
            'available' => 'required|boolean',
        ]);

        Book::create($validatedData);

        return redirect()->route('admin.books.index')->with('success', 'Livre ajoute avec succes.');
    }

    public function availableBooks()
    {
        $availableBooks = Book::with('author')
            ->where('available', true)
            ->latest()
            ->get();

        return view('books.available', compact('availableBooks'));
    }

    public function update(Request $request, Book $book)
    {
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id',
            'genre' => 'required|string|max:255',
            'publication_date' => 'required|date',
        ]);

        $book->title = $validatedData['title'];
        $book->author_id = $validatedData['author_id'];
        $book->genre = $validatedData['genre'];
        $book->publication_date = $validatedData['publication_date'];
        $book->available = $request->has('available');
        $book->save();

        return redirect()->route('admin.books.index')->with('success', 'Livre mis a jour avec succes.');
    }

    public function edit(Book $book)
    {
        $authors = Author::all();

        return view('admin.books.edit', compact('book', 'authors'));
    }

    public function destroy(Book $book)
    {
        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Livre supprime avec succes.');
    }

    public function management()
    {
        $borrowedBooks = Book::with(['author', 'loans'])
            ->whereHas('loans', function ($query) {
                $query->whereNull('return_date');
            })
            ->paginate(10);

        $availableBooks = Book::with('author')
            ->whereDoesntHave('loans', function ($query) {
                $query->whereNull('return_date');
            })
            ->paginate(10);

        return view('admin.books.books_management', compact('borrowedBooks', 'availableBooks'));
    }

    public function rechercheF(Request $request)
    {
        $query = $request->input('query');
        $filter = $request->input('filter');

        $books = Book::with('author');

        if ($query) {
            $books->where(function ($builder) use ($query) {
                $builder->where('title', 'like', '%' . $query . '%')
                    ->orWhereHas('author', function ($authorQuery) use ($query) {
                        $authorQuery->where('name', 'like', '%' . $query . '%');
                    })
                    ->orWhere('genre', 'like', '%' . $query . '%');
            });
        }

        if ($filter === 'available') {
            $books->where('available', true);
        } elseif ($filter === 'borrowed') {
            $books->where('available', false);
        }

        $books = $books->latest()->get();

        return view('books.rechercheF', compact('books'));
    }
}
