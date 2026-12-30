<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_administrator(): void
    {
        $this->artisan('club:admin', ['--name' => 'Admin', '--email' => 'a@example.com'])
            ->expectsQuestion('Password (8 characters or more)', 'long-enough')->assertSuccessful();

        $this->assertTrue(User::firstOrFail()->isAdmin());
    }

    public function test_it_refuses_a_short_password(): void
    {
        $this->artisan('club:admin', ['--name' => 'Admin', '--email' => 'a@example.com'])
            ->expectsQuestion('Password (8 characters or more)', 'short')->assertFailed();

        $this->assertSame(0, User::count());
    }
}
