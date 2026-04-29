<?php

namespace App\Http\Middleware;
use Illuminate\Auth\Middleware\Authenticate as authMiddleware;

class EnsureUserIsAuth extends authMiddleware
{
    /**
     * The path the user should be redirected to when they are not authenticated.
     *
     * @var string
     */
    protected function redirectTo($request)
    {
        // Exemple : si l'utilisateur n'est pas connecté, rediriger vers '/connexion'
        if (! $request->expectsJson()) {
            return route('connexion.show'); 
        }
    }
    
}
