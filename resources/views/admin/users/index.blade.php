@extends('layouts.app')

@section('content')
    <section class="hero-panel fade-up">
        <span class="hero-kicker">Utilisateurs</span>
        <h2>Gerez les comptes et les roles de la plateforme.</h2>
        <p>Ajoutez, modifiez ou supprimez des utilisateurs tout en gardant une vue claire sur les acces.</p>
    </section>

    @if(session('success'))
        <div class="alert alert-success fade-up">{{ session('success') }}</div>
    @endif

    <section class="section-heading">
        <div>
            <h3>Liste des utilisateurs</h3>
            <p class="muted mb-0">{{ $users->count() }} compte(s) enregistres.</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="btn btn-brand">Ajouter un utilisateur</a>
    </section>

    <div class="table-shell fade-up">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td><strong>{{ $user->name }}</strong></td>
                        <td>{{ $user->email }}</td>
                        <td>
                            <span class="badge {{ $user->role === 'admin' ? 'badge-danger' : 'badge-info' }}">
                                {{ ucfirst($user->role) }}
                            </span>
                        </td>
                        <td class="d-flex flex-wrap" style="gap: 8px;">
                            <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-outline-brand btn-sm">Modifier</a>
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet utilisateur ?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center muted">Aucun utilisateur trouve.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
