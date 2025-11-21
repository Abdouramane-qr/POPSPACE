<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * EnsureUserIsActive Middleware
 *
 * Ensures the authenticated user has 'active' status before accessing certain routes.
 * Users with 'pending' status can view their dashboard but cannot perform actions
 * like applying to opportunities, submitting deliverables, or requesting withdrawals.
 */
class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return response()->json([
                'message' => 'Non authentifié'
            ], 401);
        }

        if ($request->user()->status !== 'active') {
            // For API requests, return JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Votre compte est en attente de validation. Vous pourrez effectuer cette action une fois votre compte activé.',
                    'status' => $request->user()->status
                ], 403);
            }

            // For web requests, redirect back with error
            return back()->withErrors([
                'status' => 'Votre compte est en attente de validation. Vous pourrez effectuer cette action une fois votre compte activé.'
            ]);
        }

        return $next($request);
    }
}
