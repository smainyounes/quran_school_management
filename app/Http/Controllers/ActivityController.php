<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    /** The latest activity. Opening it marks everything as seen. */
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $activities = Activity::visibleTo($user)->latest()->latest('id')->limit(15)->get();
        $unseen = Activity::unseenBy($user)->pluck('id');
        $user->update(['activities_seen_at' => now()]);

        return view('activities', compact('activities', 'unseen'));
    }
}
