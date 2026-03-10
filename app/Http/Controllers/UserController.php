<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Book;

use App\Models\Loan;
use Illuminate\Support\Facades\Hash; 


class UserController extends Controller
{
    // Affiche la page d'accueil pour les lecteurs
    public function lecteurDashboard()
    {
        return view('lecteur.dashboard');
    }

    // Affiche la page d'accueil pour les administrateurs
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    // Affiche le formulaire d'inscription
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Enregistre un nouvel utilisateur
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => 'lecteur',
        ]);

        Auth::login($user);

        return redirect()->route('lecteur.dashboard');
    }

    // Affiche le formulaire de connexion
    public function showLoginForm()
    {
        return view('auth.login');
    }



    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->intended($this->redirectPath());
        }

        return back()->withErrors([
            'email' => 'Les informations d\'identification sont incorrectes.',
        ]);
    }

    // Déconnecte l'utilisateur
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Détermine le chemin de redirection après la connexion
    protected function redirectPath()
{
    if (Auth::user()->role === 'admin') {
        return '/admin/dashboard';
    } elseif (Auth::user()->role === 'lecteur') {
        return '/lecteur/dashboard';
    }

    return '/login';
}




public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|string|in:admin,lecteur',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|string|in:admin,lecteur',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
        }

        $user->role = $request->role;
        $user->save();

        return redirect()->route('admin.users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }



    public function dashboard()
    {
        $totalBooks = Book::count();
        $totalUsers = User::count();
        $activeLoans = Loan::whereNull('return_date')->count();

        return view('admin.dashboard', compact('totalBooks', 'totalUsers', 'activeLoans'));
    }

    public function showProfile()
    {
        $user = Auth::user();
        return view('profile.show', compact('user'));
    }
//  // editer un profil
//     public function updateProfile(Request $request)
//     {
//         $user = Auth::user();

//         $request->validate([
//             'name' => 'required|string|max:255',
//             'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
//             // Ajoutez d'autres validations si nécessaire
//         ]);

//         $user->name = $request->input('name');
//         $user->email = $request->input('email');
//         // Ajoutez d'autres champs si nécessaire
//         $user->save();

//         return redirect()->route('profile.show')->with('success', 'Profil mis à jour avec succès.');
//     }



// methode pour afficher les notifications
 public function showNotifications()
{
    $notifications = auth()->user()->notifications;

    return view('user.notifications', compact('notifications'));
}


public function updateProfile(Request $request)
{
    $user = Auth::user();

    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
        'current_password' => 'nullable|required_with:password|string',
        'password' => 'nullable|string|min:8|confirmed',
    ]);

    if ($request->filled('password')) {
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Le mot de passe actuel est incorrect.']);
        }

        $user->password = Hash::make($request->password);
    }

    $user->name = $request->name;
    $user->email = $request->email;
    $user->save();

    return back()->with('success', 'Profil mis à jour avec succès.');
}


}
