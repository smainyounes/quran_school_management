<?php

namespace App\Services;

use App\Models\Activity;
use App\Models\Attendance;
use App\Models\Circle;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use Carbon\CarbonInterface;
use Illuminate\Support\Facades\DB;

class SaveAttendanceReport
{
    /**
     * Creates the day's report for a circle, or replaces the lines of an existing one.
     *
     * @param  array<int, array{status:string, hizb:int|string, surah?:?string, remark?:?string}>  $lines  keyed by student id
     */
    public function __invoke(Circle $circle, CarbonInterface $date, array $lines, User $author): Report
    {
        return DB::transaction(function () use ($circle, $date, $lines, $author) {
            $report = Report::updateOrCreate(
                ['circle_id' => $circle->id, 'held_on' => $date->format('Y-m-d')],
                ['user_id' => $author->id],
            );

            foreach ($lines as $studentId => $line) {
                Attendance::updateOrCreate(
                    ['report_id' => $report->id, 'student_id' => $studentId],
                    ['status' => $line['status'], 'hizb' => $line['hizb'], 'surah' => $line['surah'] ?? null, 'remark' => $line['remark'] ?? null],
                );
            }

            $report->touch();
            $this->updateProgress($lines, $date);
            Activity::record('calendar-check', "تسجيل حضور {$circle->name}، {$date->format('d/m/Y')}", $circle->id);

            return $report;
        });
    }

    /** A student's current hizb follows their latest session: correcting an old report must not rewind it. */
    private function updateProgress(array $lines, CarbonInterface $date): void
    {
        $seenLater = Attendance::whereIn('student_id', array_keys($lines))
            ->whereHas('report', fn ($q) => $q->where('held_on', '>', $date->format('Y-m-d')))
            ->pluck('student_id')->flip();

        foreach ($lines as $studentId => $line) {
            if (! isset($seenLater[$studentId])) {
                Student::whereKey($studentId)->update(['hizb' => $line['hizb']]);
            }
        }
    }
}
