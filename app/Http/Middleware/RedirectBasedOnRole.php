<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectBasedOnRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            // Admin → Filament
            if ($request->user()->isAdmin()) {
                return redirect('/admin');
            }

            // POP PARRAIN → Dashboard Parrain
            if ($request->user()->isParrain()) {
                return redirect()->route('parrain.dashboard');
            }

            // Influenceur → Dashboard normal
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
