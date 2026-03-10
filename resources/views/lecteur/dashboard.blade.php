@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Espace lecteur</span>
        <h2>Votre bibliotheque personnelle, plus claire et plus rapide.</h2>
        <p>Consultez les livres disponibles, suivez vos emprunts en cours et ne manquez plus aucune notification importante.</p>
    </section>

    <section class="actions-grid">
        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Explorer les livres</h3>
                    <p class="muted mb-0">Parcourez le catalogue et trouvez rapidement votre prochaine lecture.</p>
                </div>
                <span class="action-icon"><i class="bi bi-book"></i></span>
            </div>
            <a href="{{ route('books.available') }}" class="btn btn-brand">Voir les livres disponibles</a>
        </article>

        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Mes emprunts</h3>
                    <p class="muted mb-0">Retrouvez les titres actuellement empruntes et leurs dates de retour.</p>
                </div>
                <span class="action-icon"><i class="bi bi-journal-check"></i></span>
            </div>
            <a href="{{ route('loans.user') }}" class="btn btn-outline-brand">Voir mes emprunts</a>
        </article>

        <article class="action-card fade-up">
            <div class="action-top">
                <div>
                    <h3>Notifications</h3>
                    <p class="muted mb-0">Consultez vos rappels de retour et les messages recents.</p>
                </div>
                <span class="action-icon"><i class="bi bi-bell"></i></span>
            </div>
            <a href="{{ route('notifications.show') }}" class="btn btn-soft">Ouvrir mes notifications</a>
        </article>
    </section>
@endsection
