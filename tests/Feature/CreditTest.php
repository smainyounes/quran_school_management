<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreditTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_developer_is_credited_on_the_public_page_and_in_the_panel(): void
    {
        $link = 'href="https://smainyounes.github.io/portfolio"';
        $this->get('/')->assertSee($link, false)->assertSee('Smain Younes');
        $this->actingAs(User::factory()->create())->get('/dashboard')->assertSee($link, false);
        $this->flushSession();
        auth('web')->forgetUser();
        $this->actingAs(Student::factory()->create(), 'student')->get('/me')->assertSee($link, false);
    }
}
