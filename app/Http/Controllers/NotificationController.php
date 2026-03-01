<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\Notification as FacadesNotification;
use App\Models\Loan;


class NotificationController extends Controller
{
    public function sendDueDateNotifications()
    {
        $today = Carbon::now();
        $dueSoonDate = $today->copy()->addDays(3); // Notification pour les livres à retourner dans 3 jours

        $loansDueSoon = Loan::where('return_date', null)
            ->where('loan_date', '<=', $dueSoonDate)
            ->get();

        foreach ($loansDueSoon as $loan) {
            $user = $loan->user;

            Notification::create([
                'user_id' => $user->id,
                'type' => 'Book Due Soon',
                'data' => [
                    'book_title' => $loan->book->title,
                    'due_date' => $loan->loan_date->addDays(14)->format('d/m/Y'), // Supposons que la durée du prêt est de 14 jours
                ],
            ]);
        }

        return redirect()->back()->with('success', 'Notifications envoyées avec succès !');
    }


    public function markAsRead($id)
{
    $notification = auth()->user()->notifications()->findOrFail($id);
    $notification->markAsRead();

    return redirect()->back()->with('success', 'Notification marquée comme lue !');
}

public function show()
{
    // Exemple : récupérer les notifications de l'utilisateur authentifié
    $notifications = auth()->user()->notifications;

    return view('notifications.show', compact('notifications'));
}
}
