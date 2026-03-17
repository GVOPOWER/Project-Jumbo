<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EmployeeAuth
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is logged in with regular auth
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Je moet inloggen om deze pagina te bekijken.');
        }

        // Check if user is admin or employee
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isEmployee()) {
            return redirect()->route('home')->with('error', 'Je hebt geen toegang tot het beheerportaal.');
        }

        return $next($request);
    }
}
