<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CmsChallengeController;
use App\Http\Controllers\Api\GameController;
use App\Http\Controllers\Api\LeadershipController;
use App\Http\Controllers\Api\SupremeManagerController;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| LOG TRF – Segurança em Jogo (API v1 + PWA SPA Routes)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->group(function (): void {
    // Health endpoint for Google Cloud Run Startup/Liveness probes & Hostinger monitoring
    Route::get('/health', function (): JsonResponse {
        $dbStatus = 'connected';
        try {
            DB::select('SELECT 1');
        } catch (\Throwable) {
            $dbStatus = 'error';
        }

        return response()->json([
            'status' => $dbStatus === 'connected' ? 'ok' : 'degraded',
            'app' => config('app.name'),
            'db' => $dbStatus,
            'php' => PHP_VERSION,
        ], $dbStatus === 'connected' ? 200 : 503);
    });

    Route::get('/meta/onboarding', [AuthController::class, 'onboardingMeta']);
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/register', [AuthController::class, 'register']);
    Route::get('/auth/me', [AuthController::class, 'me']);

    Route::middleware('auth')->group(function (): void {
        Route::post('/auth/logout', [AuthController::class, 'logout']);
        Route::post('/auth/tutorial/complete', [AuthController::class, 'completeTutorial']);

        // Driver Gameplay (10+ Dynamic Modules × 7+ Levels + Sustainability Field)
        Route::prefix('game')->group(function (): void {
            Route::get('/home', [GameController::class, 'home']);
            Route::get('/challenges', [GameController::class, 'challenges']);
            Route::get('/challenges/{challenge}', [GameController::class, 'showChallenge']);
            Route::post('/challenges/{challenge}/attempt', [GameController::class, 'submitAttempt']);
            Route::post('/stages/{stageNumber}/complete', [GameController::class, 'completeStage']);
            Route::post('/sync-offline', [GameController::class, 'syncOfflineBatch']);
            Route::get('/memory-queue', [GameController::class, 'memoryQueue']);
            Route::get('/missions-ranking', [GameController::class, 'missionsAndRanking']);
        });

        // Manager-Only BI & 30-Day Pilot Indicators (Blocked 403 for Drivers!)
        Route::prefix('leadership')->group(function (): void {
            Route::get('/dashboard', [LeadershipController::class, 'dashboard']);
            Route::post('/dds-alerts/{alert}/acknowledge', [LeadershipController::class, 'acknowledgeAlert']);
            Route::get('/collaborators/{user}/history', [LeadershipController::class, 'collaboratorHistory']);
            Route::get('/export/csv', [LeadershipController::class, 'exportCsv']);
        });

        // Manager-Only CMS Configurator (Modules, Stages, Questions, Answers, Campaigns)
        Route::prefix('cms')->group(function (): void {
            Route::get('/challenges', [CmsChallengeController::class, 'index']);
            Route::post('/modules', [CmsChallengeController::class, 'storeModule']);
            Route::post('/challenges', [CmsChallengeController::class, 'store']);
            Route::put('/challenges/{challenge}', [CmsChallengeController::class, 'update']);
            Route::post('/challenges/{challenge}/feature', [CmsChallengeController::class, 'toggleFeatured']);
            Route::post('/campaigns', [CmsChallengeController::class, 'storeCampaign']);
        });

        // Supreme Manager Governance (Approve/Revoke Manager CTRs!)
        Route::prefix('supreme')->group(function (): void {
            Route::get('/ctrs', [SupremeManagerController::class, 'listCtrs']);
            Route::post('/ctrs/{user}/role', [SupremeManagerController::class, 'updateCtrRole']);
        });
    });
});

Route::view('/{any?}', 'app')->where('any', '^(?!api|up).*$');
