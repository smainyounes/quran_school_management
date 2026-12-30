<?php

namespace App\Http\Controllers;

use App\Models\ClubSetting;
use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /** Details the public page would like to show, and hides while they are empty. */
    private const PUBLIC_DETAILS = ['phone' => 'الهاتف', 'address' => 'العنوان', 'hours' => 'أوقات الحلقات', 'email' => 'البريد الإلكتروني', 'sheikh' => 'نبذة عن الشيخ'];

    public function edit(): View
    {
        $club = ClubSetting::current();

        return view('settings.edit', [
            'club' => $club,
            'levels' => Level::withCount('students')->orderBy('id')->get(),
            'missing' => array_filter(self::PUBLIC_DETAILS, fn ($key) => blank($club->$key), ARRAY_FILTER_USE_KEY),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        ClubSetting::current()->fill($request->validate([
            'name' => 'required|string|max:120',
            'parent' => 'nullable|string|max:120',
            'town' => 'nullable|string|max:80',
            'school_year' => 'required|string|max:20',
            'phone' => 'nullable|string|max:30',
            'whatsapp' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:200',
            'hours' => 'nullable|string|max:200',
            'facebook' => 'nullable|url:http,https|max:255',
            'sheikh' => 'nullable|string|max:2000',
        ]))->save();

        return redirect()->route('settings.edit')->with('status', 'حُفظت الإعدادات');
    }
}
