@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un Nouveau Livre</h1>

    <!-- Message d'erreur de validation -->
    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Veuillez corriger les erreurs suivantes :</strong>
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form action="{{ route('admin.books.store') }}" method="POST">
        @csrf
        <!-- Champs du formulaire -->
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
        </div>
        <div class="mb-3">
            <label for="author_id" class="form-label">Auteur</label>
            <select id="author_id" name="author_id" class="form-select" required>
                <option value="" disabled selected>Choisir un auteur</option>
                @foreach ($authors as $author)
                    <option value="{{ $author->id }}">{{ $author->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label for="genre" class="form-label">Genre</label>
            <input type="text" class="form-control" id="genre" name="genre" value="{{ old('genre') }}" required>
        </div>
        <div class="mb-3">
            <label for="publication_date" class="form-label">Date de publication</label>
            <input type="date" class="form-control" id="publication_date" name="publication_date" value="{{ old('publication_date') }}" required>
        </div>

        <!-- Champ caché pour envoyer "false" si la case n'est pas cochée -->
        <input type="hidden" name="available" value="0">
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="available" name="available" value="1" {{ old('available') ? 'checked' : '' }}>
            <label for="available" class="form-check-label">Disponible</label>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
