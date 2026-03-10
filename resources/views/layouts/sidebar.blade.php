@php
    $role = Auth::user()->role ?? null;
@endphp

<aside class="sidebar-shell">
    <a class="brand-block" href="{{ url('/') }}">
        <img src="{{ asset('img/logo/lecture.jpg') }}" alt="Logo bibliotheque">
        <div>
            <strong>Bibliotheque</strong>
            <span>Gestion moderne des lectures</span>
        </div>
    </a>

    @if ($role === 'admin')
        <div class="sidebar-section">
            <span class="sidebar-label">Administration</span>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-grid-1x2-fill"></i><span>Tableau de bord</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.books.index') }}">
                <i class="bi bi-journal-richtext"></i><span>Livres</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.authors.index') }}">
                <i class="bi bi-pen"></i><span>Auteurs</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.users.index') }}">
                <i class="bi bi-people-fill"></i><span>Utilisateurs</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.loans.index') }}">
                <i class="bi bi-journal-text"></i><span>Emprunts</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.books.management') }}">
                <i class="bi bi-stack"></i><span>Stock et emprunts</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('admin.notifications.send') }}">
                <i class="bi bi-bell-fill"></i><span>Notifications</span>
            </a>
        </div>

        <div class="sidebar-section">
            <span class="sidebar-label">Consultation</span>
            <a data-nav-link class="sidebar-link" href="{{ route('books.rechercheF') }}">
                <i class="bi bi-search"></i><span>Recherche</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('books.available') }}">
                <i class="bi bi-book-half"></i><span>Livres disponibles</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('loans.user') }}">
                <i class="bi bi-arrow-repeat"></i><span>Mes emprunts</span>
            </a>
        </div>
    @elseif ($role === 'lecteur')
        <div class="sidebar-section">
            <span class="sidebar-label">Lecteur</span>
            <a data-nav-link class="sidebar-link" href="{{ route('lecteur.dashboard') }}">
                <i class="bi bi-house-door-fill"></i><span>Accueil</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('books.available') }}">
                <i class="bi bi-book-fill"></i><span>Livres disponibles</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('books.rechercheF') }}">
                <i class="bi bi-search"></i><span>Recherche</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('loans.user') }}">
                <i class="bi bi-journal-check"></i><span>Mes emprunts</span>
            </a>
            <a data-nav-link class="sidebar-link" href="{{ route('notifications.show') }}">
                <i class="bi bi-bell"></i><span>Mes notifications</span>
            </a>
        </div>
    @endif

    <div class="sidebar-footer">
        <div class="status-dot"></div>
        <span>Session active</span>
    </div>
    <a class="sidebar-link" href="{{ route('logout') }}">
        <i class="bi bi-box-arrow-right"></i><span>Deconnexion</span>
    </a>
</aside>
