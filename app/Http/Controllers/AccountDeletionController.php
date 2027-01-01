<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Anyone may ask for their account to be deleted. The administration carries it out,
 * so a child cannot erase years of records with one tap.
 */
class AccountDeletionController extends Controller
{
    public function show(Request $request): View
    {
        return view('auth.deletion', ['person' => $request->user()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $person = $request->user();
        $request->validate(['password' => 'required|string']);
        if (! Hash::check($request->input('password'), $person->password)) {
            throw ValidationException::withMessages(['password' => __('auth.password')]);
        }
        if ($person instanceof User && $person->isLastAdmin()) {
            throw ValidationException::withMessages(['password' => 'أنت المدير الوحيد. أنشئ حساب مدير آخر أولاً.']);
        }

        if (! $person->deletion_requested_at) {
            $person->forceFill(['deletion_requested_at' => now()])->save();
            Activity::record('trash', 'طلب حذف حساب: '.($person instanceof Student ? $person->fullName() : $person->name));
        }

        return redirect()->route('home')->with('status', 'وصل طلبك إلى الإدارة');
    }

    public function cancel(Request $request): RedirectResponse
    {
        $request->user()->forceFill(['deletion_requested_at' => null])->save();

        return redirect()->route('home')->with('status', 'أُلغي طلب الحذف');
    }

    /** The administration keeps the account, after speaking with its owner. */
    public function dismiss(string $type, int $id): RedirectResponse
    {
        $person = $type === 'student' ? Student::findOrFail($id) : User::findOrFail($id);
        $person->forceFill(['deletion_requested_at' => null])->save();

        return redirect()->route('dashboard')->with('status', 'بقي الحساب وأُغلق الطلب');
    }
}
