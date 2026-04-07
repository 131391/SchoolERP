<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = $request->user();

        if ($user?->hasRole('superadmin')) {
            return redirect()->intended(route('superadmin.dashboard', absolute: false));
        }

        if ($user?->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        if ($user?->hasRole('teacher')) {
            return redirect()->intended(route('teacher.dashboard', absolute: false));
        }

        if ($user?->hasRole('student')) {
            return redirect()->intended(route('student.dashboard', absolute: false));
        }

        if ($user?->hasRole('parent')) {
            return redirect()->intended(route('parent.dashboard', absolute: false));
        }

        if ($user?->hasRole('accountant')) {
            return redirect()->intended(route('accountant.dashboard', absolute: false));
        }

        if ($user?->hasRole('librarian')) {
            return redirect()->intended(route('librarian.dashboard', absolute: false));
        }

        if ($user?->hasRole('driver')) {
            return redirect()->intended(route('driver.dashboard', absolute: false));
        }

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
