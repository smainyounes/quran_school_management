<?php

namespace App\Http\Controllers;

use App\Models\ClubSetting;
use Illuminate\View\View;

/** The privacy policy, in Arabic and in English. Google Play links to it. */
class PrivacyController extends Controller
{
    /** Change it whenever the text changes. */
    private const UPDATED = '01/01/2027';

    public function __invoke(string $language = 'ar'): View
    {
        return view("privacy.$language", ['club' => ClubSetting::current(), 'updated' => self::UPDATED]);
    }
}
