@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Auteurs</span>
        <h2>Construisez un referentiel auteur plus propre.</h2>
        <p>Centralisez les biographies, dates de naissance et modifications depuis une interface unifiee.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Liste des auteurs</h3>
            <p class="muted mb-0">{{ $authors->count() }} auteur(s) enregistres.</p>
        </div>
        <a href="{{ route('admin.authors.create') }}" class="btn btn-brand">Ajouter un auteur</a>
    </section>

    <div class="table-shell fade-up">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Biographie</th>
                    <th>Date de naissance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($authors as $author)
                    <tr>
                        <td><strong>{{ $author->name }}</strong></td>
                        <td>{{ \Illuminate\Support\Str::limit($author->biography, 90) ?: 'Non renseignee' }}</td>
                        <td>{{ $author->birth_date?->format('d/m/Y') ?? 'N/A' }}</td>
                        <td class="d-flex flex-wrap" style="gap: 8px;">
                            <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-outline-brand btn-sm">Modifier</a>
                            <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" onsubmit="return confirm('Supprimer cet auteur ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Aucun auteur trouve.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
