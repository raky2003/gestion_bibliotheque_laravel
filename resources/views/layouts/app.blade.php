<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Plateforme de gestion de bibliotheque">
    <title>Gestion Bibliotheque</title>
    <link rel="icon" href="{{ asset('img/logo/logo.png') }}">
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="{{ asset('css/library-ui.css') }}" rel="stylesheet" type="text/css">
</head>
<body class="app-shell" id="page-top">
    <div class="app-backdrop"></div>
    <div class="app-layout">
        @include('layouts.sidebar')

        <main class="app-main">
            <header class="topbar-shell">
                <div class="topbar-search">
                    <form action="{{ route('books.rechercheF') }}" method="GET" class="search-form">
                        <i class="fas fa-search"></i>
                        <input type="text" name="query" value="{{ request('query') }}" placeholder="Rechercher un livre, un auteur, un genre">
                        <button type="submit" class="btn btn-sm btn-brand">Chercher</button>
                    </form>
                </div>

                <div class="topbar-actions">
                    @php($unreadNotifications = Auth::user()->notifications()->whereNull('read_at')->count())
                    <a class="notification-pill" href="{{ Auth::user()->role === 'lecteur' ? route('notifications.show') : route('admin.notifications.send') }}">
                        <i class="fas fa-bell"></i>
                        <span>{{ $unreadNotifications }} alerte{{ $unreadNotifications > 1 ? 's' : '' }}</span>
                    </a>

                    <div class="user-chip dropdown">
                        <a class="user-chip-toggle dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-expanded="false">
                            <img class="avatar" src="{{ asset('img/boy.png') }}" alt="Avatar utilisateur">
                            <span>
                                <strong>{{ Auth::user()->name }}</strong>
                                <small>{{ ucfirst(Auth::user()->role) }}</small>
                            </span>
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow border-0">
                            <a class="dropdown-item" href="{{ route('profile.show') }}">
                                <i class="fas fa-user mr-2 text-muted"></i>Mon profil
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-danger" href="{{ route('logout') }}">
                                <i class="fas fa-sign-out-alt mr-2"></i>Deconnexion
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <section class="page-shell">
                @yield('content')
            </section>

            <footer class="app-footer">
                <span>Gestion Bibliotheque</span>
                <span>{{ now()->format('Y') }} • Espace de pilotage et de lecture</span>
            </footer>
        </main>
    </div>

    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var currentPath = window.location.pathname;
            document.querySelectorAll('[data-nav-link]').forEach(function (link) {
                var target = link.getAttribute('href');
                if (target && currentPath.indexOf(target) === 0 && target !== '/') {
                    link.classList.add('active');
                }
            });
        });
    </script>
</body>
</html>
