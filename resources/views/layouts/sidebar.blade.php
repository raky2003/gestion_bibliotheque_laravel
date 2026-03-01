<!-- resources/views/layouts/sidebar.blade.php -->
@php
    $role = Auth::user()->role ?? null; // Vérifie si l'utilisateur est connecté avant d'accéder à son rôle
@endphp

<ul class="navbar-nav bg-dark sidebar sidebar-light accordion" id="accordionSidebar">
    <!-- Sidebar Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center text-light" href="{{ url('/') }}">
        <div class="sidebar-brand-icon">
            <img src="{{ asset('img/logo/lecture.jpg') }}" alt="Logo" style="max-height: 40px;">
        </div>
        <div class="sidebar-brand-text mx-3">GestionBibliothèque</div>
    </a>
    <hr class="sidebar-divider my-0 bg-light">

    <!-- Sidebar Menu -->
    @if($role)
        @if($role === 'admin')
            <!-- Admin Menu -->
            <li class="nav-item mb-3 mt-4">
                <span class="text-light fw-bold ms-2">Administration</span>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-house-door"></i>
                            <span class="ms-2">Tableau de bord</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.books.index') }}">
                            <i class="bi bi-book"></i>
                            <span class="ms-2">Gestion des Livres</span>
                        </a>
                    </li>

                    <li class="nav-item mb-2">
                        <a href="{{ route('books.rechercheF') }}">Recherche de Livres</a>
                     </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('books.available') }}">
                            <i class="bi bi-book"></i>
                            <span class="ms-2">Livres Disponibles</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.authors.index') }}">
                            <i class="bi bi-person"></i>
                            <span class="ms-2">Gestion des Auteurs</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.users.index') }}">
                            <i class="bi bi-people"></i>
                            <span class="ms-2">Gestion des Utilisateurs</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('loans.user') }}">
                            <i class="fas fa-book"></i>
                            <span class="ms-2">Mes Emprunts</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.books.management') }}">
                            <i class="fas fa-book"></i>
                            <span class="ms-2">Livres Empruntés et Disponibles</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('admin.notifications.send') }}">
                            <i class="fas fa-bell"></i>
                            <span class="ms-2">Envoyer Notifications</span>
                        </a>
                    </li>



                </ul>
            </li>
        @elseif($role === 'lecteur')
            <!-- Reader Menu -->
            <li class="nav-item mb-3 mt-4">
                <span class="text-light fw-bold ms-2">Lecteur</span>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('lecteur.dashboard') }}">
                            <i class="bi bi-house-door"></i>
                            <span class="ms-2">Tableau de bord</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('books.available') }}">
                            <i class="bi bi-book"></i>
                            <span class="ms-2">Livres Disponibles</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('loans.user') }}">
                            <i class="fas fa-book"></i>
                            <span class="ms-2">Mes Emprunts</span>
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link text-dark" href="{{ route('notifications.show') }}">
                            <i class="fas fa-bell"></i>
                            <span class="ms-2">Mes Notifications</span>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
    @endif

    <!-- Optional: Add space for other functionalities -->
    <div class="version text-light mt-3" id="version-ruangadmin"></div>
</ul>
