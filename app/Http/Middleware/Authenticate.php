<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class Authenticate
{
    /**
     * Handle an incoming request.
     * Redirect guests to the login route.
     */
    public function handle(Request $request, Closure $next, $guard = null)
    {
        if (! $request->user()) {
            // Als het een AJAX verzoek is, stuur 401
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            // redirect naar named route 'login'
            return redirect()->route('login');
        }

        return $next($request);
    }
}

