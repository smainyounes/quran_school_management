<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_sign_in_with_their_email(): void
    {
        $user = User::factory()->create();
        $this->get('/login')->assertOk()->assertSee('البريد الإلكتروني');
        $this->post('/login', ['as' => 'staff', 'login' => $user->email, 'password' => 'password'])->assertRedirect('/home');
        $this->assertAuthenticatedAs($user, 'web');
        $this->get('/home')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertOk();
        $this->get('/me')->assertRedirect();
    }

    public function test_students_sign_in_with_their_registration_number(): void
    {
        $student = Student::factory()->create();
        $this->get('/login?as=student')->assertSee('رقم التسجيل');
        $this->post('/login', ['as' => 'student', 'login' => $student->registration_number, 'password' => 'password']);
        $this->assertAuthenticatedAs($student, 'student');
        $this->get('/home')->assertRedirect('/me');
        $this->get('/me')->assertOk();
        $this->get('/dashboard')->assertRedirect();
    }

    public function test_wrong_details_are_refused_and_then_blocked(): void
    {
        $user = User::factory()->create();
        $attempt = fn ($password) => $this->post('/login', ['as' => 'staff', 'login' => $user->email, 'password' => $password]);
        for ($i = 0; $i < 5; $i++) {
            $attempt('wrong')->assertSessionHasErrors(['login' => __('auth.failed')]);
        }
        $attempt('password')->assertSessionHasErrors('login');
        $this->assertGuest('web');
    }

    public function test_a_suspended_account_cannot_sign_in_or_stay_in(): void
    {
        $user = User::factory()->create(['active' => false]);
        $this->post('/login', ['as' => 'staff', 'login' => $user->email, 'password' => 'password'])->assertSessionHasErrors(['login' => __('auth.suspended')]);
        $this->assertGuest('web');

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest('web');
    }

    public function test_guests_are_sent_to_the_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/me')->assertRedirect('/login');
    }

    public function test_changing_ones_password_needs_the_current_one(): void
    {
        $student = Student::factory()->create();
        $this->actingAs($student, 'student');
        $new = ['password' => 'new-password', 'password_confirmation' => 'new-password'];
        $this->put('/password', ['current' => 'nope', ...$new])->assertSessionHasErrors('current');
        $this->put('/password', ['current' => 'password', ...$new])->assertRedirect('/home');
        $this->assertTrue(password_verify('new-password', $student->fresh()->password));
    }

    public function test_signing_out(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/login');
        $this->assertGuest('web');
    }
}
