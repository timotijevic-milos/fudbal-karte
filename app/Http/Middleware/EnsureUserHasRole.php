<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Propusta zahtev samo korisniku sa nekom od navedenih uloga.
 * Primer u rutama: ->middleware('role:admin') ili 'role:kontrolor,admin'.
 */
class EnsureUserHasRole
{
    /**
     * Vraca 403 ako korisnik nema trazenu ulogu.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            abort(403, 'Nemate pravo pristupa ovoj stranici.');
        }

        return $next($request);
    }
}
