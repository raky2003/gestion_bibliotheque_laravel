@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Suivi des emprunts</span>
        <h2>Gardez la maitrise de vos retours.</h2>
        <p>Visualisez vos livres en cours, leurs dates d'emprunt et retournez-les en un clic.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Mes emprunts actifs</h3>
            <p class="muted mb-0">{{ $userLoans->count() }} emprunt(s) actuellement en cours.</p>
        </div>
        <a href="{{ route('books.available') }}" class="info-chip"><i class="bi bi-book"></i>Voir les livres disponibles</a>
    </section>

    @if ($userLoans->isEmpty())
        <div class="empty-state fade-up">
            <h4>Vous n'avez aucun emprunt actif.</h4>
            <p class="muted mb-0">Parcourez les livres disponibles pour commencer une nouvelle lecture.</p>
        </div>
    @else
        <div class="table-shell fade-up">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Date d'emprunt</th>
                        <th>Echeance theorique</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($userLoans as $loan)
                        <tr>
                            <td>
                                <strong>{{ $loan->book->title ?? 'Livre indisponible' }}</strong>
                            </td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>{{ $loan->loan_date->copy()->addDays(14)->format('d/m/Y') }}</td>
                            <td>
                                <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-brand btn-sm">Retourner</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
