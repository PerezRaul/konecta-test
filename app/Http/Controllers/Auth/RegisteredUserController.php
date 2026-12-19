<?php

namespace App\Http\Controllers\Auth;

use App\Actions\Auth\RegisterUserAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Handles the HTTP endpoints for user registration.
 */
final class RegisteredUserController extends Controller
{
    /**
     * Display the registration form.
     *
     * @return View The registration page.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Create and authenticate a new user.
     *
     * @param  RegisterUserRequest  $request  The validated registration request.
     * @param  RegisterUserAction  $registerUser  The action responsible for account creation.
     * @return RedirectResponse A redirect to the authenticated dashboard.
     */
    public function store(
        RegisterUserRequest $request,
        RegisterUserAction $registerUser,
    ): RedirectResponse {
        $user = $registerUser->execute(
            name: $request->string('name')->toString(),
            email: $request->string('email')->toString(),
            password: $request->string('password')->toString(),
        );

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()
            ->route('dashboard')
            ->with('status', 'Your account has been created successfully.');
    }
}
