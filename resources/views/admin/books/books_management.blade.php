@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4" style="color: rgba(91, 91, 207, 0.212)">Gestion des Livres</h1>

    <!-- Section des livres empruntés -->
    <h2>Livres Empruntés</h2>
    @if ($borrowedBooks->isEmpty())
        <p>Aucun livre emprunté actuellement.</p>
    @else
        <table class="table table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Titre du Livre</th>
                    <th>Auteur</th>
                    <th>Date d'Emprunt</th>
                    <th>Date de Retour</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($borrowedBooks as $book)
                    @foreach ($book->loans as $loan)
                        @if (!$loan->return_date)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author->name }}</td>
                                <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                                <td>{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : 'Non retourné' }}</td>
                            </tr>
                        @endif
                    @endforeach
                @endforeach
            </tbody>
        </table>
        <!-- Pagination links -->
        {{ $borrowedBooks->links() }}
    @endif

    <!-- Section des livres disponibles -->
    <h2>Livres Disponibles</h2>
    @if ($availableBooks->isEmpty())
        <p>Aucun livre disponible actuellement.</p>
    @else
        <table class="table table-hover">
            <thead class="thead-dark">
                <tr>
                    <th>Titre du Livre</th>
                    <th>Auteur</th>
                    <th>Genre</th>
                    <th>Date de Publication</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($availableBooks as $book)
                    <tr>
                        <td>{{ $book->title }}</td>
                        <td>{{ $book->author->name }}</td>
                        <td>{{ $book->genre }}</td>
                        <td>{{ $book->publication_date->format('d/m/Y') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <!-- Pagination links -->
        {{ $availableBooks->links() }}
    @endif
</div>
@endsection
