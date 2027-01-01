<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Circle;
use App\Models\Report;
use App\Models\Student;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $circles = Circle::visibleTo($user)->with('teacher', 'students')->orderBy('id')->get();
        $last = Report::visibleTo($user)->max('held_on');
        $statuses = $last
            ? Attendance::whereIn('report_id', Report::visibleTo($user)->where('held_on', $last)->select('id'))->pluck('status', 'student_id')->all()
            : [];
        $counts = collect($statuses)->countBy(fn (AttendanceStatus $s) => $s->value);
        $reportedToday = Report::visibleTo($user)->where('held_on', today()->format('Y-m-d'))->pluck('circle_id');
        $hizbs = $circles->flatMap->students->pluck('hizb');

        return view('dashboard', [
            'circles' => $circles,
            'last' => $last ? CarbonImmutable::parse($last) : null,
            'statuses' => $statuses,
            'counts' => $counts,
            'waiting' => $circles->filter(fn (Circle $c) => $c->students->isNotEmpty() && ! $reportedToday->contains($c->id))->values(),
            'spread' => array_map(fn ($i) => $hizbs->filter(fn ($h) => $h > $i * 10 && $h <= $i * 10 + 10)->count(), range(0, 5)),
            'care' => $this->needingCare($user),
            'deletions' => $user->isAdmin() ? $this->deletionRequests() : collect(),
        ]);
    }

    /** Accounts whose owners asked for deletion, the oldest request first. */
    private function deletionRequests(): Collection
    {
        $asked = fn (string $model) => $model::whereNotNull('deletion_requested_at')->get()->toBase();

        return $asked(Student::class)->concat($asked(User::class))->sortBy('deletion_requested_at')->values();
    }

    /** Students absent twice or more in their last ten sessions, the most absent first. */
    private function needingCare(User $user): Collection
    {
        return Student::visibleTo($user)
            ->whereHas('attendances', fn ($q) => $q->where('status', AttendanceStatus::Absent), '>=', 2)
            ->with(['circle', 'attendances' => fn ($q) => $q->orderByDesc(Report::select('held_on')->whereColumn('reports.id', 'attendances.report_id'))->limit(10)])
            ->get()
            ->map(fn (Student $student) => (object) [
                'student' => $student,
                'statuses' => $student->attendances->pluck('status')->reverse()->values(),
                'absences' => $student->attendances->where('status', AttendanceStatus::Absent)->count(),
            ])
            ->where('absences', '>=', 2)->sortByDesc('absences')->take(6)->values();
    }
}
