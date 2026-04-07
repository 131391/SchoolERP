<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolContext
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return $next($request);
        }

        $school_id = $user->school_id;

        if ($user->hasRole('superadmin')) {
            $school_id = session('selected_school_id') ?? \App\Models\School::query()->first()?->id;
        }

        if (! $school_id) {
            abort(403, 'School context missing for this account.');
        }

        app()->singleton('active_school_id', fn () => $school_id);
        
        // Ensure superadmins have their selection persisted for consistent E2E testing
        if ($user->hasRole('superadmin') && !session()->has('selected_school_id')) {
            session(['selected_school_id' => $school_id]);
        }

        return $next($request);
    }
}
