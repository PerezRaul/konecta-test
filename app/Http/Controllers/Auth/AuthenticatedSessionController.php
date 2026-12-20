<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Handles the HTTP endpoints for user authentication.
 */
final class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login form.
     *
     * @return View The login page.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Authenticate a user and regenerate the session identifier.
     *
     * @param  LoginRequest  $request  The validated login request.
     * @return RedirectResponse A redirect to the intended destination or dashboard.
     *
     * @throws ValidationException When the supplied credentials are invalid.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        if (! Auth::attempt(
            $request->only('email', 'password'),
            $request->boolean('remember'),
        )) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * End the current session and invalidate its CSRF token.
     *
     * @param  Request  $request  The current HTTP request.
     * @return RedirectResponse A redirect to the login page.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
