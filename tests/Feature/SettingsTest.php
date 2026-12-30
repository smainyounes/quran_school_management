<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ClubSetting;
use App\Models\Level;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_administration_edits_the_club_details(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/settings')->assertOk()->assertSee('لم تُضف بعد: الهاتف');
        $this->put('/settings', ['name' => 'نادي النور', 'school_year' => '2026/2027', 'phone' => '0550 11 22 33'])->assertSessionHasNoErrors();
        $this->put('/settings', ['name' => 'نادي النور', 'school_year' => '2026/2027', 'phone' => '0550 11 22 33', 'hours' => 'مساءً'])->assertSessionHasNoErrors();
        $this->assertSame('مساءً', ClubSetting::sole()->hours);
        $this->get('/settings')->assertSee('نادي النور')->assertDontSee('لم تُضف بعد: الهاتف');
        $this->put('/settings', ['name' => 'x', 'school_year' => 'x', 'facebook' => 'javascript:alert(1)'])->assertSessionHasErrors('facebook');
    }

    public function test_levels(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $student = Student::factory()->create();
        $this->post('/levels', ['name' => 'المستوى 9'])->assertRedirect('/settings');
        $this->post('/levels', ['name' => 'المستوى 9'])->assertSessionHasErrors('name');
        $level = Level::firstWhere('name', 'المستوى 9');
        $this->put("/levels/$level->id", ['name' => 'متقدم'])->assertSessionHasNoErrors();
        $this->delete("/levels/$level->id")->assertSessionHas('status');
        $this->delete("/levels/$student->level_id")->assertSessionHas('problem');
    }

    public function test_teachers_cannot_reach_the_settings(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/settings')->assertForbidden();
        $this->put('/settings', [])->assertForbidden();
        $this->post('/levels', ['name' => 'x'])->assertForbidden();
    }

    public function test_a_student_sees_their_own_progress_only(): void
    {
        [$me, $other] = Student::factory(2)->create(['hizb' => 12]);
        foreach ([[$me, 'يس 1-12'], [$other, 'الملك 1-9']] as [$student, $surah]) {
            $report = Report::create(['circle_id' => $student->circle_id, 'held_on' => today()->subDay()]);
            Attendance::create(['report_id' => $report->id, 'student_id' => $student->id, 'status' => 'present', 'hizb' => 12, 'surah' => $surah]);
        }
        $this->actingAs($me, 'student')->get('/me')->assertOk()->assertSee('12 حزباً')->assertSee('يس 1-12')->assertDontSee('الملك 1-9');
        foreach (['/dashboard', '/students', "/students/$other->id", '/attendance', '/reports', '/settings', '/activities'] as $url) {
            $this->get($url)->assertRedirect();
        }
    }

    public function test_a_new_student_sees_a_welcome(): void
    {
        $this->actingAs(Student::factory()->create(['hizb' => 0]), 'student')->get('/me')->assertOk()->assertSee('لا حصص مسجلة بعد')->assertSee('الحزب 1');
    }
}
