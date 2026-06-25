<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\TagController;
use App\Http\Controllers\Api\WorkController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public API Routes  (prefix: /api)
|--------------------------------------------------------------------------
| ミドルウェア:
|   - throttle:60,1  → 60 req/min (デフォルト)
|   - throttle:contact → 5 req/10min (問い合わせのみ)
| CORS は config/cors.php で allowed_origins を設定すること
*/

Route::middleware('throttle:60,1')->group(function () {

    // Articles
    Route::get('/articles', [ArticleController::class, 'index']);
    Route::get('/articles/{slug}', [ArticleController::class, 'show']);

    // Tags
    Route::get('/tags', [TagController::class, 'index']);

    // Works
    Route::get('/works', [WorkController::class, 'index']);
    Route::get('/works/{slug}', [WorkController::class, 'show']);

});

// Contact (厳しいレート制限: 5回/10分)
Route::middleware('throttle:5,10')
    ->post('/contact', [ContactController::class, 'store']);

/*
|--------------------------------------------------------------------------
| Admin API Routes  (prefix: /api/admin)  ← Sprint 3 で実装
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:sanctum', 'throttle:120,1'])
    ->prefix('admin')
    ->group(function () {
        // TODO Sprint 3:
        // Route::apiResource('articles', Admin\ArticleController::class);
        // Route::apiResource('works',    Admin\WorkController::class);
        // Route::get('contacts',         Admin\ContactController::class);
    });
