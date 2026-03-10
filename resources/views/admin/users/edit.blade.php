@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Edition utilisateur</span>
        <h2>Mettre a jour le profil et les droits d'acces.</h2>
        <p>Modifiez les informations essentielles sans perturber les autres comptes de la plateforme.</p>
    </section>

    <div class="form-shell fade-up">
        <div class="section-heading">
            <div>
                <h3>{{ $user->name }}</h3>
                <p class="muted mb-0">Mettez a jour les informations puis enregistrez.</p>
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

        <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Nom</label>
                    <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email">Email</label>
                    <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password">Nouveau mot de passe</label>
                    <input type="password" class="form-control" id="password" name="password" placeholder="Laisser vide pour conserver l'ancien">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="password_confirmation">Confirmation</label>
                    <input type="password" class="form-control" id="password_confirmation" name="password_confirmation">
                </div>
                <div class="col-md-6 mb-3">
                    <label for="role">Role</label>
                    <select id="role" name="role" class="form-select" required>
                        <option value="lecteur" {{ old('role', $user->role) == 'lecteur' ? 'selected' : '' }}>Lecteur</option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-soft">Retour</a>
            </div>
        </form>
    </div>
@endsection
