<?php

namespace Tests\Feature;

use App\Jobs\SendWelcomeEmailJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

/**
 * Covers the registration workflow and its asynchronous welcome email.
 */
final class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Registration creates a user, authenticates them, and queues the welcome job.
     */
    public function test_registration_creates_user_and_queues_welcome_email(): void
    {
        Queue::fake();

        $response = $this->post(route('register.store'), [
            'name' => 'Alex Morgan',
            'email' => 'ALEX@example.com',
            'password' => 'passwordExample2026',
            'password_confirmation' => 'passwordExample2026',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
        ]);

        Queue::assertPushed(
            SendWelcomeEmailJob::class,
            static fn (SendWelcomeEmailJob $job): bool => $job->user->email === 'alex@example.com',
        );
    }

    /**
     * Invalid or duplicate registration input is rejected without creating an account.
     */
    public function test_registration_rejects_invalid_input_and_duplicate_emails(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $this->from(route('register'))
            ->post(route('register.store'), [
                'name' => '',
                'email' => 'EXISTING@example.com',
                'password' => 'passwordShort1',
                'password_confirmation' => 'passwordDifferent2',
            ])
            ->assertRedirect(route('register'))
            ->assertSessionHasErrors(['name', 'email', 'password']);

        $this->assertDatabaseCount('users', 1);
    }
}
