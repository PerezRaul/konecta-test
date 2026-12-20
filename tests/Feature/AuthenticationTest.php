<?php

namespace Tests\Feature;

use App\Livewire\Dashboard;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Covers login, logout, and access to the authenticated dashboard.
 */
final class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Guests can open both authentication forms.
     */
    public function test_authentication_forms_are_available_to_guests(): void
    {
        $this->get(route('register'))
            ->assertOk()
            ->assertSee('Create your account');

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Sign in to your account');
    }

    /**
     * Valid credentials establish a session and allow dashboard access.
     */
    public function test_user_can_log_in_and_view_the_dashboard(): void
    {
        $user = User::factory()->create([
            'name' => 'Jordan Lee',
            'email' => 'jordan@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);

        $this->post(route('login.store'), [
            'email' => 'JORDAN@example.com',
            'password' => 'correct-horse-battery',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);

        $this->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Welcome back, Jordan Lee.');

        Livewire::actingAs($user)
            ->test(Dashboard::class)
            ->assertSee('Welcome back, Jordan Lee.')
            ->assertSee('jordan@example.com');
    }

    /**
     * Invalid credentials are rejected and do not authenticate the visitor.
     */
    public function test_invalid_credentials_do_not_authenticate_the_user(): void
    {
        User::factory()->create([
            'email' => 'jordan@example.com',
            'password' => Hash::make('correct-horse-battery'),
        ]);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'jordan@example.com',
                'password' => 'incorrect-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    /**
     * Guests cannot open the dashboard and authenticated users can sign out.
     */
    public function test_dashboard_requires_authentication_and_user_can_log_out(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
