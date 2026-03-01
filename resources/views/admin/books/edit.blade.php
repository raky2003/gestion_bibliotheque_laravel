@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Modifier le Livre</h1>

    <!-- Message d'erreur de validation -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Message de succès -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $book->title) }}" required>
        </div>

        <div class="mb-3">
            <label for="author_id" class="form-label">Auteur</label>
            <select id="author_id" name="author_id" class="form-select" required>
                <option value="" disabled>Choisir un auteur</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}" {{ $author->id == old('author_id', $book->author_id) ? 'selected' : '' }}>
                        {{ $author->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control" id="genre" name="genre" value="{{ old('genre', $book->genre) }}" required>
        </div>

        <div class="mb-3">
            <label for="publication_date" class="form-label">Date de publication</label>
            <input type="date" class="form-control" id="publication_date" name="publication_date" value="{{ old('publication_date', $book->publication_date->format('Y-m-d')) }}" required>
        </div>

        <div class="mb-3">
            <label for="available" class="form-check-label">Disponible</label>
            <input type="checkbox" class="form-check-input" id="available" name="available" {{ old('available', $book->available) ? 'checked' : '' }}>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
        <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
