<?php

namespace App\Http\Controllers;

use App\Models\Level;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LevelController extends Controller
{
    public function create(): View
    {
        return view('settings.level', ['level' => new Level]);
    }

    public function store(Request $request): RedirectResponse
    {
        Level::create($this->validated($request));

        return redirect()->route('settings.edit')->with('status', 'أُضيف المستوى');
    }

    public function edit(Level $level): View
    {
        return view('settings.level', ['level' => $level]);
    }

    public function update(Request $request, Level $level): RedirectResponse
    {
        $level->update($this->validated($request, $level));

        return redirect()->route('settings.edit')->with('status', 'تم تعديل المستوى');
    }

    public function destroy(Level $level): RedirectResponse
    {
        if ($level->students()->exists()) {
            return redirect()->route('settings.edit')->with('problem', 'هذا المستوى مستعمل لدى بعض الطلاب');
        }

        $level->delete();

        return redirect()->route('settings.edit')->with('status', 'تم حذف المستوى');
    }

    private function validated(Request $request, ?Level $level = null): array
    {
        return $request->validate(['name' => ['required', 'string', 'max:60', Rule::unique('levels')->ignore($level)]]);
    }
}
