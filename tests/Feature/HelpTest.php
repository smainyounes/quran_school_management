<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Support\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_role_reads_its_own_guide(): void
    {
        $people = ['admin' => User::factory()->admin()->create(), 'teacher' => User::factory()->create(), 'student' => Student::factory()->create()];
        foreach ($people as $role => $person) {
            $this->flushSession();
            auth('web')->forgetUser();
            $this->actingAs($person, $role === 'student' ? 'student' : 'web');
            $this->get('/help')->assertOk();
            $this->get('/help/print')->assertOk();
            foreach (Guide::for($role) as $id => $topic) {
                $this->get("/help/$id")->assertOk()->assertSee($topic['title']);
            }
        }
        $this->get('/help/settings')->assertNotFound();
        $this->get('/help/nothing')->assertNotFound();
    }

    public function test_every_step_has_its_number_on_both_pictures(): void
    {
        $pictures = Guide::pictures();
        foreach (['admin', 'teacher', 'student'] as $role) {
            foreach (Guide::for($role) as $topic) {
                foreach ($topic['parts'] as $part) {
                    foreach (['d', 'm'] as $size) {
                        $key = "{$part['shot']}-$role-$size";
                        $this->assertFileExists(public_path("img/help/$key.webp"));
                        $this->assertEqualsCanonicalizing(array_column($part['steps'], 0), array_keys($pictures[$key]['marks']), $key);
                    }
                }
            }
        }
    }
}
