<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_default_administrator_can_sign_in(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->post('/login', ['as' => 'staff', 'login' => 'admin@gmail.com', 'password' => 'password'])->assertRedirect('/home');
        $this->assertTrue(auth('web')->user()->isAdmin());
    }

    public function test_production_gets_the_defaults_and_nobody_else(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        $this->artisan('db:seed', ['--force' => true])->assertSuccessful();
        $this->assertSame(['admin@gmail.com'], User::pluck('email')->all());
        $this->assertDatabaseCount('club_settings', 1);
        $this->assertDatabaseCount('levels', 5);
        foreach (['circles', 'students', 'reports', 'activities'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }

        $this->expectExceptionMessage('non-production');
        $this->artisan('db:seed', ['--class' => DemoSeeder::class, '--force' => true])->run();
    }

    public function test_seeding_again_does_not_bring_the_default_password_back(): void
    {
        $this->seed(DatabaseSeeder::class);
        User::sole()->update(['email' => 'director@example.com', 'password' => 'something-else']);
        $this->seed(DatabaseSeeder::class);
        $this->assertSame('director@example.com', User::sole()->email);
    }
}
