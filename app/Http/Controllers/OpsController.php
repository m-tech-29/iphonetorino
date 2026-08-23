<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class OpsController extends Controller
{
    /**
     * Lancia migrate --force + seed del cluster vetrino fotocamera.
     * Protetto da token in header X-Ops-Token (config: app.ops_token / env OPS_TOKEN).
     * Pensato per essere chiamato una sola volta dopo ogni deploy.
     */
    public function vetrinoReseed(Request $request): JsonResponse
    {
        $expected = config('app.ops_token');

        // Endpoint disabilitato se il token non è configurato nel .env
        if (! is_string($expected) || $expected === '') {
            return response()->json(['error' => 'Endpoint non configurato.'], 403);
        }

        $provided = $request->header('X-Ops-Token', '');

        if (! is_string($provided) || ! hash_equals($expected, $provided)) {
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
