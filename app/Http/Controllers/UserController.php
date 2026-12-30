<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\User;
use App\Support\TemporaryPassword;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Staff accounts. */
class UserController extends Controller
{
    public function index(): View
    {
        return view('users.index', ['users' => User::orderBy('id')->get()]);
    }

    public function create(): View
    {
        return view('users.form', ['user' => new User]);
    }

    public function store(Request $request): RedirectResponse
    {
        $password = TemporaryPassword::make();
        $user = User::create([...$this->validated($request), 'password' => $password]);

        return redirect()->route('users.index')->with('status', 'تمت إضافة الحساب')
            ->with(TemporaryPassword::handover($user->name, $user->email, $password));
    }

    public function edit(User $user): View
    {
        return view('users.form', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validated($request, $user);

        if ($data['role'] !== Role::Admin->value && $user->isLastAdmin()) {
            throw ValidationException::withMessages(['role' => 'يجب أن يبقى مدير واحد على الأقل.']);
        }
        if (! $data['active'] && ($user->is($request->user()) || $user->isLastAdmin())) {
            throw ValidationException::withMessages(['active' => 'لا يمكن إيقاف هذا الحساب.']);
        }

        $user->update($data);
        if ($user->isAdmin()) {
            $user->circles()->update(['teacher_id' => null]);
        }

        return redirect()->route($request->user()->fresh()->isAdmin() ? 'users.index' : 'home')->with('status', 'تم تحديث الحساب');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user()) || $user->isLastAdmin()) {
            return back()->with('problem', 'لا يمكن حذف هذا الحساب');
        }

        $user->delete();

        return back()->with('status', 'تم حذف الحساب');
    }

    public function password(User $user): RedirectResponse
    {
        return back()->with(TemporaryPassword::handover($user->name, $user->email, TemporaryPassword::reset($user)));
    }

    private function validated(Request $request, ?User $user = null): array
    {
        // Stored in lower case, so compared that way
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);

        return $request->validate([
            'name' => 'required|string|max:120',
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user)],
            'role' => ['required', Rule::enum(Role::class)],
            'active' => 'required|boolean',
        ]);
    }
}
