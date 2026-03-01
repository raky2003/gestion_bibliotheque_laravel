@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="main-title text-center">Tableau de Bord du Lecteur</h2>

    <div class="row">
        <!-- Section Livres Disponibles -->
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Livres Disponibles</h5>
                    <p class="card-text">Trouvez les livres disponibles dans notre bibliothèque.</p>
                    <a href="{{ route('books.available') }}" class="btn btn-primary">Voir les livres disponibles</a>
                </div>
            </div>
        </div>

        <!-- Section Mes Livres Empruntés -->
        <div class="col-md-6 mb-3">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Mes Livres Empruntés</h5>
                    <p class="card-text">Consultez les livres que vous avez empruntés.</p>
                    <a href="{{ route('loans.user') }}" class="btn btn-success">Voir mes emprunts</a>
                </div>
            </div>
        </div>
    </div>

    <!-- Section Notifications -->
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Notifications</h5>
                    <p class="card-text">Consultez vos notifications récentes.</p>
                    <a href="{{ route('notifications.show') }}" class="btn btn-warning">Voir les notifications</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
