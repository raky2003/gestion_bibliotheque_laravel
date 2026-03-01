<!-- resources/views/user/notifications.blade.php -->

@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Mes Notifications</h1>

    <table class="table table-hover">
        <thead>
            <tr>
                <th>Type</th>
                <th>Message</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($notifications as $notification)
                <tr>
                    <td>{{ $notification->type }}</td>
                    <td>{{ $notification->data['book_title'] ?? 'N/A' }} (Retour avant {{ $notification->data['due_date'] ?? 'N/A' }})</td>
                    <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
