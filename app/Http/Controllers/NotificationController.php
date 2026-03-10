<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Notification;
use Carbon\Carbon;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function showSendForm()
    {
        return view('notifications.send');
    }

    public function sendDueDateNotifications(Request $request)
    {
        $validated = $request->validate([
            'due_date' => 'required|integer|min:1|max:30',
        ]);

        $today = Carbon::today();
        $dueSoonDate = $today->copy()->addDays($validated['due_date']);

        $activeLoans = Loan::with(['user', 'book'])
            ->whereNull('return_date')
            ->get();

        $notificationsSent = 0;

        foreach ($activeLoans as $loan) {
            if (!$loan->user || !$loan->book) {
                continue;
            }

            $expectedReturnDate = $loan->loan_date->copy()->addDays(14);

            if (!$expectedReturnDate->between($today, $dueSoonDate)) {
                continue;
            }

            $alreadySent = Notification::query()
                ->where('user_id', $loan->user->id)
                ->where('type', 'Book Due Soon')
                ->where('data', 'like', '%"loan_id":' . $loan->id . '%')
                ->whereDate('created_at', $today)
                ->exists();

            if ($alreadySent) {
                continue;
            }

            Notification::create([
                'user_id' => $loan->user->id,
                'type' => 'Book Due Soon',
                'data' => [
                    'loan_id' => $loan->id,
                    'book_title' => $loan->book->title,
                    'due_date' => $expectedReturnDate->format('d/m/Y'),
                    'message' => 'Le livre doit etre retourne bientot.',
                ],
            ]);

            $notificationsSent++;
        }

        return redirect()
            ->route('admin.notifications.send')
            ->with('success', $notificationsSent . ' notification(s) envoyee(s) avec succes.');
    }

    public function markAsRead($id)
    {
        $notification = auth()->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect()->back()->with('success', 'Notification marquee comme lue.');
    }

    public function show()
    {
        $notifications = auth()->user()->notifications()->latest()->get();

        return view('user.notifications', compact('notifications'));
    }
}
