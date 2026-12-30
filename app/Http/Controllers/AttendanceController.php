<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Models\Circle;
use App\Models\Report;
use App\Models\Student;
use App\Services\SaveAttendanceReport;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function edit(Request $request): View
    {
        $circles = $this->circles($request);
        if ($circles->isEmpty()) {
            return view('attendance.empty');
        }

        $circle = $circles->find($request->integer('circle')) ?? $circles->first();
        $date = $this->date($request->query('date'));
        $report = $circle->reports()->with('attendances')->where('held_on', $date->format('Y-m-d'))->first();
        $week = array_map(fn ($n) => CarbonImmutable::today()->subDays($n), range(6, 0));

        return view('attendance.edit', [
            'circles' => $circles,
            'circle' => $circle,
            'date' => $date,
            'report' => $report,
            'saved' => $report?->attendances->keyBy('student_id') ?? collect(),
            'week' => $week,
            'reported' => $circle->reports()->where('held_on', '>=', $week[0]->format('Y-m-d'))->get()->map(fn (Report $r) => $r->held_on->format('Y-m-d'))->all(),
        ]);
    }

    public function store(Request $request, SaveAttendanceReport $save): RedirectResponse
    {
        $circle = $this->circles($request)->find($request->integer('circle')) ?? abort(404);
        $request->validate(['date' => 'required|date_format:Y-m-d|after_or_equal:2000-01-01|before_or_equal:today']);
        $date = CarbonImmutable::parse($request->input('date'));
        $report = $circle->reports()->where('held_on', $date->format('Y-m-d'))->first();
        $page = redirect()->route('attendance', ['circle' => $circle->id, 'date' => $date->format('Y-m-d')]);

        // Someone else saved this report while it was open here: show it again instead of overwriting theirs unseen
        if ((string) $report?->updated_at?->timestamp !== (string) $request->input('version')) {
            return $page->withInput()->with('problem', 'عُدّل هذا التقرير من حساب آخر وهو مفتوح لديك. راجع اختياراتك ثم احفظ مرة أخرى.');
        }

        $rules = [];
        foreach ($circle->students as $student) {
            // A student who joined after a report was saved may be left out of it
            $rules["lines.$student->id.status"] = [$report ? 'nullable' : 'required', Rule::enum(AttendanceStatus::class)];
            $rules["lines.$student->id.hizb"] = 'required|integer|between:0,'.Student::MAX_HIZB;
            $rules["lines.$student->id.surah"] = 'nullable|string|max:120';
            $rules["lines.$student->id.remark"] = 'nullable|string|max:200';
        }
        $validator = validator($request->all(), $rules);
        if ($validator->fails()) {
            return $page->withInput()->with('problem', 'حدّد حالة كل الطلاب وتحقق من الأحزاب قبل الحفظ');
        }

        $save($circle, $date, array_filter($validator->validated()['lines'], fn ($line) => $line['status'] ?? null), $request->user());

        return $page->with('status', $request->user()->isAdmin() ? 'حُفظ التقرير' : 'وصل التقرير إلى الإدارة');
    }

    /** @return Collection<int, Circle> */
    private function circles(Request $request): Collection
    {
        return Circle::visibleTo($request->user())->whereHas('students')->with('students')->orderBy('id')->get();
    }

    /** The requested day, or today when it is missing, malformed or still to come. */
    private function date(mixed $value): CarbonImmutable
    {
        $valid = validator(['date' => $value], ['date' => 'required|date_format:Y-m-d|after_or_equal:2000-01-01|before_or_equal:today'])->passes();

        return $valid ? CarbonImmutable::parse($value) : CarbonImmutable::today();
    }
}
