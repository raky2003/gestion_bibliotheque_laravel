@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Ajouter un Auteur</h1>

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

    <form action="{{ route('admin.authors.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nom</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
        </div>

        <div class="mb-3">
            <label for="biography" class="form-label">Biographie</label>
            <textarea class="form-control" id="biography" name="biography">{{ old('biography') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="birth_date" class="form-label">Date de naissance</label>
            <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter l'auteur</button>
        <a href="{{ route('admin.authors.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
