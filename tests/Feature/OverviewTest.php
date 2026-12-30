<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\Circle;
use App\Models\Student;
use App\Models\User;
use App\Services\SaveAttendanceReport;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OverviewTest extends TestCase
{
    use RefreshDatabase;

    private function report(Circle $circle, int $daysAgo, string $status): void
    {
        $lines = $circle->students()->pluck('id')->mapWithKeys(fn ($id) => [$id => ['status' => $status, 'hizb' => 5, 'surah' => "سورة $daysAgo"]])->all();
        app(SaveAttendanceReport::class)($circle, CarbonImmutable::today()->subDays($daysAgo), $lines, $circle->teacher);
    }

    private function circle(string $name, string $student): Circle
    {
        return Student::factory()->for(Circle::factory()->create(['name' => $name]))->create(['first_name' => $student])->circle;
    }

    public function test_the_dashboard_of_an_empty_club_and_of_a_busy_one(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get('/dashboard')->assertOk()->assertSee('لم تُسجَّل أي حصة بعد')->assertSee('لا توجد حلقات بعد');
        $this->get('/reports')->assertOk()->assertSee('لم يصل أي تقرير بعد');

        $circle = $this->circle('حلقة أ', 'Often');
        $calm = $this->circle('حلقة ب', 'Steady');
        foreach ([3, 2, 0] as $day) {
            $this->report($circle, $day, $day ? 'absent' : 'present');
            $this->report($calm, $day, 'present');
        }
        $this->get('/dashboard')->assertSee('حصة اليوم')->assertSee('اكتمل تسجيل حضور اليوم')
            ->assertViewHas('care', fn ($care) => $care->count() === 1 && $care[0]->student->first_name === 'Often' && $care[0]->absences === 2);
    }

    public function test_only_the_last_ten_sessions_count_as_recent_absence(): void
    {
        $circle = $this->circle('حلقة أ', 'Better');
        foreach (range(14, 1) as $day) {
            $this->report($circle, $day, $day > 11 ? 'absent' : 'present');
        }
        $this->actingAs($circle->teacher)->get('/dashboard')->assertViewHas('care', fn ($care) => $care->isEmpty());
        $this->get('/reports')->assertSee('حصص أقدم');
        $this->get('/reports?page=2')->assertOk()->assertSee('حصص أحدث')->assertSee('سورة 11');
        $this->get('/reports?page=9')->assertOk();
    }

    public function test_teachers_read_and_print_only_their_reports(): void
    {
        $mine = $this->circle('حلقة أ', 'Mine');
        $other = $this->circle('حلقة ب', 'Other');
        $this->report($mine, 1, 'late');
        $this->report($other, 1, 'present');
        $date = today()->subDay()->format('Y-m-d');
        $this->actingAs($mine->teacher);
        $this->get('/reports')->assertSee('Mine')->assertDontSee('Other');
        $this->get("/reports?circle=$other->id&date=$date")->assertDontSee('Other');
        $this->get("/reports/print?date=$date")->assertSee('Mine')->assertDontSee('Other');
        $this->get("/reports/print?date=$date&circle=$other->id")->assertNotFound();
        $this->get('/dashboard')->assertDontSee('حلقة ب');
    }

    public function test_the_bell_shows_new_activity_once(): void
    {
        $admin = User::factory()->admin()->create();
        $circle = $this->circle('حلقة أ', 'x');
        $this->actingAs($admin);
        $this->travel(-1)->minutes();
        Activity::record('user', 'قديم');
        Activity::query()->update(['user_id' => $circle->teacher_id, 'circle_id' => $circle->id]);
        $this->travelBack();
        $this->get('/dashboard')->assertSee('يوجد جديد');
        $this->get('/activities', ['X-Drawer' => '1'])->assertSee('قديم')->assertSee('title="جديد"', false);
        $this->get('/dashboard')->assertDontSee('يوجد جديد');
    }
}
