<!-- resources/views/loans/user_loans.blade.php -->
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Mes Emprunts</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <table class="table table-hover">
        <thead class="thead-dark">
            <tr>
                <th>Titre du Livre</th>
                <th>Date d'Emprunt</th>
                <th>Date de Retour</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($userLoans as $loan)
                <tr>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                    <td>{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : 'Non retourné' }}</td>
                    @if (!$loan->return_date)
                        <td>
                            <form action="{{ route('loans.return', $loan->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm">Retourner</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
