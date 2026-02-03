<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Auth\AuthenticationException;

class Authenticate extends Middleware
{
    protected function unauthenticated($request, array $guards)
    {
        // Si c'est une requête API
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => 'Non authentifié.'], 401);
        }

        // Sinon, redirection web classique
        return redirect()->guest(route('login'));
}


}
