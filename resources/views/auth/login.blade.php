<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion | Gestion Bibliotheque</title>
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
                    <img src="{{ asset('img/logo/supdeco.jpg') }}" alt="Logo">
                    <div>
                        <strong>Gestion Bibliotheque</strong>
                        <span>Espace lecteurs et administrateurs</span>
                    </div>
                </div>

                <div class="auth-copy">
                    <span class="hero-kicker">Connexion securisee</span>
                    <h1>Retrouvez vos lectures, vos emprunts et vos alertes en un seul espace.</h1>
                    <p>Un tableau de bord plus clair, une navigation plus rapide et des notifications mieux suivies.</p>
                </div>

                <div class="showcase-stats">
                    <div>
                        <strong>24/7</strong>
                        <span>Acces a votre espace</span>
                    </div>
                    <div>
                        <strong>Simple</strong>
                        <span>Connexion et suivi</span>
                    </div>
                    <div>
                        <strong>Actif</strong>
                        <span>Notifications en direct</span>
                    </div>
                </div>
            </div>

            <div class="auth-form-panel">
                <div>
                    <span class="hero-kicker text-dark" style="background: rgba(164,74,63,0.08);">Bienvenue</span>
                    <h2>Se connecter</h2>
                    <p class="muted mb-0">Entrez vos identifiants pour acceder a l'application.</p>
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

                <form method="POST" action="{{ route('login.handle') }}">
                    @csrf
                    <div class="form-group">
                        <label for="email">Adresse email</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Mot de passe</label>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Votre mot de passe" required>
                    </div>
                    <button type="submit" class="btn btn-brand btn-block">Entrer dans la plateforme</button>
                </form>

                <p class="mb-0">Pas encore de compte ? <a class="auth-link" href="{{ route('register') }}">Creer un compte</a></p>
            </div>
        </section>
    </main>
</body>
</html>
