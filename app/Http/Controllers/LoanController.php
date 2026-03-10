<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])
            ->latest('loan_date')
            ->get();

        $users = User::query()
            ->where('role', 'lecteur')
            ->orderBy('name')
            ->get();

        $availableBooks = Book::with('author')
            ->where('available', true)
            ->orderBy('title')
            ->get();

        return view('admin.loans.index', compact('loans', 'users', 'availableBooks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
        ]);

        $user = User::findOrFail($validated['user_id']);
        $book = Book::findOrFail($validated['book_id']);

        if ($user->role !== 'lecteur') {
            return back()->with('error', 'Seuls les lecteurs peuvent recevoir un emprunt.');
        }

        if (!$book->available) {
            return back()->with('error', 'Ce livre est deja emprunte.');
        }

        Loan::create([
            'user_id' => $validated['user_id'],
            'book_id' => $validated['book_id'],
            'loan_date' => Carbon::now(),
            'return_date' => null,
        ]);

        $book->available = false;
        $book->save();

        return redirect()->route('admin.loans.index')->with('success', 'Emprunt enregistre avec succes.');
    }

    public function update(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'return_date' => 'required|date',
        ]);

        $loan->return_date = Carbon::parse($validated['return_date']);
        $loan->save();

        if ($loan->book) {
            $loan->book->available = true;
            $loan->book->save();
        }

        return redirect()->route('admin.loans.index')->with('success', 'Retour du livre enregistre avec succes.');
    }

    public function availableBooks()
    {
        $availableBooks = Book::with('author')
            ->where('available', true)
            ->latest()
            ->get();

        return view('books.available', compact('availableBooks'));
    }

    public function borrow(Request $request, $bookId)
    {
        $book = Book::findOrFail($bookId);

        if (!$book->available) {
            return redirect()->back()->with('error', 'Le livre est deja emprunte.');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $bookId,
            'loan_date' => Carbon::now(),
            'return_date' => null,
        ]);

        $book->available = false;
        $book->save();

        return redirect()->route('books.available')->with('success', 'Livre emprunte avec succes.');
    }

    public function returnBook(Request $request, $loanId)
    {
        $loan = Loan::findOrFail($loanId);
        $book = $loan->book;

        $loan->return_date = Carbon::now();
        $loan->save();

        if ($book) {
            $book->available = true;
            $book->save();
        }

        return redirect()->route('loans.user')->with('success', 'Livre retourne avec succes.');
    }

    public function userLoans()
    {
        $userLoans = Loan::with('book')
            ->where('user_id', Auth::id())
            ->whereNull('return_date')
            ->latest('loan_date')
            ->get();

        return view('loans.user_loans', compact('userLoans'));
    }
}
