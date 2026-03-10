@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Recherche</span>
        <h2>Explorez le catalogue par titre, auteur ou genre.</h2>
        <p>Affinez vos resultats pour trouver rapidement un livre disponible ou deja emprunte.</p>
    </section>

    <div class="page-card fade-up" style="padding: 24px;">
        <div class="section-heading">
            <div>
                <h3>Filtres de recherche</h3>
                <p class="muted mb-0">Combinez recherche libre et filtre de disponibilite.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('books.rechercheF') }}" class="row">
            <div class="col-md-7 mb-3">
                <label for="query">Mot cle</label>
                <input id="query" type="text" name="query" class="form-control" value="{{ request('query') }}" placeholder="Titre, auteur ou genre">
            </div>
            <div class="col-md-3 mb-3">
                <label for="filter">Disponibilite</label>
                <select id="filter" name="filter" class="form-control">
                    <option value="">Tous les livres</option>
                    <option value="available" {{ request('filter') === 'available' ? 'selected' : '' }}>Disponibles</option>
                    <option value="borrowed" {{ request('filter') === 'borrowed' ? 'selected' : '' }}>Empruntes</option>
                </select>
            </div>
            <div class="col-md-2 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-brand btn-block">Filtrer</button>
            </div>
        </form>
    </div>

    <section class="section-heading">
        <div>
            <h3>Resultats</h3>
            <p class="muted mb-0">{{ $books->count() }} livre(s) trouve(s).</p>
        </div>
    </section>

    @if($books->isEmpty())
        <div class="empty-state fade-up">
            <h4>Aucun resultat.</h4>
            <p class="muted mb-0">Essayez un autre titre, auteur ou filtre.</p>
        </div>
    @else
        <div class="cards-grid">
            @foreach($books as $book)
                <article class="book-card fade-up">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge {{ $book->isAvailable() ? 'badge-success' : 'badge-danger' }}">
                            {{ $book->isAvailable() ? 'Disponible' : 'Emprunte' }}
                        </span>
                        <span class="info-chip"><i class="bi bi-bookmark-star"></i>{{ $book->genre }}</span>
                    </div>
                    <h4>{{ $book->title }}</h4>
                    <p class="muted mb-2">Auteur : {{ $book->author->name ?? 'Inconnu' }}</p>
                    <p class="mb-0">Publication : {{ $book->publication_date?->format('d/m/Y') ?? 'N/A' }}</p>
                </article>
            @endforeach
        </div>
    @endif
@endsection
