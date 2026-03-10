@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Stock et circulation</span>
        <h2>Suivez les livres empruntes et les livres disponibles.</h2>
        <p>Une vue double pour surveiller les retours, les disponibilites et l'etat global du catalogue.</p>
    </section>

    <section class="section-heading">
        <div>
            <h3>Livres empruntes</h3>
            <p class="muted mb-0">{{ $borrowedBooks->total() }} livre(s) actuellement en circulation.</p>
        </div>
    </section>

    @if ($borrowedBooks->isEmpty())
        <div class="empty-state fade-up">
            <h4>Aucun livre emprunte actuellement.</h4>
            <p class="muted mb-0">Tous les ouvrages sont disponibles pour le moment.</p>
        </div>
    @else
        <div class="table-shell fade-up">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Auteur</th>
                        <th>Date d'emprunt</th>
                        <th>Retour enregistre</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($borrowedBooks as $book)
                        @foreach ($book->loans->whereNull('return_date') as $loan)
                            <tr>
                                <td><strong>{{ $book->title }}</strong></td>
                                <td>{{ $book->author->name ?? 'Inconnu' }}</td>
                                <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                <td>Non retourne</td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $borrowedBooks->links() }}</div>
        </div>
    @endif

    <section class="section-heading mt-4">
        <div>
            <h3>Livres disponibles</h3>
            <p class="muted mb-0">{{ $availableBooks->total() }} livre(s) disponibles en rayon.</p>
        </div>
    </section>

    @if ($availableBooks->isEmpty())
        <div class="empty-state fade-up">
            <h4>Aucun livre disponible actuellement.</h4>
            <p class="muted mb-0">Le stock devrait se mettre a jour au retour des emprunts.</p>
        </div>
    @else
        <div class="table-shell fade-up">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Auteur</th>
                        <th>Genre</th>
                        <th>Publication</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($availableBooks as $book)
                        <tr>
                            <td><strong>{{ $book->title }}</strong></td>
                            <td>{{ $book->author->name ?? 'Inconnu' }}</td>
                            <td>{{ $book->genre }}</td>
                            <td>{{ $book->publication_date?->format('d/m/Y') ?? 'N/A' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">{{ $availableBooks->links() }}</div>
        </div>
    @endif
@endsection
