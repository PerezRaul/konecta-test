<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Jobs\SendWelcomeEmailJob;

/**
 * Queues the welcome email after a user registration event.
 */
final class QueueWelcomeEmail
{
    /**
     * Dispatch the asynchronous welcome email job.
     *
     * @param  UserRegistered  $event  The registration event containing the new user.
     */
    public function handle(UserRegistered $event): void
    {
        SendWelcomeEmailJob::dispatch($event->user);
    }
}
