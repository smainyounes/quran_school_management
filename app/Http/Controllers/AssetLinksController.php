<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

/** Proves to Android that the app on Google Play and this site belong together. Set in .env. */
class AssetLinksController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $package = config('services.android.package');
        $fingerprints = array_values(array_filter(array_map(fn ($f) => strtoupper(trim($f)), explode(',', (string) config('services.android.fingerprints')))));

        return response()->json($package && $fingerprints ? [[
            'relation' => ['delegate_permission/common.handle_all_urls'],
            'target' => ['namespace' => 'android_app', 'package_name' => $package, 'sha256_cert_fingerprints' => $fingerprints],
        ]] : []);
    }
}
