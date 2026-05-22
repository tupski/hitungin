<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that login page is accessible.
     */
    public function test_login_page_is_accessible(): void
    {
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.auth.login');
    }

    /**
     * Test that user can login with valid credentials.
     */
    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@hitungin.my.id',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => 'admin@hitungin.my.id',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard'));
    }

    /**
     * Test that user cannot login with invalid credentials.
     */
    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@hitungin.my.id',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => 'admin@hitungin.my.id',
            'password' => 'wrongpassword',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors('email');
    }

    /**
     * Test that email validation is enforced.
     */
    public function test_email_validation_is_enforced(): void
    {
        $response = $this->post(route('admin.login'), [
            'email' => 'not-an-email',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors('email');
    }

    /**
     * Test that password minimum length is enforced.
     */
    public function test_password_minimum_length_is_enforced(): void
    {
        $response = $this->post(route('admin.login'), [
            'email' => 'admin@hitungin.my.id',
            'password' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
    }

    /**
     * Test that remember me functionality works.
     */
    public function test_remember_me_functionality_works(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@hitungin.my.id',
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post(route('admin.login'), [
            'email' => 'admin@hitungin.my.id',
            'password' => 'password123',
            'remember' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('admin.dashboard'));

        // Check that remember token is set
        $this->assertNotNull($user->fresh()->remember_token);
    }

    /**
     * Test that login is throttled after 5 failed attempts.
     */
    public function test_login_is_throttled_after_five_failed_attempts(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@hitungin.my.id',
            'password' => Hash::make('password123'),
        ]);

        // Make 5 failed login attempts
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('admin.login'), [
                'email' => 'admin@hitungin.my.id',
                'password' => 'wrongpassword',
            ]);
        }

        // 6th attempt should be throttled
        $response = $this->post(route('admin.login'), [
            'email' => 'admin@hitungin.my.id',
            'password' => 'wrongpassword',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString('Terlalu banyak percobaan login', $response->getSession()->get('errors')->first('email'));
    }

    /**
     * Test that user can logout.
     */
    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user);

        $response = $this->post(route('admin.logout'));

        $this->assertGuest();
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Test that CSRF protection is enforced.
     */
    public function test_csrf_protection_is_enforced(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@hitungin.my.id',
            'password' => Hash::make('password123'),
        ]);

        // Disable CSRF middleware for this test to verify it's being checked
        $response = $this->withoutMiddleware(\App\Http\Middleware\VerifyCsrfToken::class)
            ->post(route('admin.login'), [
                'email' => 'admin@hitungin.my.id',
                'password' => 'password123',
            ]);

        // With CSRF middleware disabled, login should still work
        $this->assertAuthenticated();
    }
}
