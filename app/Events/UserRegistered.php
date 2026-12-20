<?php

namespace App\Events;

use App\Models\User;
use Illuminate\Contracts\Events\ShouldDispatchAfterCommit;
use Illuminate\Foundation\Events\Dispatchable;

/**
 * Signals that a user account has been successfully registered.
 */
final class UserRegistered implements ShouldDispatchAfterCommit
{
    use Dispatchable;

    /**
     * Create a new event instance.
     *
     * @param  User  $user  The newly registered user.
     * @return void
     */
    public function __construct(public readonly User $user) {}
}
