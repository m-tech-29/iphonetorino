<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class OpsController extends Controller
{
    /**
     * Token di accesso all'endpoint ops (hardcoded).
     * Header richiesto: X-Ops-Token
     */
    private const OPS_TOKEN = '77c9c70ad22e5b40eae6aed1499e5c8cc7769df5c368d119';

    /**
     * Lancia migrate --force + seed del cluster vetrino fotocamera.
     * Protetto da token in header X-Ops-Token.
     * Pensato per essere chiamato una sola volta dopo ogni deploy.
     */
    public function vetrinoReseed(Request $request): JsonResponse
    {
        $provided = $request->header('X-Ops-Token', '');

        if (! is_string($provided) || ! hash_equals(self::OPS_TOKEN, $provided)) {
            return response()->json(['error' => 'Token non valido.'], 403);
        }

        Artisan::call('migrate', ['--force' => true]);
        $migrateOutput = Artisan::output();

        Artisan::call('db:seed', ['--class' => 'CameraLensModelSeeder', '--force' => true]);
        $seedOutput = Artisan::output();

        $count = \App\Models\CameraLensModel::count();

        return response()->json([
            'ok' => true,
            'migrate' => trim($migrateOutput),
            'seed' => trim($seedOutput),
            'camera_lens_models' => $count,
        ]);
    }
}
