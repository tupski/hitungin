<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that unauthenticated users are redirected to login page.
     */
    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        // Attempt to access protected admin route without authentication
        $response = $this->get(route('admin.dashboard'));

        // Should redirect to admin login page
        $response->assertRedirect(route('admin.login'));
    }

    /**
     * Test that authenticated users can access admin routes.
     */
    public function test_authenticated_users_can_access_admin_routes(): void
    {
        // Create and authenticate a user
        $user = User::factory()->create();

        // Act as the authenticated user
        $response = $this->actingAs($user)->get(route('admin.dashboard'));

        // Should be able to access the dashboard
        $response->assertStatus(200);
    }

    /**
     * Test that login page is accessible without authentication.
     */
    public function test_login_page_is_accessible_without_authentication(): void
    {
        // Login page should be accessible without authentication
        $response = $this->get(route('admin.login'));

        $response->assertStatus(200);
    }

    /**
     * Test that session lifetime is configured to 120 minutes.
     */
    public function test_session_lifetime_is_configured_correctly(): void
    {
        // Check that session lifetime is set to 120 minutes
        $this->assertEquals(120, config('session.lifetime'));
    }

    /**
     * Test that middleware redirects to correct login route.
     */
    public function test_middleware_redirects_to_correct_login_route(): void
    {
        // Attempt to access logout route without authentication
        $response = $this->post(route('admin.logout'));

        // Should redirect to admin login page
        $response->assertRedirect(route('admin.login'));
    }
}
