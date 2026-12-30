<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

/** What a student sees of their own progress. */
class StudentSpaceController extends Controller
{
    public function __invoke(Request $request): View
    {
        $student = $request->user('student')->load('circle.teacher', 'level');

        return view('me', ['student' => $student, 'summary' => $student->attendanceSummary(), 'recent' => $student->recentAttendances(8)->reverse()]);
    }
}
