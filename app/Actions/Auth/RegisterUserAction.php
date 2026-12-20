<?php

namespace App\Actions\Auth;

use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Creates a user account and schedules its post-registration event.
 */
final class RegisterUserAction
{
    /**
     * Persist a user and dispatch the registration event after the transaction commits.
     *
     * @param  string  $name  The user's display name.
     * @param  string  $email  The validated, normalized email address.
     * @param  string  $password  The plain-text password to be hashed by the User model.
     * @return User The newly persisted user.
     */
    public function execute(string $name, string $email, string $password): User
    {
        return DB::transaction(static function () use ($name, $email, $password): User {
            $user = User::query()->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
            ]);

            UserRegistered::dispatch($user);

            return $user;
        });
    }
}
