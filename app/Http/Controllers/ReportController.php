<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Models\Circle;
use App\Models\Report;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    private const DATES = 10;

    public function index(Request $request): View
    {
        $user = $request->user();
        $circles = Circle::visibleTo($user)->with('teacher')->orderBy('id')->get();
        $page = max(1, $request->integer('page', 1));
        $dates = Report::visibleTo($user)->toBase()->distinct()->orderByDesc('held_on')
            ->skip(($page - 1) * self::DATES)->take(self::DATES + 1)->pluck('held_on');
        $older = $dates->count() > self::DATES;
        $dates = $dates->take(self::DATES)->reverse()->values();
        if ($dates->isEmpty()) {
            return view('reports.empty', ['first' => $page === 1]);
        }

        $cells = $this->withCounts(Report::visibleTo($user))->whereIn('held_on', $dates)->get()
            ->keyBy(fn (Report $r) => $r->circle_id.'|'.$r->held_on->format('Y-m-d'));

        $date = $dates->contains($request->query('date')) ? $request->query('date') : $dates->last();
        $circle = $circles->find($request->integer('circle'))
            ?? $circles->first(fn (Circle $c) => $cells->has("$c->id|$date"));
        $report = $cells->get("$circle->id|$date")?->load('attendances.student', 'author');

        return view('reports.index', [
            'circles' => $circles, 'dates' => $dates->map(fn ($d) => CarbonImmutable::parse($d)), 'cells' => $cells,
            'circle' => $circle, 'date' => CarbonImmutable::parse($date), 'report' => $report, 'page' => $page, 'older' => $older,
            // Who needs attention comes first
            'lines' => $report?->attendances->sortBy(fn ($a) => array_search($a->status, [AttendanceStatus::Absent, AttendanceStatus::Late, AttendanceStatus::Present]))->values() ?? collect(),
        ]);
    }

    /** One circle, or every circle of the day when none is given. */
    public function print(Request $request): View
    {
        $request->validate(['date' => 'required|date_format:Y-m-d', 'circle' => 'nullable|integer']);
        $reports = $this->withCounts(Report::visibleTo($request->user()))->with('circle.teacher', 'attendances.student')
            ->where('held_on', $request->query('date'))
            ->when($request->query('circle'), fn ($q, $id) => $q->where('circle_id', $id))
            ->orderBy('circle_id')->get();
        abort_if($reports->isEmpty(), 404);

        return view('reports.print', ['reports' => $reports, 'date' => $reports[0]->held_on]);
    }

    private function withCounts(Builder $query): Builder
    {
        return $query->withCount(['attendances as total', 'attendances as came' => fn ($q) => $q->where('status', '!=', AttendanceStatus::Absent)]);
    }
}
