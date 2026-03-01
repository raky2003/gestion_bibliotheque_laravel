<?php

// app/Http/Controllers/LoanController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;
use App\Models\Book;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LoanController extends Controller
{
    // Affiche les livres disponibles
    public function availableBooks()
    {
        $availableBooks = Book::where('available', true)->get();
        return view('books.available', compact('availableBooks'));
    }

    // Emprunter un livre
    public function borrow(Request $request, $bookId)
    {
        $book = Book::findOrFail($bookId);

        if (!$book->available) {
            return redirect()->back()->with('error', 'Le livre est déjà emprunté.');
        }

        Loan::create([
            'user_id' => Auth::id(),
            'book_id' => $bookId,
            'loan_date' => Carbon::now(),
            'return_date' => null
        ]);

        $book->available = false;
        $book->save();

        return redirect()->route('books.available')->with('success', 'Livre emprunté avec succès.');
    }

    // Retourner un livre
    public function returnBook(Request $request, $loanId)
    {
        $loan = Loan::findOrFail($loanId);
        $book = $loan->book;

        $loan->return_date = Carbon::now();
        $loan->save();

        $book->available = true;
        $book->save();

        return redirect()->route('loans.user')->with('success', 'Livre retourné avec succès.');
    }

    // Afficher les emprunts de l'utilisateur
    public function userLoans()
    {
        $userLoans = Loan::where('user_id', Auth::id())->whereNull('return_date')->get();
        return view('loans.user_loans', compact('userLoans'));
    }
}
