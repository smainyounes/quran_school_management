<?php

namespace Tests\Feature;

use App\Models\Circle;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    private Circle $circle;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->teacher = User::factory()->create());
        $this->circle = Circle::factory()->for($this->teacher, 'teacher')->create();
    }

    private function send(array $lines, array $more = [])
    {
        return $this->post('/attendance', ['circle' => $this->circle->id, 'date' => today()->format('Y-m-d'), 'version' => '', 'lines' => $lines, ...$more]);
    }

    public function test_a_teacher_records_the_day(): void
    {
        $student = Student::factory()->for($this->circle)->create(['hizb' => 5]);
        $this->get('/attendance')->assertOk()->assertSee($student->fullName());
        $this->send([$student->id => ['status' => 'late', 'hizb' => '6', 'surah' => 'يس 1-12']])->assertSessionHas('status');
        $this->assertDatabaseHas('attendances', ['student_id' => $student->id, 'status' => 'late', 'hizb' => 6, 'surah' => 'يس 1-12']);
        $this->assertSame(6, $student->fresh()->hizb);
        $this->assertDatabaseHas('activities', ['text' => 'تسجيل حضور '.$this->circle->name.'، '.today()->format('d/m/Y')]);
        $this->get('/attendance')->assertSee('هذا التقرير محفوظ')->assertSee('يس 1-12');
    }

    public function test_every_student_needs_a_status(): void
    {
        [$a, $b] = Student::factory(2)->for($this->circle)->create();
        $this->send([$a->id => ['status' => 'present', 'hizb' => 5], $b->id => ['hizb' => 5]])->assertSessionHas('problem');
        $this->send([$a->id => ['status' => 'present', 'hizb' => 5]])->assertSessionHas('problem');
        $this->send([$a->id => ['status' => 'present', 'hizb' => 99], $b->id => ['status' => 'absent', 'hizb' => 5]])->assertSessionHas('problem');
        $this->assertDatabaseCount('reports', 0);
    }

    public function test_a_student_who_joined_later_may_stay_out_of_an_old_report(): void
    {
        $a = Student::factory()->for($this->circle)->create();
        $this->send([$a->id => ['status' => 'present', 'hizb' => 5]]);
        $new = Student::factory()->for($this->circle)->create();
        $version = Report::sole()->updated_at->timestamp;
        $this->send([$a->id => ['status' => 'absent', 'hizb' => 5], $new->id => ['hizb' => 5]], ['version' => $version])->assertSessionHas('status');
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_a_report_changed_elsewhere_is_not_overwritten_unseen(): void
    {
        $a = Student::factory()->for($this->circle)->create();
        $this->send([$a->id => ['status' => 'present', 'hizb' => 5]])->assertSessionHas('status');
        $this->send([$a->id => ['status' => 'absent', 'hizb' => 5]])->assertSessionHas('problem');
        $this->assertDatabaseHas('attendances', ['status' => 'present']);
    }

    public function test_other_circles_strangers_and_future_days_are_refused(): void
    {
        $mine = Student::factory()->for($this->circle)->create();
        $other = Student::factory()->create();
        $line = ['status' => 'present', 'hizb' => 5];
        $this->send([$other->id => $line], ['circle' => $other->circle_id])->assertNotFound();
        $this->send([$mine->id => $line], ['date' => today()->addDay()->format('Y-m-d')])->assertSessionHasErrors('date');
        $this->send([$mine->id => $line, $other->id => $line])->assertSessionHas('status');
        $this->assertDatabaseMissing('attendances', ['student_id' => $other->id]);
        $this->get("/attendance?circle=$other->circle_id&date=2999-01-01")->assertOk()->assertSee($mine->fullName())->assertDontSee($other->fullName());
    }

    public function test_without_students_the_page_says_so(): void
    {
        $this->get('/attendance')->assertOk()->assertSee('لا توجد حلقات فيها طلاب');
    }
}
