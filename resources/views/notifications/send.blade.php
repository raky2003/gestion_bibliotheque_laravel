<!-- resources/views/admin/notifications/send.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Envoyer des Notifications</h1>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('admin.notifications.send') }}" method="GET">
        <div class="form-group">
            <label for="due_date">Date Limite (dans combien de jours)</label>
            <input type="number" name="due_date" id="due_date" class="form-control" placeholder="Entrez le nombre de jours" required>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Envoyer les Notifications</button>
    </form>
</div>
@endsection
