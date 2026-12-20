<?php

namespace App\Jobs;

use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

/**
 * Sends the welcome email outside the registration request.
 */
final class SendWelcomeEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Maximum number of attempts before the job is marked as failed.
     */
    public int $tries = 3;

    /**
     * Maximum execution time allowed for the job in seconds.
     */
    public int $timeout = 60;

    /**
     * Delay, in seconds, between retry attempts.
     *
     * @var list<int>
     */
    public array $backoff = [60, 300];

    /**
     * Create a new job instance.
     *
     * @param  User  $user  The recipient of the welcome email.
     */
    public function __construct(public readonly User $user) {}

    /**
     * Deliver the welcome email to the registered user.
     */
    public function handle(): void
    {
        Mail::to($this->user->email)->send(new WelcomeMail($this->user));
    }
}
