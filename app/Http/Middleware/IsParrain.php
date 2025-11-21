<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * IsParrain Middleware
 *
 * Protects routes that are only accessible to users with the 'parrain' role.
 */
class IsParrain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Unauthenticated'
                ], 401);
            }
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (!$user->isParrain()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Access reserved for POP PARRAINS only'
                ], 403);
            }
            abort(403, 'Accès réservé aux POP PARRAINS uniquement.');
        }

        return $next($request);
    }
}
