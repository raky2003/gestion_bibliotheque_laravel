@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Notifications</span>
        <h2>Restez informe des retours a venir et des messages utiles.</h2>
        <p>Marquez les alertes comme lues au fur et a mesure pour garder un suivi propre.</p>
    </section>

    @if (session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Mes notifications</h3>
            <p class="muted mb-0">{{ $notifications->count() }} notification(s) recues.</p>
        </div>
    </section>

    @if($notifications->isEmpty())
        <div class="empty-state fade-up">
            <h4>Aucune notification pour le moment.</h4>
            <p class="muted mb-0">Vos prochains rappels apparaitront ici automatiquement.</p>
        </div>
    @else
        <div class="table-shell fade-up">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Message</th>
                        <th>Date</th>
                        <th>Statut</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($notifications as $notification)
                        <tr>
                            <td>{{ $notification->type }}</td>
                            <td>
                                <strong>{{ $notification->data['message'] ?? 'Notification bibliotheque' }}</strong>
                                @if (!empty($notification->data['book_title']))
                                    <div class="muted mt-1">{{ $notification->data['book_title'] }} • Retour avant {{ $notification->data['due_date'] ?? 'N/A' }}</div>
                                @endif
                            </td>
                            <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <span class="badge {{ $notification->read_at ? 'badge-success' : 'badge-warning' }}">
                                    {{ $notification->read_at ? 'Lue' : 'Non lue' }}
                                </span>
                            </td>
                            <td>
                                @if (!$notification->read_at)
                                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-outline-brand btn-sm">Marquer comme lue</button>
                                    </form>
                                @else
                                    <span class="muted">Deja traitee</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
