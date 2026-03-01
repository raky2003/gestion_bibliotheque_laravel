<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;

class BookController extends Controller
{


    public function index()
    {
        // Récupère tous les livres
        $books = Book::all();

        // Récupère tous les auteurs pour le formulaire de création
        $authors = Author::all();

        // Passe les livres et les auteurs à la vue
        return view('admin.books.index', compact('books', 'authors'));
    }

    public function create()
    {
        $authors = Author::all(); // Récupère tous les auteurs
        return view('admin.books.create', compact('authors'));
    }




    public function store(Request $request)
{
    // Valider les données du formulaire
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
        'genre' => 'required|string|max:255',
        'publication_date' => 'required|date',
        'available' => 'required|boolean',
    ]);

    // Créer le livre
    $book = new Book($validatedData);
    $book->save();

    return redirect()->route('admin.books.index')->with('success', 'Livre ajouté avec succès.');
}



public function availableBooks()
    {
        // Récupère uniquement les livres disponibles
        $availableBooks = Book::where('available', true)->get();

        // Passe les livres disponibles à la vue
        return view('books.available', compact('availableBooks'));
    }





// public function update(Request $request, Book $book)
// {
//     $request->validate([
//         'title' => 'required|string|max:255',
//         'author_id' => 'required|exists:authors,id',
//         'genre' => 'required|string|max:255',
//         'publication_date' => 'required|date',
//         'available' => 'nullable|boolean',
//     ]);

//     $book->update($request->all());

//     return redirect()->route('admin.books.index')->with('success', 'Livre mis à jour avec succès !');
// }

public function update(Request $request, Book $book)
{
    $validatedData = $request->validate([
        'title' => 'required|string|max:255',
        'author_id' => 'required|exists:authors,id',
        'genre' => 'required|string|max:255',
        'publication_date' => 'required|date',
    ]);

    // Mettre à jour explicitement les champs un par un
    $book->title = $validatedData['title'];
    $book->author_id = $validatedData['author_id'];
    $book->genre = $validatedData['genre'];
    $book->publication_date = $validatedData['publication_date'];

    // Ici on force la valeur de 'available' à être booléenne
    $book->available = $request->has('available') ? true : false;

    // Sauvegarder les modifications
    $book->save();

    return redirect()->route('admin.books.index')->with('success', 'Livre mis à jour avec succès !');
}


    public function edit(Book $book)
    {
        $authors = Author::all();
        return view('admin.books.edit', compact('book', 'authors'));
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('admin.books.index')->with('success', 'Livre supprimé avec succès !');
    }

// fonction pour afficher la liste des livres emprenter et disponible
public function management()
{
    // Récupérer les livres empruntés avec pagination
    $borrowedBooks = Book::whereHas('loans', function($query) {
        $query->whereNull('return_date');
    })->paginate(10);

    // Récupérer les livres disponibles avec pagination
    $availableBooks = Book::whereDoesntHave('loans', function($query) {
        $query->whereNull('return_date');
    })->paginate(10); // Changez le nombre ici selon vos besoins

    return view('admin.books.books_management', compact('borrowedBooks', 'availableBooks'));
}




//Méthode pour rechercher et filtrer les livres
    public function rechercheF(Request $request)
    {
        $query = $request->input('query');
        $filter = $request->input('filter');

        $books = Book::query();

        // Recherche par titre, auteur, et genre
        if ($query) {
            $books->where('title', 'like', '%' . $query . '%')
                ->orWhereHas('author', function ($q) use ($query) {
                    $q->where('name', 'like', '%' . $query . '%');
                })
                ->orWhere('genre', 'like', '%' . $query . '%');
        }

        // Filtrage par disponibilité
        if ($filter === 'available') {
            $books->whereDoesntHave('loans', function ($q) {
                $q->whereNull('return_date');
            });
        } elseif ($filter === 'borrowed') {
            $books->whereHas('loans', function ($q) {
                $q->whereNull('return_date');
            });
        }

        $books = $books->get();

        return view('books.rechercheF', compact('books'));
    }
}
