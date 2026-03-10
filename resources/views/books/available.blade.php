@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Catalogue disponible</span>
        <h2>Choisissez votre prochaine lecture.</h2>
        <p>Consultez les ouvrages actuellement disponibles, leur auteur et leur date de publication.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger fade-up">{{ session('error') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Livres disponibles</h3>
            <p class="muted mb-0">{{ $availableBooks->count() }} livre(s) pret(s) a etre emprunte(s).</p>
        </div>
        <a href="{{ route('books.rechercheF') }}" class="info-chip"><i class="bi bi-search"></i>Recherche avancee</a>
    </section>

    @if ($availableBooks->isEmpty())
        <div class="empty-state fade-up">
            <h4>Aucun livre disponible pour le moment.</h4>
            <p class="muted mb-0">Revenez un peu plus tard ou contactez un administrateur.</p>
        </div>
    @else
        <section class="cards-grid">
            @foreach ($availableBooks as $book)
                <article class="book-card fade-up">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <span class="badge badge-success">Disponible</span>
                        <span class="info-chip"><i class="bi bi-calendar3"></i>{{ $book->publication_date?->format('d/m/Y') ?? 'N/A' }}</span>
                    </div>
                    <h4>{{ $book->title }}</h4>
                    <p class="muted mb-2">Auteur : {{ $book->author->name ?? 'Inconnu' }}</p>
                    <p class="mb-4">Genre : <strong>{{ $book->genre }}</strong></p>

                    <form action="{{ route('books.borrow', $book->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-brand btn-block">Emprunter ce livre</button>
                    </form>
                </article>
            @endforeach
        </section>
    @endif
@endsection
