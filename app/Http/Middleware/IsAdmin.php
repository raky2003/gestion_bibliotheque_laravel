<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
class IsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        //ici on  Vérifie si l'utilisateur est authentifié et a le rôle 'admin'
        if (Auth::check() && Auth::user()->role === 'admin') {

            return $next($request);
        }

        // ici cest Redirige vers la page de connexion si non autorisé
        return redirect('/login'); 

    }
}
