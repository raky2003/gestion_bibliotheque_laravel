<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil | Gestion Bibliotheque</title>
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
                        <strong>Gestion Bibliotheque</strong>
                        <span>Plateforme lecteurs et administration</span>
                    </div>
                </div>

                <div class="auth-copy">
                    <span class="hero-kicker">Bienvenue</span>
                    <h1>Emprunter, suivre, gerer.</h1>
                    <p>Une plateforme simple pour les lecteurs et un back-office clair pour les administrateurs.</p>
                </div>

                <div class="showcase-stats">
                    <div>
                        <strong>Lecteur</strong>
                        <span>Consultez et empruntez</span>
                    </div>
                    <div>
                        <strong>Admin</strong>
                        <span>Pilotez le catalogue</span>
                    </div>
                    <div>
                        <strong>Alertes</strong>
                        <span>Suivi des retours</span>
                    </div>
                </div>
            </div>

            <div class="auth-form-panel">
                <div>
                    <span class="hero-kicker text-dark" style="background: rgba(31,111,120,0.08);">Espace public</span>
                    <h2>Choisissez votre action</h2>
                    <p class="muted mb-0">
                        @auth
                            Vous etes connecte. Vous pouvez aller dans votre espace ou vous deconnecter.
                        @else
                            Connectez-vous si vous avez deja un compte, ou inscrivez-vous comme lecteur.
                        @endauth
                    </p>
                </div>

                @auth
                    <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('lecteur.dashboard') }}" class="btn btn-brand btn-block">
                        Acceder a mon espace
                    </a>
                    <a href="{{ route('logout') }}" class="btn btn-soft btn-block">Se deconnecter</a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-brand btn-block">Se connecter</a>
                    <a href="{{ route('register') }}" class="btn btn-soft btn-block">S'inscrire comme lecteur</a>
                @endauth

                <div class="empty-state" style="padding: 20px;">
                    <h4 class="mb-2">Bienvenue dans la plateforme</h4>
                    <p class="muted mb-0">Connectez-vous pour acceder a votre espace personnel ou creez un compte lecteur en quelques instants.</p>
                </div>
            </div>
        </section>
    </main>
</body>
</html>
