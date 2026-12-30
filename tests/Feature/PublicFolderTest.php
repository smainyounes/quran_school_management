<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class PublicFolderTest extends TestCase
{
    /** The web server answers for a real folder itself, so the page of that name would never open. */
    public function test_no_public_folder_hides_a_page(): void
    {
        $pages = collect(Route::getRoutes())->map(fn ($route) => explode('/', $route->uri())[0])->filter()->unique();
        $folders = array_map('basename', glob(public_path('*'), GLOB_ONLYDIR));
        $this->assertSame([], array_values(array_intersect($folders, $pages->all())));
    }
}
