<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InstallTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_installed_app_opens_on_the_sign_in_page(): void
    {
        $manifest = $this->get('/manifest.webmanifest')->assertOk()->assertHeader('Content-Type', 'application/manifest+json')
            ->assertCookieMissing(config('session.cookie'))->assertJson(['start_url' => '/login', 'display' => 'standalone'])->json();
        foreach ($manifest['icons'] as $icon) {
            [$width] = getimagesize(public_path(parse_url($icon['src'], PHP_URL_PATH)));
            $this->assertSame($icon['sizes'], "{$width}x{$width}");
        }
        $this->get('/login')->assertOk()->assertSee('rel="manifest"', false);
        $this->actingAs(Student::factory()->create(), 'student')->get('/login')->assertRedirect('/home');
    }

    public function test_only_signed_in_people_are_offered_to_install(): void
    {
        $this->get('/')->assertDontSee('data-install-open')->assertDontSee('tpl-install')->assertDontSee('rel="manifest"', false);
        $this->get('/login')->assertSee('data-install-open')->assertDontSee('data-auto');
        foreach ([[User::factory()->admin()->create(), 'web', '/dashboard'], [User::factory()->create(), 'web', '/dashboard'], [Student::factory()->create(), 'student', '/me']] as [$person, $guard, $page]) {
            $this->flushSession();
            auth('web')->forgetUser();
            $this->actingAs($person, $guard)->get($page)->assertOk()->assertSee('data-install-open')->assertSee('data-auto');
        }
    }
}
