<?php

namespace App\Http\Controllers;

use App\Support\Guide;
use App\Support\Navigation;
use Illuminate\View\View;

class HelpController extends Controller
{
    public function show(?string $topic = null): View
    {
        $topics = Guide::for(Navigation::role());
        if ($topic === null) {
            return view('help.index', compact('topics'));
        }

        abort_unless(isset($topics[$topic]), 404);
        $ids = array_keys($topics);
        $next = $ids[array_search($topic, $ids) + 1] ?? null;

        return view('help.topic', ['topic' => $topics[$topic], 'next' => $next, 'nextTopic' => $topics[$next] ?? null]);
    }

    public function print(): View
    {
        return view('help.print', ['topics' => Guide::for(Navigation::role())]);
    }
}
