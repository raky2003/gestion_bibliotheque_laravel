<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    // Affiche la liste des auteurs
    public function index()
    {
        $authors = Author::all();
        return view('admin.authors.index', compact('authors'));
    }

    // Affiche le formulaire de création d'un auteur
    public function create()
    {
        return view('admin.authors.create');
    }

    // Stocke un nouvel auteur
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'biography' => 'nullable|string',
            'birth_date' => 'required|date',
        ]);

        Author::create($request->all());

        return redirect()->route('admin.authors.index')->with('success', 'Auteur ajouté avec succès!');
    }

    // Affiche le formulaire d'édition d'un auteur
    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }

    // Met à jour les détails d'un auteur
    public function update(Request $request, Author $author)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'biography' => 'nullable|string',
            'birth_date' => 'required|date',
        ]);

        $author->update($request->all());

        return redirect()->route('admin.authors.index')->with('success', 'Auteur mis à jour avec succès!');
    }

    // Supprime un auteur
    public function destroy(Author $author)
    {
        $author->delete();
        return redirect()->route('admin.authors.index')->with('success', 'Auteur supprimé avec succès!');
    }
}
