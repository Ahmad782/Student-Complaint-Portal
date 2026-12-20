<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_admin_after_rejecting_a_short_password(): void
    {
        $this->artisan('portal:admin')
            ->expectsQuestion('Admin email', 'Boss@Example.com')
            ->expectsQuestion('Admin password (at least 8 characters)', 'short')
            ->expectsQuestion('Admin email', 'Boss@Example.com')
            ->expectsQuestion('Admin password (at least 8 characters)', 'long-enough')
            ->assertSuccessful();

        $admin = User::where('email', 'boss@example.com')->sole();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('long-enough', $admin->password));
    }

    public function test_if_missing_does_nothing_when_an_admin_exists(): void
    {
        User::factory()->create(['role' => 'admin']);

        $this->artisan('portal:admin --if-missing')->assertSuccessful();
        $this->assertSame(1, User::count());
    }
}
