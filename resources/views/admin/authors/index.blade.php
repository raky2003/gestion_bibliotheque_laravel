@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Liste des Auteurs</h1>
    <a href="{{ route('admin.authors.create') }}" class="btn btn-primary mb-3">Ajouter un auteur</a>

    <!-- Message de succès -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table table-striped table-bordered" >
            <thead class="thead-dark">
                <tr>
                    <th>Nom</th>
                    <th>Biographie</th>
                    <th>Date de naissance</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($authors as $author)
                    <tr>
                        <td>{{ $author->name }}</td>
                        <td>{{ $author->biography }}</td>
                        <td>{{ $author->birth_date->format('d/m/Y') }}</td>
                        <td>
                            <a href="{{ route('admin.authors.edit', $author->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            <form action="{{ route('admin.authors.destroy', $author->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
