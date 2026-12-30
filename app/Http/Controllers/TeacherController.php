<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Activity;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Teachers and their circles. Role, suspension and deletion belong to UserController. */
class TeacherController extends Controller
{
    public function index(): View
    {
        return view('teachers.index', ['teachers' => User::teachers()->with('circles.students', 'circles.latestReport.attendances')->orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('teachers.form', ['teacher' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $password = TemporaryPassword::make();
        $teacher = User::create([...$this->validated($request), 'role' => Role::Teacher, 'password' => $password]);
        Activity::record('user', "إضافة معلم جديد: $teacher->name");

        return redirect()->route('teachers.index')->with('status', 'تمت إضافة المعلم')
            ->with(TemporaryPassword::handover($teacher->name, $teacher->email, $password));
    }

    public function edit(User $teacher): View
    {
        abort_if($teacher->isAdmin(), 404);

        return view('teachers.form', ['teacher' => $teacher]);
    }

    public function update(Request $request, User $teacher): RedirectResponse
    {
        abort_if($teacher->isAdmin(), 404);
        $teacher->update($this->validated($request, $teacher));

        return redirect()->route('teachers.index')->with('status', 'تم تحديث بيانات المعلم');
    }

    private function validated(Request $request, ?User $teacher = null): array
    {
        // Stored in lower case, so compared that way
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        return $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($teacher)],
            'phone' => 'nullable|string|max:30',
            'specialty' => 'nullable|string|max:80',
        ]);
    }
}
