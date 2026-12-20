<?php

namespace Tests\Feature;

use App\Jobs\SendWelcomeEmailJob;
use App\Mail\WelcomeMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Covers delivery behavior for the queued welcome email job.
 */
final class WelcomeEmailTest extends TestCase
{
    use RefreshDatabase;

    /**
     * The job sends a welcome mailable to the registered user.
     */
    public function test_welcome_email_job_sends_the_mailable_to_its_user(): void
    {
        Mail::fake();

        $user = User::factory()->create();

        (new SendWelcomeEmailJob($user))->handle();

        Mail::assertSent(
            WelcomeMail::class,
            static fn (WelcomeMail $mail): bool => $mail->hasTo($user->email),
        );
    }
}
