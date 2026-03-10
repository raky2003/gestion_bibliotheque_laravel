@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Administration</span>
        <h1>Pilotez la bibliotheque avec une vue d'ensemble immediate.</h1>
        <p>Supervisez les livres, les lecteurs, les emprunts et les notifications depuis un tableau de bord unifie.</p>
    </section>

    <section class="metrics-grid">
        <article class="metric-card fade-up">
            <div class="metric-top">
                <div>
                    <div class="muted">Livres en catalogue</div>
                    <div class="metric-value">{{ $totalBooks }}</div>
                </div>
                <span class="metric-icon"><i class="bi bi-book-half"></i></span>
            </div>
            <a href="{{ route('admin.books.index') }}" class="btn btn-outline-brand btn-sm">Gerer les livres</a>
        </article>

        <article class="metric-card fade-up">
            <div class="metric-top">
                <div>
                    <div class="muted">Utilisateurs</div>
                    <div class="metric-value">{{ $totalUsers }}</div>
                </div>
                <span class="metric-icon"><i class="bi bi-people-fill"></i></span>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-brand btn-sm">Gerer les utilisateurs</a>
        </article>

        <article class="metric-card fade-up">
            <div class="metric-top">
                <div>
                    <div class="muted">Emprunts actifs</div>
                    <div class="metric-value">{{ $activeLoans }}</div>
                </div>
                <span class="metric-icon"><i class="bi bi-arrow-repeat"></i></span>
            </div>
            <a href="{{ route('admin.books.management') }}" class="btn btn-outline-brand btn-sm">Voir le suivi</a>
        </article>
    </section>

    <section class="actions-grid">
        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Notifications</h3>
                    <p class="muted mb-0">Envoyez des rappels ciblant les emprunts proches de l'echeance.</p>
                </div>
                <span class="action-icon"><i class="bi bi-bell-fill"></i></span>
            </div>
            <a href="{{ route('admin.notifications.send') }}" class="btn btn-brand">Envoyer des notifications</a>
        </article>

        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Auteurs</h3>
                    <p class="muted mb-0">Maintenez un referentiel propre pour faciliter la recherche et le classement.</p>
                </div>
                <span class="action-icon"><i class="bi bi-pen"></i></span>
            </div>
            <a href="{{ route('admin.authors.index') }}" class="btn btn-outline-brand">Gerer les auteurs</a>
        </article>

        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Catalogue vivant</h3>
                    <p class="muted mb-0">Controlez les disponibilites et les retours de livres en un coup d'oeil.</p>
                </div>
                <span class="action-icon"><i class="bi bi-stack"></i></span>
            </div>
            <a href="{{ route('admin.books.management') }}" class="btn btn-soft">Ouvrir le suivi</a>
        </article>
    </section>
@endsection
