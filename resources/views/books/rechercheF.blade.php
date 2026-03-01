@extends('layouts.app')

@section('content')
    <div class="container my-4">
        <!-- Formulaire de Recherche -->
        <form method="GET" action="{{ route('books.rechercheF') }}" class="mb-4">
            <div class="input-group">
                <input type="text" name="query" class="form-control" placeholder="Recherche par titre, auteur, genre" value="{{ request('query') }}">
                <button type="submit" class="btn btn-primary">Rechercher</button>
            </div>
        </form>

        <!-- Formulaire de Filtrage -->
        <form method="GET" action="{{ route('books.rechercheF') }}" class="mb-4">
            <div class="input-group">
                <select name="filter" class="form-select">
                    <option value="">Tous les livres</option>
                    <option value="available" {{ request('filter') === 'available' ? 'selected' : '' }}>Disponibles</option>
                    <option value="borrowed" {{ request('filter') === 'borrowed' ? 'selected' : '' }}>Empruntés</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filtrer</button>
            </div>
        </form>

        <!-- Affichage des Livres -->
        <div class="row">
            @foreach($books as $book)
                <div class="col-md-4 mb-4">
                    <div class="card border-primary">
                        <div class="card-body">
                            <h5 class="card-title">{{ $book->title }}</h5>
                            <h6 class="card-subtitle mb-2 text-muted">Auteur: {{ $book->author->name }}</h6>
                            <p class="card-text">Genre: {{ $book->genre }}</p>
                            <p class="card-text">
                                Disponibilité:
                                <span class="badge bg-{{ $book->isAvailable() ? 'success' : 'danger' }}">
                                    {{ $book->isAvailable() ? 'Disponible' : 'Emprunté' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
