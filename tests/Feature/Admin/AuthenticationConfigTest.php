<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;

/**
 * Test authentication configuration requirements.
 */
class AuthenticationConfigTest extends TestCase
{
    /**
     * Test that hashing config file exists with bcrypt 12 rounds.
     */
    public function test_hashing_config_exists_with_bcrypt_12_rounds(): void
    {
        // Verify config file exists
        $this->assertFileExists(config_path('hashing.php'));

        // Verify bcrypt is the driver
        $this->assertEquals('bcrypt', config('hashing.driver'));

        // Verify 12 rounds is configured (may be overridden in test env for speed)
        $configContent = file_get_contents(config_path('hashing.php'));
        $this->assertStringContainsString("'rounds' => env('BCRYPT_ROUNDS', 12)", $configContent);
    }

    /**
     * Test that session is configured for database storage with 120 minutes lifetime.
     */
    public function test_session_config_for_production(): void
    {
        // Verify session config
        $this->assertEquals(120, config('session.lifetime'));
        $this->assertEquals('sessions', config('session.table'));

        // In production, session driver should be database
        // In tests, it's array for speed, which is expected
        $configContent = file_get_contents(config_path('session.php'));
        $this->assertStringContainsString("'driver' => env('SESSION_DRIVER', 'database')", $configContent);
    }

    /**
     * Test that auth config uses web guard with session driver.
     */
    public function test_auth_config_uses_web_guard(): void
    {
        $this->assertEquals('web', config('auth.defaults.guard'));
        $this->assertEquals('session', config('auth.guards.web.driver'));
        $this->assertEquals('users', config('auth.guards.web.provider'));
    }
}
