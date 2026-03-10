@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Nouvel auteur</span>
        <h2>Ajoutez une fiche auteur complete.</h2>
        <p>Un bon referentiel auteur ameliore la recherche et la qualite generale du catalogue.</p>
    </section>

    <div class="form-shell fade-up">
        <div class="section-heading">
            <div>
                <h3>Creation d'auteur</h3>
                <p class="muted mb-0">Nom, biographie et date de naissance.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.authors.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="birth_date">Date de naissance</label>
                    <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label for="biography">Biographie</label>
                    <textarea class="form-control" id="biography" name="biography">{{ old('biography') }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Ajouter l'auteur</button>
                <a href="{{ route('admin.authors.index') }}" class="btn btn-soft">Annuler</a>
            </div>
        </form>
    </div>
@endsection
