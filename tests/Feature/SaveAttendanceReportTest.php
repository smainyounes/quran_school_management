<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Circle;
use App\Models\Report;
use App\Models\Student;
use App\Services\SaveAttendanceReport;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SaveAttendanceReportTest extends TestCase
{
    use RefreshDatabase;

    private function save(Circle $circle, string $day, Student $student, int $hizb, string $status = 'present'): Report
    {
        return app(SaveAttendanceReport::class)($circle, now()->modify($day), [$student->id => ['status' => $status, 'hizb' => $hizb]], $circle->teacher);
    }

    public function test_saving_twice_replaces_the_report_of_the_day(): void
    {
        $student = Student::factory()->create(['hizb' => 5]);
        $this->save($student->circle, 'today', $student, 6);
        $this->save($student->circle, 'today', $student, 7, 'late');

        $this->assertSame(1, Report::count());
        $this->assertSame(1, Attendance::count());
        $this->assertSame('late', Attendance::first()->status->value);
        $this->assertSame(7, $student->fresh()->hizb);
    }

    public function test_correcting_an_old_report_does_not_rewind_progress(): void
    {
        $student = Student::factory()->create(['hizb' => 5]);
        $this->save($student->circle, 'today', $student, 9);
        $this->save($student->circle, '-3 days', $student, 6);

        $this->assertSame(9, $student->fresh()->hizb);
    }

    public function test_the_summary_counts_lateness_as_attendance(): void
    {
        $student = Student::factory()->create();
        foreach (['-1 day' => 'present', '-2 days' => 'late', '-3 days' => 'absent', '-4 days' => 'present'] as $day => $status) {
            $this->save($student->circle, $day, $student, 5, $status);
        }

        $this->assertSame(['total' => 4, 'present' => 2, 'late' => 1, 'absent' => 1, 'rate' => 75], $student->attendanceSummary());
        $this->assertSame('present', $student->recentAttendances(2)->last()->status->value);
    }

    public function test_the_demo_data_loads(): void
    {
        $this->seed(DemoSeeder::class);
        $this->assertSame(142, Student::count());
        $this->assertSame(50, Report::count());
        $this->assertSame(1420, Attendance::count());
    }
}
