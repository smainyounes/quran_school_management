<?php

namespace App\Http\Controllers;

use App\Models\ClubSetting;
use Illuminate\View\View;

/** The club's public page. */
class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('landing', ['club' => ClubSetting::current()]);
    }
}
