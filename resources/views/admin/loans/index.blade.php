@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Emprunts</span>
        <h2>Suivez tous les emprunts et enregistrez les retours.</h2>
        <p>Cette vue centralise l'historique des prets, les livres encore sortis et les retours admin manuels.</p>
    </section>

    @if(session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger fade-up">{{ session('error') }}</div>
    @endif

    <div class="form-shell fade-up">
        <div class="section-heading">
            <div>
                <h3>Creer un emprunt</h3>
                <p class="muted mb-0">Selectionnez un lecteur et un livre encore disponible.</p>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.loans.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="user_id">Lecteur</label>
                    <select id="user_id" name="user_id" class="form-select" required>
                        <option value="" disabled selected>Choisir un lecteur</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                {{ $user->name }} - {{ $user->email }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label for="book_id">Livre disponible</label>
                    <select id="book_id" name="book_id" class="form-select" required>
                        <option value="" disabled selected>Choisir un livre</option>
                        @foreach ($availableBooks as $book)
                            <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }}{{ $book->author ? ' - ' . $book->author->name : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-brand">Enregistrer l'emprunt</button>
            </div>
        </form>
    </div>

    <section class="section-heading">
        <div>
            <h3>Liste des emprunts</h3>
            <p class="muted mb-0">{{ $loans->count() }} emprunt(s) affiche(s).</p>
        </div>
    </section>

    <div class="table-shell fade-up">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Livre</th>
                    <th>Date d'emprunt</th>
                    <th>Date de retour</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($loans as $loan)
                    <tr>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->user->name ?? 'Utilisateur supprime' }}</td>
                        <td>{{ $loan->book->title ?? 'Livre supprime' }}</td>
                        <td>{{ $loan->loan_date?->format('d/m/Y') ?? 'N/A' }}</td>
                        <td>
                            @if($loan->return_date)
                                {{ $loan->return_date->format('d/m/Y') }}
                            @else
                                <span class="badge badge-warning">Non retourne</span>
                            @endif
                        </td>
                        <td>
                            @if(!$loan->return_date)
                                <form action="{{ route('admin.loans.update', $loan) }}" method="POST" class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                                    @csrf
                                    @method('PUT')
                                    <input type="date" name="return_date" class="form-control" style="max-width: 180px;" value="{{ now()->format('Y-m-d') }}" required>
                                    <button type="submit" class="btn btn-outline-brand btn-sm">Enregistrer le retour</button>
                                </form>
                            @else
                                <span class="muted">Cloture</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center muted">Aucun emprunt trouve.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
