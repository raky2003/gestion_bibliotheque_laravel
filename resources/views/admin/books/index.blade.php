@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Catalogue admin</span>
        <h2>Pilotez les livres du catalogue avec plus de lisibilite.</h2>
        <p>Consultez les disponibilites, mettez a jour les fiches et supprimez les entrees obsoletes.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Liste des livres</h3>
            <p class="muted mb-0">{{ $books->count() }} livre(s) dans le catalogue.</p>
        </div>
        <a href="{{ route('admin.books.create') }}" class="btn btn-brand">Ajouter un livre</a>
    </section>

    <div class="table-shell fade-up">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Auteur</th>
                    <th>Genre</th>
                    <th>Publication</th>
                    <th>Disponibilite</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    <tr>
                        <td><strong>{{ $book->title }}</strong></td>
                        <td>{{ $book->author->name ?? 'Inconnu' }}</td>
                        <td>{{ $book->genre }}</td>
                        <td>{{ $book->publication_date?->format('d/m/Y') ?? 'N/A' }}</td>
                        <td>
                            <span class="badge {{ $book->available ? 'badge-success' : 'badge-secondary' }}">
                                {{ $book->available ? 'Disponible' : 'Indisponible' }}
                            </span>
                        </td>
                        <td class="d-flex flex-wrap" style="gap: 8px;">
                            <a href="{{ route('admin.books.edit', $book->id) }}" class="btn btn-outline-brand btn-sm">Modifier</a>
                            <form action="{{ route('admin.books.destroy', $book->id) }}" method="POST" onsubmit="return confirm('Supprimer ce livre ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center muted">Aucun livre trouve.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
