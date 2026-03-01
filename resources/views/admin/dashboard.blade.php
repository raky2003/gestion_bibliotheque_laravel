@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Tableau de Bord Administrateur</h1>

        <div class="row">
            <!-- Section Total des Livres -->
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total des Livres</h5>
                        <p class="card-text">{{ $totalBooks }}</p>
                        <a href="{{ route('admin.books.index') }}" class="btn btn-light">Gérer les Livres</a>
                    </div>
                </div>
            </div>

            <!-- Section Total des Utilisateurs -->
            <div class="col-md-4">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total des Utilisateurs</h5>
                        <p class="card-text">{{ $totalUsers }}</p>
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light">Gérer les Utilisateurs</a>
                    </div>
                </div>
            </div>

            <!-- Section Emprunts Actifs -->
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Emprunts Actifs</h5>
                        <p class="card-text">{{ $activeLoans }}</p>
                       
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- Section Notifications -->
            <div class="col-md-4">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Notifications</h5>
                        <a href="{{ route('admin.notifications.send') }}" class="btn btn-light">Envoyer des Notifications</a>
                    </div>
                </div>
            </div>

            <!-- Section Auteurs -->
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Auteurs</h5>
                        <a href="{{ route('admin.authors.index') }}" class="btn btn-light">Gérer les Auteurs</a>
                    </div>
                </div>
            </div>

            <!-- Section Gestion des Livres -->
            <div class="col-md-4">
                <div class="card text-white bg-dark mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Gestion des Livres</h5>
                        <a href="{{ route('admin.books.management') }}" class="btn btn-light">Gestion des Livres</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
