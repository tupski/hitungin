<?php

namespace Tests\Unit;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that UserSeeder creates the default admin user.
     */
    public function test_user_seeder_creates_admin_user(): void
    {
        // Run the seeder
        $this->seed(UserSeeder::class);

        // Assert the admin user exists
        $this->assertDatabaseHas('users', [
            'name' => 'Admin',
            'email' => 'admin@hitungin.my.id',
        ]);
    }

    /**
     * Test that the admin user password is correctly hashed.
     */
    public function test_admin_user_password_is_hashed(): void
    {
        // Run the seeder
        $this->seed(UserSeeder::class);

        // Get the admin user
        $admin = User::where('email', 'admin@hitungin.my.id')->first();

        // Assert the password is hashed correctly
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    /**
     * Test that the admin user has correct attributes.
     */
    public function test_admin_user_has_correct_attributes(): void
    {
        // Run the seeder
        $this->seed(UserSeeder::class);

        // Get the admin user
        $admin = User::where('email', 'admin@hitungin.my.id')->first();

        // Assert attributes
        $this->assertNotNull($admin);
        $this->assertEquals('Admin', $admin->name);
        $this->assertEquals('admin@hitungin.my.id', $admin->email);
        $this->assertNotEmpty($admin->password);
    }
}
