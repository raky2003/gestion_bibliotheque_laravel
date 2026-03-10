<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\NotificationController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [UserController::class, 'login'])->name('login.handle');
    Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [UserController::class, 'register'])->name('register.handle');
});

Route::middleware('auth')->group(function () {
    Route::get('/logout', [UserController::class, 'logout'])->name('logout');
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile.show');
    Route::post('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');

    Route::get('books/available', [BookController::class, 'availableBooks'])->name('books.available');
    Route::post('books/{book}/borrow', [LoanController::class, 'borrow'])->name('books.borrow');
    Route::post('loans/{loan}/return', [LoanController::class, 'returnBook'])->name('loans.return');
    Route::get('loans/user', [LoanController::class, 'userLoans'])->name('loans.user');
});

//Routes pour les admin
Route::group(['middleware' => ['auth', 'admin']], function () {
    Route::get('/admin/dashboard', [UserController::class, 'dashboard'])->name('admin.dashboard');


    // route pour les fonctionalites de l'admin

      // gestion des utilisateurs

      Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
      Route::get('/users/create', [UserController::class, 'create'])->name('admin.users.create');
      Route::post('/users', [UserController::class, 'store'])->name('admin.users.store');
      Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('admin.users.edit');
      Route::put('/users/{user}', [UserController::class, 'update'])->name('admin.users.update');
      Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('admin.users.destroy');



     // gestion des livres
    Route::get('/admin/books', [BookController::class, 'index'])->name('admin.books.index');
    Route::get('/admin/books/create', [BookController::class, 'create'])->name('admin.books.create');
    Route::post('/admin/books', [BookController::class, 'store'])->name('admin.books.store');
    Route::get('/admin/books/{book}/edit', [BookController::class, 'edit'])->name('admin.books.edit');
    Route::put('/admin/books/{book}', [BookController::class, 'update'])->name('admin.books.update');
    Route::delete('/admin/books/{book}', [BookController::class, 'destroy'])->name('admin.books.destroy');

     //gestion des autheurs

     Route::get('/admin/authors', [AuthorController::class, 'index'])->name('admin.authors.index');
    Route::get('/admin/authors/create', [AuthorController::class, 'create'])->name('admin.authors.create');
    Route::post('/admin/authors', [AuthorController::class, 'store'])->name('admin.authors.store');
    Route::get('/admin/authors/{author}/edit', [AuthorController::class, 'edit'])->name('admin.authors.edit');
    Route::put('/admin/authors/{author}', [AuthorController::class, 'update'])->name('admin.authors.update');
    Route::delete('/admin/authors/{author}', [AuthorController::class, 'destroy'])->name('admin.authors.destroy');

    //gestion des emprunts
    Route::get('/admin/loans', [LoanController::class, 'index'])->name('admin.loans.index');
    Route::post('/admin/loans', [LoanController::class, 'store'])->name('admin.loans.store');
    Route::put('/admin/loans/{loan}', [LoanController::class, 'update'])->name('admin.loans.update');
    // routes pour afficher la liste des livres emprunter et disponible
    Route::get('/admin/books/management', [BookController::class, 'management'])->name('admin.books.management');
    Route::get('/admin/notifications/send', [NotificationController::class, 'showSendForm'])->name('admin.notifications.send');
    Route::post('/admin/notifications/send', [NotificationController::class, 'sendDueDateNotifications'])->name('admin.notifications.dispatch');

});

// Routes pour les lecteurs
Route::group(['middleware' => ['auth', 'lecteur']], function () {
    Route::get('/lecteur/dashboard', [UserController::class, 'lecteurDashboard'])->name('lecteur.dashboard');
    Route::get('/notifications', [NotificationController::class, 'show'])->name('notifications.show');


});


// route pour la recherche et le filtrage
Route::get('/books', [BookController::class, 'rechercheF'])->name('books.rechercheF');
