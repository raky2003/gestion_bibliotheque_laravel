@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Liste des emprunts</h1>

        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Utilisateur</th>
                    <th>Livre</th>
                    <th>Date d'emprunt</th>
                    <th>Date de retour</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($loans as $loan)
                    <tr>
                        <td>{{ $loan->id }}</td>
                        <td>{{ $loan->user->name }}</td>
                        <td>{{ $loan->book->title }}</td>
                        <td>{{ $loan->loan_date }}</td>
                        <td>
                            @if($loan->return_date)
                                {{ $loan->return_date }}
                            @else
                                Non retourné
                            @endif
                        </td>
                        <td>
                            @if(!$loan->return_date)
                                <form action="{{ route('admin.loans.update', $loan) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <input type="date" name="return_date" required>
                                    <button type="submit" class="btn btn-primary">Retour</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
