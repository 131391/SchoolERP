<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(401);
        }

        if ($roles !== [] && ! $user->hasAnyRole($roles)) {
            abort(403, 'Unauthorized role for this resource.');
        }

        return $next($request);
    }
}
