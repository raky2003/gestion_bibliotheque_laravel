@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Edition livre</span>
        <h2>Mettre a jour la fiche de {{ $book->title }}.</h2>
        <p>Ajustez les metadonnees du livre et son statut de disponibilite dans le catalogue.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <div class="form-shell fade-up">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title">Titre</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="author_id">Auteur</label>
                    <select id="author_id" name="author_id" class="form-select" required>
                        <option value="" disabled>Choisir un auteur</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ $author->id == old('author_id', $book->author_id) ? 'selected' : '' }}>
                                {{ $author->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="genre">Genre</label>
                    <input type="text" class="form-control" id="genre" name="genre" value="{{ old('genre', $book->genre) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="publication_date">Date de publication</label>
                    <input type="date" class="form-control" id="publication_date" name="publication_date" value="{{ old('publication_date', $book->publication_date?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-12 mb-3">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="available" name="available" {{ old('available', $book->available) ? 'checked' : '' }}>
                        <label for="available" class="form-check-label">Livre disponible</label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer</button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-soft">Retour</a>
            </div>
        </form>
    </div>
@endsection
