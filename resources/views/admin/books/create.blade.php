@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Nouveau livre</span>
        <h2>Ajoutez une nouvelle entree au catalogue.</h2>
        <p>Renseignez le titre, l'auteur, le genre et l'etat de disponibilite du livre.</p>
    </section>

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

        <form action="{{ route('admin.books.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="title">Titre</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="author_id">Auteur</label>
                    <select id="author_id" name="author_id" class="form-select" required>
                        <option value="" disabled selected>Choisir un auteur</option>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ old('author_id') == $author->id ? 'selected' : '' }}>{{ $author->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="genre">Genre</label>
                    <input type="text" class="form-control" id="genre" name="genre" value="{{ old('genre') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="publication_date">Date de publication</label>
                    <input type="date" class="form-control" id="publication_date" name="publication_date" value="{{ old('publication_date') }}" required>
                </div>
                <div class="col-12 mb-3">
                    <input type="hidden" name="available" value="0">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="available" name="available" value="1" {{ old('available') ? 'checked' : '' }}>
                        <label for="available" class="form-check-label">Livre disponible des maintenant</label>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer</button>
                <a href="{{ route('admin.books.index') }}" class="btn btn-soft">Annuler</a>
            </div>
        </form>
    </div>
@endsection
