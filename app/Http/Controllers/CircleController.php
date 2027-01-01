<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Circle;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CircleController extends Controller
{
    public function index(): View
    {
        return view('circles.index', ['circles' => Circle::where('is_test', false)->with('teacher', 'students', 'latestReport.attendances')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return $this->form(new Circle);
    }

    public function store(Request $request): RedirectResponse
    {
        $circle = Circle::create($this->validated($request));
        Activity::record('circle-dashed', "إضافة حلقة جديدة: $circle->name", $circle->id);

        return redirect()->route('circles.index')->with('status', 'تمت إضافة الحلقة');
    }

    public function edit(Circle $circle): View
    {
        return $this->form($circle);
    }

    public function update(Request $request, Circle $circle): RedirectResponse
    {
        $circle->update($this->validated($request, $circle));

        return redirect()->route('circles.index')->with('status', 'تم تحديث الحلقة');
    }

    public function destroy(Circle $circle): RedirectResponse
    {
        if ($n = $circle->students()->count()) {
            return redirect()->route('circles.index')->with('problem', "انقل طلاب هذه الحلقة ($n) إلى حلقة أخرى قبل حذفها");
        }

        $circle->delete();

        return redirect()->route('circles.index')->with('status', 'تم حذف الحلقة');
    }

    private function validated(Request $request, ?Circle $circle = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80', Rule::unique('circles')->ignore($circle)],
            'teacher_id' => ['nullable', Rule::exists('users', 'id')->where('role', 'teacher')],
        ]);
    }

    private function form(Circle $circle): View
    {
        return view('circles.form', ['circle' => $circle, 'teachers' => User::teachers()->orderBy('id')->pluck('name', 'id')]);
    }
}
