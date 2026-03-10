@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Mon profil</span>
        <h2>Gardez vos informations personnelles a jour.</h2>
        <p>Modifiez votre nom, votre email et votre mot de passe depuis un espace simple et securise.</p>
    </section>

    @if(session('success'))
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

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="name">Nom</label>
                    <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="email">Adresse e-mail</label>
                    <input type="email" name="email" id="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="current_password">Mot de passe actuel</label>
                    <input type="password" name="current_password" id="current_password" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password">Nouveau mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control">
                </div>
                <div class="col-md-4 mb-3">
                    <label for="password_confirmation">Confirmation</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Mettre a jour le profil</button>
                <a href="{{ url('/') }}" class="btn btn-soft">Retour a l'accueil</a>
            </div>
        </form>
    </div>
@endsection
