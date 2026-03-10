@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Rappels admin</span>
        <h2>Declenchez des notifications de retour en quelques secondes.</h2>
        <p>Choisissez le nombre de jours a surveiller pour alerter les lecteurs dont l'echeance approche.</p>
    </section>

    <div class="page-card fade-up" style="padding: 24px;">
        <div class="section-heading">
            <div>
                <h3>Envoyer des notifications</h3>
                <p class="muted mb-0">Le systeme ciblera les emprunts actifs proches de leur date de retour theorique.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 pl-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.notifications.dispatch') }}" method="POST" class="row">
            @csrf
            <div class="col-md-9 mb-3">
                <label for="due_date">Alerter les retours prevus dans les</label>
                <input type="number" name="due_date" id="due_date" class="form-control" value="{{ old('due_date', 3) }}" min="1" max="30" required>
            </div>
            <div class="col-md-3 mb-3 d-flex align-items-end">
                <button type="submit" class="btn btn-brand btn-block">Envoyer</button>
            </div>
        </form>
    </div>
@endsection
