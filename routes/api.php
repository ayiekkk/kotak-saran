
<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RecapController;
use App\Http\Controllers\Api\ReportController;
use Illuminate\Support\Facades\Route;

// Authentication
Route::post('/login', [AuthController::class, 'login']);

// Public endpoints
Route::post('/reports', [ReportController::class, 'store']);

// Protected endpoints
Route::middleware('auth:sanctum')->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);

    // Reports
    Route::get('/mailbox/reports', [ReportController::class, 'mailbox']);
    Route::get('/reports', [ReportController::class, 'index']);
    Route::get('/reports/{report}', [ReportController::class, 'show']);

    Route::patch('/reports/{report}/accept', [ReportController::class, 'accept']);
    Route::delete('/reports/{report}/reject', [ReportController::class, 'reject']);

    // Recaps
    Route::post('/recaps/export', [RecapController::class, 'export']);
    Route::get('/recaps', [RecapController::class, 'index']);
    Route::get('/recaps/{recap}', [RecapController::class, 'show']);
});
