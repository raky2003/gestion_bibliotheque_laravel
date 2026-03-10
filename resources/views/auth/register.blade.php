<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription | Gestion Bibliotheque</title>
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/library-ui.css') }}" rel="stylesheet">
</head>
<body class="auth-shell">
    <div class="auth-backdrop"></div>
    <main class="auth-layout">
        <section class="auth-card fade-up">
            <div class="auth-showcase">
                <div class="auth-brand">
                    <img src="{{ asset('img/logo/lecture.jpg') }}" alt="Logo">
                    <div>
                        <strong>Bibliotheque vivante</strong>
                        <span>Inscription lecteur</span>
                    </div>
                </div>

                <div class="auth-copy">
                    <span class="hero-kicker">Nouvel espace</span>
                    <h1>Creez votre compte et commencez a suivre vos lectures des aujourd'hui.</h1>
                    <p>Inscription rapide, emprunts simplifies et notifications automatiques sur vos retours de livres.</p>
                </div>

                <div class="showcase-stats">
                    <div>
                        <strong>Rapide</strong>
                        <span>Inscription en quelques secondes</span>
                    </div>
                    <div>
                        <strong>Pratique</strong>
                        <span>Suivi de vos livres</span>
                    </div>
                    <div>
                        <strong>Clair</strong>
                        <span>Interface modernisee</span>
                    </div>
                </div>
            </div>

            <div class="auth-form-panel">
                <div>
                    <span class="hero-kicker text-dark" style="background: rgba(31,111,120,0.08);">Inscription</span>
                    <h2>Creer un compte</h2>
                    <p class="muted mb-0">Completez le formulaire pour acceder a votre espace lecteur.</p>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger mb-0">
                        <ul class="mb-0 pl-3">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.handle') }}">
                    @csrf
                    <div class="form-group">
                        <label for="name">Nom complet</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" placeholder="Votre nom" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Au moins 8 caracteres" required>
                    </div>
                    <div class="form-group">
                        <label for="password_confirmation">Confirmation</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" placeholder="Confirmez votre mot de passe" required>
                    </div>
                    <button type="submit" class="btn btn-brand btn-block">Creer mon compte</button>
                </form>

                <p class="mb-0">Deja inscrit ? <a class="auth-link" href="{{ route('login') }}">Se connecter</a></p>
            </div>
        </section>
    </main>
</body>
</html>
