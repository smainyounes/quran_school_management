<?php

namespace App\Http\Controllers;

use App\Models\ClubSetting;
use Illuminate\Http\JsonResponse;

/** Lets phones install the platform. It opens on the sign-in page, which sends on whoever is still signed in. */
class ManifestController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $icon = fn (string $file, int $size, string $purpose) => [
            'src' => asset("img/icons/$file.png"), 'sizes' => "{$size}x{$size}", 'type' => 'image/png', 'purpose' => $purpose,
        ];

        return response()->json([
            'id' => '/login',
            'name' => ClubSetting::current()->name,
            'short_name' => 'النادي القرآني',
            'lang' => 'ar',
            'dir' => 'rtl',
            'start_url' => route('login', absolute: false),
            'scope' => '/',
            'display' => 'standalone',
            'background_color' => '#e9efe6',
            'theme_color' => '#0a3a2f',
            'icons' => [$icon('icon-192', 192, 'any'), $icon('icon-512', 512, 'any'), $icon('maskable-512', 512, 'maskable')],
        ], headers: ['Content-Type' => 'application/manifest+json'], options: JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    }
}
