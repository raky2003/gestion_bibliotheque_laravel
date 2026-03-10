@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Edition auteur</span>
        <h2>Mettez a jour la fiche de {{ $author->name }}.</h2>
        <p>Gardez les informations biographiques et editoriales coherentes dans tout le catalogue.</p>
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

        <form action="{{ route('admin.authors.update', $author->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $author->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="birth_date">Date de naissance</label>
                    <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date', $author->birth_date?->format('Y-m-d')) }}" required>
                </div>
                <div class="col-12 mb-3">
                    <label for="biography">Biographie</label>
                    <textarea class="form-control" id="biography" name="biography">{{ old('biography', $author->biography) }}</textarea>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer</button>
                <a href="{{ route('admin.authors.index') }}" class="btn btn-soft">Retour</a>
            </div>
        </form>
    </div>
@endsection
