<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/** Changing one's own password, staff and students alike. */
class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('auth.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate(['current' => 'required|string', 'password' => 'required|string|min:8|max:255|confirmed']);

        if (! Hash::check($data['current'], $request->user()->password)) {
            throw ValidationException::withMessages(['current' => __('auth.password')]);
        }

        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('home')->with('status', 'تغيّرت كلمة المرور');
    }
}
