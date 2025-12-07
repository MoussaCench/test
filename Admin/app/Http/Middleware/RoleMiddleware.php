<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Votre compte a été désactivé.');
        }

        if ($role === 'admin' && !$user->isAdmin()) {
            abort(403, 'Accès refusé. Réservé aux administrateurs.');
        }

        if ($role === 'producer' && !$user->isProducer()) {
            abort(403, 'Accès refusé. Réservé aux producteurs.');
        }

        if ($role === 'customer' && !$user->isCustomer()) {
            abort(403, 'Accès refusé. Réservé aux clients.');
        }

        return $next($request);
    }
}
