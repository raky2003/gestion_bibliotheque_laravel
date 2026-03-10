@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Nouveau compte</span>
        <h2>Ajouter un utilisateur a la plateforme.</h2>
        <p>Creer un acces lecteur ou administrateur depuis un formulaire plus propre et plus lisible.</p>
    </section>

    <div class="form-shell fade-up">
        <div class="section-heading">
            <div>
                <h3>Informations utilisateur</h3>
                <p class="muted mb-0">Renseignez les champs obligatoires avant creation.</p>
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

        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password">Mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation">Confirmation</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="lecteur" {{ old('role') == 'lecteur' ? 'selected' : '' }}>Lecteur</option>
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-soft">Annuler</a>
            </div>
        </form>
    </div>
@endsection
