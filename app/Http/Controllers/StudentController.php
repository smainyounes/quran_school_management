<?php

namespace App\Http\Controllers;

use App\Http\Requests\StudentRequest;
use App\Models\Activity;
use App\Models\Circle;
use App\Models\Level;
use App\Models\Student;
use App\Support\TemporaryPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public const SORTS = ['new' => 'الأحدث تسجيلاً', 'name' => 'الاسم', 'most' => 'الأكثر حفظاً', 'least' => 'الأقل حفظاً'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $visible = Student::visibleTo($user);
        $students = (clone $visible)->with('circle', 'level')
            ->search($request->string('q'))
            ->when($request->integer('circle'), fn ($q, $id) => $q->where('circle_id', $id));

        match ($request->query('sort')) {
            'name' => $students->orderBy('search'),
            'most' => $students->orderByDesc('hizb'),
            'least' => $students->orderBy('hizb'),
            default => $students->orderByDesc('id'),
        };

        return view('students.index', [
            'students' => $students->orderBy('id')->paginate(15)->withQueryString(),
            'total' => (clone $visible)->count(),
            'average' => (int) round((clone $visible)->avg('hizb') ?? 0),
            'circles' => Circle::visibleTo($user)->orderBy('id')->pluck('name', 'id'),
            'sorts' => self::SORTS,
        ]);
    }

    public function show(Request $request, int $student): View
    {
        $student = Student::visibleTo($request->user())->with('circle.teacher', 'level')->findOrFail($student);

        return view('students.show', ['student' => $student, 'summary' => $student->attendanceSummary(), 'recent' => $student->recentAttendances(10)]);
    }

    public function create(): View
    {
        return $this->form(new Student(['registration_number' => Student::nextRegistrationNumber(), 'hizb' => 0]));
    }

    public function store(StudentRequest $request): RedirectResponse
    {
        $password = TemporaryPassword::make();
        $student = Student::create([...$request->validated(), 'password' => $password]);
        Activity::record('user-plus', 'إضافة طالب جديد: '.$student->fullName(), $student->circle_id);

        return redirect()->route('students.index')->with('status', 'تمت إضافة الطالب')
            ->with(TemporaryPassword::handover($student->fullName(), $student->registration_number, $password));
    }

    public function edit(Student $student): View
    {
        return $this->form($student);
    }

    public function update(StudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());

        return redirect()->route('students.index')->with('status', 'تم تحديث بيانات الطالب');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();

        return redirect()->route('students.index')->with('status', 'تم حذف الطالب');
    }

    public function password(Student $student): RedirectResponse
    {
        return redirect()->route('students.index')
            ->with(TemporaryPassword::handover($student->fullName(), $student->registration_number, TemporaryPassword::reset($student)));
    }

    private function form(Student $student): View
    {
        return view('students.form', ['student' => $student, 'circles' => Circle::where('is_test', $student->circle?->is_test ?? false)->orderBy('id')->pluck('name', 'id'), 'levels' => Level::orderBy('id')->pluck('name', 'id')]);
    }
}
