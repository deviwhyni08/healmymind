<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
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
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu');
        }

        // Check if user has the required role
        if (auth()->user()->role !== $role) {
            // Redirect based on user's actual role
            return match(auth()->user()->role) {
                'admin' => redirect()->route('admin.dashboard'),
                'psychologist' => redirect()->route('psychologist.dashboard'),
                'user' => redirect()->route('user.dashboard'),
                default => redirect()->route('login')->with('error', 'Akses tidak diizinkan')
            };
        }

        return $next($request);
    }
}